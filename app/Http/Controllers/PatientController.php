<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Models\Patient;
use App\Models\PatientImaging;
use App\Models\PatientImagingImage;
use App\Models\PatientLabItem;
use App\Support\ImagingCatalog;
use App\Support\LabTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $patients = Patient::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('full_name', 'like', "%{$q}%")
                        ->orWhere('record_code', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('patients.index', compact('patients', 'q'));
    }

    public function create()
    {
        $patient = new Patient();
        return view('patients.create', [
            'patient' => $patient,
            'labGroups' => $this->labGroupsForForm(null),
            'imagingCatalog' => $this->imagingCatalogForForm(),
        ]);
    }

    public function store(StorePatientRequest $request)
    {
        $patient = DB::transaction(function () use ($request) {
            $data = $request->validated();
            $lab = $data['lab'] ?? [];
            $imaging = $data['imaging'] ?? [];
            unset($data['lab'], $data['imaging']);

            $patient = Patient::create($data);
            $this->seedLabItemsFromTemplate($patient, $lab);
            $this->syncImaging($patient, $request, $imaging);
            return $patient;
        });

        return redirect()->route('patients.show', $patient)
            ->with('status', 'Đã tạo hồ sơ ' . $patient->record_code . '.');
    }

    public function show(Patient $patient)
    {
        $patient->load(['labItems', 'imaging.images']);
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        if ($patient->labItems()->count() === 0) {
            $this->seedLabItemsFromTemplate($patient, []);
        }
        $patient->load(['labItems', 'imaging.images']);
        return view('patients.edit', [
            'patient' => $patient,
            'labGroups' => $this->labGroupsForForm($patient),
            'imagingCatalog' => $this->imagingCatalogForForm(),
        ]);
    }

    public function update(StorePatientRequest $request, Patient $patient)
    {
        DB::transaction(function () use ($request, $patient) {
            $data = $request->validated();
            $lab = $data['lab'] ?? [];
            $imaging = $data['imaging'] ?? [];
            unset($data['lab'], $data['imaging']);

            $patient->update($data);

            foreach ($lab as $id => $fields) {
                PatientLabItem::where('patient_id', $patient->id)
                    ->where('id', (int) $id)
                    ->update([
                        'value' => $fields['value'] ?? null,
                        'grade' => $fields['grade'] ?? null,
                        'note' => $fields['note'] ?? null,
                    ]);
            }

            $this->syncImaging($patient, $request, $imaging);
        });

        return redirect()->route('patients.show', $patient)
            ->with('status', 'Đã cập nhật hồ sơ ' . $patient->record_code . '.');
    }

    public function pdfPreview(Patient $patient)
    {
        $patient->load(['labItems', 'imaging.images']);
        return view('pdf.preview', compact('patient'));
    }

    public function result(Patient $patient)
    {
        $patient->load(['labItems', 'imaging.images']);
        return view('pdf.result', compact('patient'));
    }

    public function pdf(Patient $patient)
    {
        $patient->load(['labItems', 'imaging.images']);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.patient', ['patient' => $patient])
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'dpi' => 72,
                'defaultFont' => 'DejaVu Sans',
                'isRemoteEnabled' => false,
                'isHtml5ParserEnabled' => true,
                'defaultPaperSize' => 'a4',
                'chroot' => [public_path(), storage_path('app/public')],
            ]);
        $filename = sprintf('OC365-%s-%s.pdf',
            $patient->record_code ?: 'NA',
            now()->format('Ymd'));
        return $pdf->download($filename);
    }

    public function destroy(Patient $patient)
    {
        $code = $patient->record_code;
        $patient->delete();
        return redirect()->route('patients.index')->with('status', 'Đã xoá hồ sơ ' . $code . '.');
    }

    /**
     * Tạo đủ 48 row lab items cho patient từ template, lấy value/grade/note (nếu có) từ $overrides.
     */
    private function seedLabItemsFromTemplate(Patient $patient, array $overrides = []): void
    {
        $rows = [];
        foreach (LabTemplate::items() as $i => $tpl) {
            $rows[] = array_merge($tpl, [
                'patient_id' => $patient->id,
                'value' => $overrides[$i]['value'] ?? null,
                'grade' => $overrides[$i]['grade'] ?? null,
                'note'  => $overrides[$i]['note'] ?? null,
                'order_no' => $i,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        PatientLabItem::insert($rows);
    }

    /**
     * Gom lab items theo group để render form/show (trả về [groupKey => [label, items]]).
     */
    private function labGroupsForForm(?Patient $patient): array
    {
        $groups = [];
        foreach (LabTemplate::GROUPS as $key => $label) {
            $groups[$key] = ['label' => $label, 'items' => []];
        }

        if ($patient && $patient->exists) {
            foreach ($patient->labItems as $item) {
                $groups[$item->group]['items'][] = $item;
            }
        } else {
            // Create: dùng template rỗng (chưa có id — form sẽ post theo index)
            foreach (LabTemplate::items() as $i => $tpl) {
                $groups[$tpl['group']]['items'][] = (object) array_merge($tpl, [
                    'id' => $i,
                    'value' => null,
                    'grade' => null,
                    'note' => null,
                ]);
            }
        }

        // Loại group rỗng
        return array_filter($groups, fn ($g) => count($g['items']) > 0);
    }

    /** Gom catalog hình ảnh theo group để render modal "+ Thêm dịch vụ". */
    private function imagingCatalogForForm(): array
    {
        $groups = [];
        foreach (ImagingCatalog::GROUPS as $key => $label) {
            $groups[$key] = ['label' => $label, 'items' => []];
        }
        foreach (ImagingCatalog::items() as $it) {
            if (isset($groups[$it['group']])) {
                $groups[$it['group']]['items'][] = $it;
            }
        }
        return array_filter($groups, fn ($g) => count($g['items']) > 0);
    }

    /** Xử lý mục imaging: cập nhật kết luận + ảnh (nhiều ảnh), thêm mới, xoá. */
    private function syncImaging(Patient $patient, Request $request, array $items): void
    {
        foreach ($items as $key => $row) {
            $id = isset($row['id']) ? (int) $row['id'] : null;
            $remove = ! empty($row['remove']);

            if ($id && $remove) {
                $existing = PatientImaging::where('patient_id', $patient->id)->with('images')->find($id);
                if ($existing) {
                    foreach ($existing->images as $img) {
                        Storage::disk('public')->delete($img->path);
                    }
                    if ($existing->image_path) {
                        Storage::disk('public')->delete($existing->image_path);
                    }
                    $existing->delete();
                }
                continue;
            }

            // Upload nhiều ảnh (name="imaging[key][images][]")
            $newPaths = [];
            $files = $request->file("imaging.$key.images");
            if (is_array($files)) {
                foreach ($files as $f) {
                    if ($f) $newPaths[] = $f->store("imaging/{$patient->id}", 'public');
                }
            }
            // Fallback: input single ảnh cũ
            $single = $request->file("imaging.$key.image");
            if ($single) {
                $newPaths[] = $single->store("imaging/{$patient->id}", 'public');
            }

            if ($id) {
                $existing = PatientImaging::where('patient_id', $patient->id)->find($id);
                if (! $existing) continue;
                $existing->description = $row['description'] ?? null;
                $existing->conclusion = $row['conclusion'] ?? null;
                $existing->doctor_name = $row['doctor_name'] ?? null;
                $existing->save();

                // Xoá ảnh được tick remove
                $removeImgIds = (array) ($row['remove_image'] ?? []);
                if ($removeImgIds) {
                    foreach ($existing->images()->whereIn('id', $removeImgIds)->get() as $img) {
                        Storage::disk('public')->delete($img->path);
                        $img->delete();
                    }
                }

                // Thêm ảnh mới
                foreach ($newPaths as $p) {
                    $existing->images()->create(['path' => $p, 'order_no' => $existing->images()->max('order_no') + 1]);
                }
            } else {
                $name = trim((string) ($row['name'] ?? ''));
                if ($name === '') continue;
                $imaging = PatientImaging::create([
                    'patient_id' => $patient->id,
                    'code' => $row['code'] ?? null,
                    'group' => $row['group'] ?? null,
                    'name' => $name,
                    'description' => $row['description'] ?? null,
                    'conclusion' => $row['conclusion'] ?? null,
                    'doctor_name' => $row['doctor_name'] ?? null,
                    'order_no' => $patient->imaging()->max('order_no') + 1,
                ]);
                foreach ($newPaths as $i => $p) {
                    $imaging->images()->create(['path' => $p, 'order_no' => $i]);
                }
            }
        }
    }
}
