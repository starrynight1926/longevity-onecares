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
        'Hướng điều trị' => $patient->treatment,
        'Hẹn tái khám' => $fmt($patient->followup_date),
        'Ghi chú bác sĩ' => $patient->notes,
    ];

    $sections = [
        ['id' => 'admin',      'num' => 1, 'title' => 'Thông tin cá nhân',   'rows' => $admin],
        ['id' => 'inquiry',    'num' => 2, 'title' => 'Tiểu sử và bệnh lý',  'rows' => $inquiry],
        ['id' => 'vitals',     'num' => 3, 'title' => 'Chỉ số sinh tồn',                'rows' => $vitals],
        ['id' => 'exam',       'num' => 4, 'title' => 'Khám lâm sàng',                  'rows' => $exam],
    ];

    $labByGroup = $patient->labItems->groupBy('group');
    $groupLabels = \App\Support\LabTemplate::GROUPS;
    $imagingGroupLabels = \App\Support\ImagingCatalog::GROUPS;
    $imaging = $patient->imaging ?? collect();
@endphp

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-slate-900">Hồ sơ <span class="font-mono text-brand-700">{{ $patient->record_code }}</span></h1>
        <div class="flex gap-2">
            <button type="button" id="btn-expand"   class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-700 text-sm hover:bg-slate-100">Mở tất cả</button>
            <button type="button" id="btn-collapse" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-700 text-sm hover:bg-slate-100">Thu gọn tất cả</button>
            <a href="{{ route('patients.pdf.preview', $patient) }}" class="rounded-lg bg-brand-600 px-4 py-2 text-white text-sm hover:bg-brand-700">In PDF</a>
            <a href="{{ route('patients.edit', $patient) }}" class="rounded-lg border border-brand-600 px-4 py-2 text-brand-700 text-sm hover:bg-brand-50">Sửa</a>
            <a href="{{ route('patients.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-slate-700 text-sm hover:bg-slate-100">← Quay lại</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[16rem_1fr] gap-6">
        {{-- TOC sidebar --}}
        <aside class="lg:sticky lg:top-4 lg:self-start">
            <nav class="rounded-xl border border-slate-200 bg-white p-2 text-sm" id="toc">
                <div class="px-2 py-1.5 text-xs font-semibold text-slate-500 uppercase">Mục lục</div>
                @foreach($sections as $s)
                    <a href="#{{ $s['id'] }}" class="toc-link flex items-center gap-2 px-2 py-1.5 rounded text-slate-700 hover:bg-slate-100">
                        <span class="inline-flex items-center justify-center w-5 h-5 text-[11px] rounded-full bg-slate-100 text-slate-600">{{ $s['num'] }}</span>
                        <span>{{ $s['title'] }}</span>
                    </a>
                @endforeach
                @if($labByGroup->count())
                    <a href="#lab" class="toc-link flex items-center gap-2 px-2 py-1.5 rounded text-slate-700 hover:bg-slate-100">
                        <span class="inline-flex items-center justify-center w-5 h-5 text-[11px] rounded-full bg-slate-100 text-slate-600">5</span>
                        <span>Cận lâm sàng</span>
                    </a>
                    <div class="pl-9 pr-2 pb-1">
                        @foreach($labByGroup as $group => $items)
                            <a href="#lab-{{ $group }}" class="toc-link block px-2 py-1 rounded text-slate-600 hover:bg-slate-100 text-[13px]">{{ $groupLabels[$group] ?? $group }}</a>
                        @endforeach
                    </div>
                @endif
                <a href="#imaging" class="toc-link flex items-center gap-2 px-2 py-1.5 rounded text-slate-700 hover:bg-slate-100">
                    <span class="inline-flex items-center justify-center w-5 h-5 text-[11px] rounded-full bg-slate-100 text-slate-600">6</span>
                    <span>Chẩn đoán hình ảnh</span>
                </a>
                <a href="#conclusion" class="toc-link flex items-center gap-2 px-2 py-1.5 rounded text-slate-700 hover:bg-slate-100">
                    <span class="inline-flex items-center justify-center w-5 h-5 text-[11px] rounded-full bg-slate-100 text-slate-600">7</span>
                    <span>Chẩn đoán & Điều trị</span>
                </a>
            </nav>
        </aside>

        {{-- Content --}}
        <div class="min-w-0 space-y-4">
            @foreach($sections as $s)
                <details id="{{ $s['id'] }}" class="sect group rounded-xl border border-slate-200 bg-white overflow-hidden scroll-mt-4" open>
                    <summary class="flex items-center gap-3 px-4 py-3 bg-slate-50 cursor-pointer select-none hover:bg-slate-100">
                        <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-semibold rounded-full bg-brand-100 text-brand-700">{{ $s['num'] }}</span>
                        <span class="text-sm font-semibold text-slate-800 flex-1">{{ $s['title'] }}</span>
                        <svg class="w-4 h-4 text-slate-500 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 011.06.02L10 11.06l3.71-3.83a.75.75 0 111.08 1.04l-4.25 4.39a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z"/></svg>
                    </summary>
                    <dl class="divide-y divide-slate-100">
                        @foreach($s['rows'] as $label => $val)
                            <div class="grid grid-cols-3 px-4 py-2.5 text-sm">
                                <dt class="text-slate-500">{{ $label }}</dt>
                                <dd class="col-span-2 text-slate-800 whitespace-pre-line">{{ $dash($val) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </details>
            @endforeach

            @if($labByGroup->count())
                <details id="lab" class="sect group rounded-xl border border-slate-200 bg-white overflow-hidden scroll-mt-4" open>
                    <summary class="flex items-center gap-3 px-4 py-3 bg-slate-50 cursor-pointer select-none hover:bg-slate-100">
                        <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-semibold rounded-full bg-brand-100 text-brand-700">5</span>
                        <span class="text-sm font-semibold text-slate-800 flex-1">Cận lâm sàng</span>
                        <svg class="w-4 h-4 text-slate-500 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 011.06.02L10 11.06l3.71-3.83a.75.75 0 111.08 1.04l-4.25 4.39a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z"/></svg>
                    </summary>
                    <div class="p-4 space-y-3">
                        @foreach($labByGroup as $group => $items)
                            <details id="lab-{{ $group }}" class="group/sub rounded-lg border border-slate-200 scroll-mt-4" open>
                                <summary class="flex items-center gap-2 px-3 py-2 bg-slate-50 cursor-pointer select-none hover:bg-slate-100 rounded-t-lg">
                                    <span class="text-sm font-semibold text-slate-700 flex-1">{{ $groupLabels[$group] ?? $group }}</span>
                                    <svg class="w-4 h-4 text-slate-500 transition-transform group-open/sub:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 011.06.02L10 11.06l3.71-3.83a.75.75 0 111.08 1.04l-4.25 4.39a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z"/></svg>
                                </summary>
                                <table class="w-full text-sm">
                                    <thead class="bg-white text-slate-500 text-xs border-t border-slate-200">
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
                            </details>
                        @endforeach
                    </div>
                </details>
            @endif

            <details id="imaging" class="sect group rounded-xl border border-slate-200 bg-white overflow-hidden scroll-mt-4" open>
                <summary class="flex items-center gap-3 px-4 py-3 bg-slate-50 cursor-pointer select-none hover:bg-slate-100">
                    <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-semibold rounded-full bg-brand-100 text-brand-700">6</span>
                    <span class="text-sm font-semibold text-slate-800 flex-1">Chẩn đoán hình ảnh</span>
                    <svg class="w-4 h-4 text-slate-500 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 011.06.02L10 11.06l3.71-3.83a.75.75 0 111.08 1.04l-4.25 4.39a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z"/></svg>
                </summary>
                <div class="p-4 space-y-4">
                    @forelse($imaging as $it)
                        <div class="rounded-lg border border-slate-200 p-4">
                            <div class="flex items-start justify-between gap-3 mb-2">
                                <div>
                                    <div class="text-xs text-slate-500">{{ $imagingGroupLabels[$it->group] ?? $it->group }} @if($it->code) · <span class="font-mono">{{ $it->code }}</span>@endif</div>
                                    <div class="text-sm font-semibold text-slate-800">{{ $it->name }}</div>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-3">
                                    @php $paths = $it->allImagePaths(); @endphp
                                    <div>
                                        @if(count($paths))
                                            <div class="grid grid-cols-2 gap-2">
                                                @foreach($paths as $p)
                                                    <a href="{{ asset('storage/'.$p) }}" target="_blank"><img src="{{ asset('storage/'.$p) }}" class="h-32 w-full object-cover rounded border border-slate-200"></a>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-xs text-slate-400 italic">Chưa có ảnh</div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold text-slate-500 mb-1">Kết luận</div>
                                        <div class="text-sm font-semibold text-slate-900 uppercase whitespace-pre-line">{{ $dash($it->conclusion) }}</div>
                                    </div>
                                    @if($it->doctor_name)
                                        <div class="text-xs text-slate-500 italic">Bác sĩ khám: <span class="font-semibold text-slate-700 not-italic">{{ $it->doctor_name }}</span></div>
                                    @endif
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-slate-500 mb-1">Mô tả</div>
                                    <div class="text-sm text-slate-800 whitespace-pre-line leading-relaxed">{{ $dash($it->description) }}</div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Chưa có dịch vụ chẩn đoán hình ảnh.</p>
                    @endforelse
                </div>
            </details>

            <details id="conclusion" class="sect group rounded-xl border border-slate-200 bg-white overflow-hidden scroll-mt-4" open>
                <summary class="flex items-center gap-3 px-4 py-3 bg-slate-50 cursor-pointer select-none hover:bg-slate-100">
                    <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-semibold rounded-full bg-brand-100 text-brand-700">7</span>
                    <span class="text-sm font-semibold text-slate-800 flex-1">Chẩn đoán & Điều trị</span>
                    <svg class="w-4 h-4 text-slate-500 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 011.06.02L10 11.06l3.71-3.83a.75.75 0 111.08 1.04l-4.25 4.39a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z"/></svg>
                </summary>
                <dl class="divide-y divide-slate-100">
                    @foreach($conclusion as $label => $val)
                        <div class="grid grid-cols-3 px-4 py-2.5 text-sm">
                            <dt class="text-slate-500">{{ $label }}</dt>
                            <dd class="col-span-2 text-slate-800 whitespace-pre-line">{{ $dash($val) }}</dd>
                        </div>
                    @endforeach
                </dl>
            </details>
        </div>
    </div>

    <script>
        (function() {
            const all = () => document.querySelectorAll('details.sect, details.sect details');
            document.getElementById('btn-expand').addEventListener('click', () => all().forEach(d => d.open = true));
            document.getElementById('btn-collapse').addEventListener('click', () => all().forEach(d => d.open = false));

            // When clicking a TOC link, make sure the target is open
            document.querySelectorAll('#toc .toc-link').forEach(a => {
                a.addEventListener('click', () => {
                    const id = a.getAttribute('href').slice(1);
                    const el = document.getElementById(id);
                    if (!el) return;
                    if (el.tagName === 'DETAILS') el.open = true;
                    let p = el.parentElement;
                    while (p) {
                        if (p.tagName === 'DETAILS') p.open = true;
                        p = p.parentElement;
                    }
                });
            });

            // Scrollspy
            const links = document.querySelectorAll('#toc .toc-link');
            const map = new Map();
            links.forEach(a => {
                const el = document.getElementById(a.getAttribute('href').slice(1));
                if (el) map.set(el, a);
            });
            const io = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    const a = map.get(e.target);
                    if (!a) return;
                    if (e.isIntersecting) {
                        links.forEach(l => l.classList.remove('bg-brand-50','text-brand-700','font-medium'));
                        a.classList.add('bg-brand-50','text-brand-700','font-medium');
                    }
                });
            }, { rootMargin: '0px 0px -70% 0px', threshold: 0 });
            map.forEach((_, el) => io.observe(el));
        })();
    </script>
@endsection
