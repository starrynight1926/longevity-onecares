<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Models\Patient;
use App\Models\PatientLabItem;
use App\Support\LabTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        ]);
    }

    public function store(StorePatientRequest $request)
    {
        $patient = DB::transaction(function () use ($request) {
            $data = $request->validated();
            $lab = $data['lab'] ?? [];
            unset($data['lab']);

            $patient = Patient::create($data);
            $this->seedLabItemsFromTemplate($patient, $lab);
            return $patient;
        });

        return redirect()->route('patients.show', $patient)
            ->with('status', 'Đã tạo hồ sơ ' . $patient->record_code . '.');
    }

    public function show(Patient $patient)
    {
        $patient->load('labItems');
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        if ($patient->labItems()->count() === 0) {
            $this->seedLabItemsFromTemplate($patient, []);
        }
        $patient->load('labItems');
        return view('patients.edit', [
            'patient' => $patient,
            'labGroups' => $this->labGroupsForForm($patient),
        ]);
    }

    public function update(StorePatientRequest $request, Patient $patient)
    {
        DB::transaction(function () use ($request, $patient) {
            $data = $request->validated();
            $lab = $data['lab'] ?? [];
            unset($data['lab']);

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
        });

        return redirect()->route('patients.show', $patient)
            ->with('status', 'Đã cập nhật hồ sơ ' . $patient->record_code . '.');
    }

    public function pdfPreview(Patient $patient)
    {
        $patient->load('labItems');
        return view('pdf.preview', compact('patient'));
    }

    public function pdf(Patient $patient)
    {
        $patient->load('labItems');
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.patient', ['patient' => $patient])
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'dpi' => 72,
                'defaultFont' => 'DejaVu Sans',
                'isRemoteEnabled' => false,
                'isHtml5ParserEnabled' => true,
                'defaultPaperSize' => 'a4',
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
}
