@extends('layouts.app')
@section('title', 'Chi tiết hồ sơ')

@php
    $rows = [
        'Mã hồ sơ' => $patient->record_code,
        'Họ tên' => $patient->full_name,
        'Giới tính' => ['nam'=>'Nam','nu'=>'Nữ','khac'=>'Khác'][$patient->gender] ?? $patient->gender,
        'Ngày sinh' => $patient->dob?->format('d/m/Y'),
        'Tuổi' => $patient->age,
        'Ngày báo cáo' => $patient->report_date?->format('d/m/Y'),
        'Tiền sử: Tăng huyết áp' => $patient->family_hypertension,
        'Tiền sử: Đái tháo đường' => $patient->family_diabetes,
        'Tiền sử: Đột quỵ' => $patient->family_stroke,
        'Tiền sử: Ung thư' => $patient->family_cancer,
        'Tiền sử: Tim mạch' => $patient->family_heart_disease,
        'Giấc ngủ' => $patient->lifestyle_sleep,
        'Vận động' => $patient->lifestyle_exercise,
        'Dinh dưỡng' => $patient->lifestyle_nutrition,
        'Rượu bia' => $patient->lifestyle_alcohol,
        'Thuốc lá' => $patient->lifestyle_smoking,
        'Triệu chứng' => $patient->symptoms,
        'Ghi chú' => $patient->notes,
    ];
@endphp

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-slate-900">Hồ sơ <span class="font-mono text-brand-700">{{ $patient->record_code }}</span></h1>
        <div class="flex gap-2">
            <a href="{{ route('patients.pdf.preview', $patient) }}" class="rounded-lg bg-brand-600 px-4 py-2 text-white text-sm hover:bg-brand-700">In PDF</a>
            <a href="{{ route('patients.edit', $patient) }}" class="rounded-lg border border-brand-600 px-4 py-2 text-brand-700 text-sm hover:bg-brand-50">Sửa</a>
            <a href="{{ route('patients.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-slate-700 text-sm hover:bg-slate-100">← Quay lại</a>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <dl class="divide-y divide-slate-100">
            @foreach($rows as $label => $val)
                <div class="grid grid-cols-3 px-4 py-3 text-sm">
                    <dt class="text-slate-500">{{ $label }}</dt>
                    <dd class="col-span-2 text-slate-800">{{ $val !== null && $val !== '' ? $val : '—' }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
@endsection
