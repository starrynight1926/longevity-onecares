<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Models\Patient;
use Illuminate\Http\Request;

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
        return view('patients.create', ['patient' => new Patient()]);
    }

    public function store(StorePatientRequest $request)
    {
        $patient = Patient::create($request->validated());
        return redirect()->route('patients.index')->with('status', 'Đã tạo hồ sơ ' . $patient->record_code . '.');
    }

    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(StorePatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());
        return redirect()->route('patients.index')->with('status', 'Đã cập nhật hồ sơ ' . $patient->record_code . '.');
    }

    public function pdfPreview(Patient $patient)
    {
        return view('pdf.preview', compact('patient'));
    }

    public function pdf(Patient $patient)
    {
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
}
