@extends('layouts.app')
@section('title', 'Chi tiết hồ sơ')

@php
    $gender = ['nam'=>'Nam','nu'=>'Nữ','khac'=>'Khác'][$patient->gender ?? ''] ?? '—';
    $dash = fn($v) => ($v === null || $v === '') ? '—' : $v;
    $fmt = fn($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—';

    $admin = [
        'Mã hồ sơ' => $patient->record_code,
        'PID' => $patient->pid,
        'Họ tên' => $patient->full_name,
        'Ngày sinh' => $fmt($patient->dob),
        'Tuổi' => $patient->age,
        'Giới tính' => $gender,
        'Nghề nghiệp' => $patient->job,
        'Dân tộc' => $patient->ethnicity,
        'Ngoại kiều' => $patient->expat,
        'Điện thoại' => $patient->phone,
        'Bảo hiểm' => $patient->insurance,
        'Địa chỉ' => $patient->address,
        'Người nhà' => $patient->family_contact_name,
        'SĐT người nhà' => $patient->family_contact_phone,
        'Ngày khám' => $fmt($patient->exam_date),
        'Ngày báo cáo' => $fmt($patient->report_date),
    ];

    $inquiry = [
        'Lý do đến khám' => $patient->chief_complaint,
        'Quá trình bệnh lý' => $patient->present_illness,
        'Tiền sử bản thân' => $patient->past_history,
        'Tiền sử gia đình' => $patient->family_history,
    ];

    $vitals = [
        'Mạch' => $patient->vital_pulse ? $patient->vital_pulse.' lần/phút' : null,
        'Nhiệt độ' => $patient->vital_temp ? $patient->vital_temp.' °C' : null,
        'Huyết áp' => $patient->vital_bp ? $patient->vital_bp.' mmHg' : null,
        'Nhịp thở' => $patient->vital_br ? $patient->vital_br.' lần/phút' : null,
        'Cân nặng' => $patient->vital_weight ? $patient->vital_weight.' kg' : null,
        'Chiều cao' => $patient->vital_height ? $patient->vital_height.' cm' : null,
        'BMI' => $patient->bmi ? $patient->bmi.' ('.$patient->bmi_label.')' : null,
    ];

    $exam = [
        'Toàn thân' => $patient->exam_general,
        'Các bộ phận' => $patient->exam_systems,
    ];

    $conclusion = [
        'Chẩn đoán' => $patient->diagnosis,
        'Hướng xử trí' => $patient->treatment,
        'Hẹn tái khám' => $fmt($patient->followup_date),
        'Ghi chú bác sĩ' => $patient->notes,
    ];

    $labByGroup = $patient->labItems->groupBy('group');
    $groupLabels = \App\Support\LabTemplate::GROUPS;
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

    @foreach([
        'A. Hành chính' => $admin,
        'B. Hỏi bệnh' => $inquiry,
        'Sinh hiệu' => $vitals,
        'C. Khám lâm sàng' => $exam,
        'E/F. Kết luận' => $conclusion,
    ] as $title => $rows)
        <section class="mb-6 rounded-xl border border-slate-200 bg-white overflow-hidden">
            <h2 class="px-4 py-2.5 bg-slate-50 text-sm font-semibold text-slate-700">{{ $title }}</h2>
            <dl class="divide-y divide-slate-100">
                @foreach($rows as $label => $val)
                    <div class="grid grid-cols-3 px-4 py-2.5 text-sm">
                        <dt class="text-slate-500">{{ $label }}</dt>
                        <dd class="col-span-2 text-slate-800 whitespace-pre-line">{{ $dash($val) }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    @endforeach

    <section class="mb-6 rounded-xl border border-slate-200 bg-white overflow-hidden">
        <h2 class="px-4 py-2.5 bg-slate-50 text-sm font-semibold text-slate-700">D. Cận lâm sàng</h2>
        <div class="p-4 space-y-4">
            @forelse($labByGroup as $group => $items)
                <div>
                    <h3 class="text-xs font-semibold text-slate-600 uppercase mb-1.5">{{ $groupLabels[$group] ?? $group }}</h3>
                    <table class="w-full text-sm border border-slate-200 rounded">
                        <thead class="bg-slate-50 text-slate-500 text-xs">
                            <tr>
                                <th class="text-left px-3 py-1.5">Chỉ số</th>
                                <th class="text-left px-3 py-1.5">Đơn vị</th>
                                <th class="text-left px-3 py-1.5">Tham chiếu</th>
                                <th class="text-left px-3 py-1.5">Kết quả</th>
                                <th class="text-left px-3 py-1.5">Grade</th>
                                <th class="text-left px-3 py-1.5">Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($items as $it)
                                <tr class="{{ $it->value ? '' : 'text-slate-400' }}">
                                    <td class="px-3 py-1.5">{{ $it->name }}</td>
                                    <td class="px-3 py-1.5">{{ $dash($it->unit) }}</td>
                                    <td class="px-3 py-1.5">{{ $dash($it->reference_range) }}</td>
                                    <td class="px-3 py-1.5 font-medium text-slate-900">{{ $dash($it->value) }}</td>
                                    <td class="px-3 py-1.5">{{ $dash($it->grade) }}</td>
                                    <td class="px-3 py-1.5">{{ $dash($it->note) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @empty
                <p class="text-sm text-slate-500">Chưa có chỉ số CLS.</p>
            @endforelse
        </div>
    </section>
@endsection
