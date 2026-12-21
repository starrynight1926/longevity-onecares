@php
    $fmt = fn($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—';
    $val = fn($v) => ($v === null || $v === '') ? '—' : $v;
    $gender = ['nam'=>'Nam','nu'=>'Nữ','khac'=>'Khác'][$patient->gender ?? ''] ?? '—';

    $labByGroup = $patient->labItems->groupBy('group');
    $groupLabels = \App\Support\LabTemplate::GROUPS;
    $groupIcons = [
        'cbc' => 'droplet',
        'lipid' => 'droplets',
        'glucose' => 'sugar',
        'liver' => 'liver',
        'kidney' => 'kidney',
        'electrolyte' => 'salt',
        'protein' => 'atom',
        'iron' => 'magnet',
        'enzyme' => 'heart',
        'calcium' => 'bone',
        'inflammation' => 'flame',
    ];

    $totalPages = 5 + $labByGroup->count(); // cover + 2info + bmi + diag + sign + lab groups
    $pageNo = 0;
    $page = function () use (&$pageNo, $totalPages) { $pageNo++; return $pageNo.' / '.$totalPages; };
@endphp

{{-- ============ 1. COVER ============ --}}
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">BÁO CÁO SỨC KHỎE</span></div>
    <div class="cover-ornament"></div>
    <div class="cover-inner">
        <h1 class="title">ONECARE365<br><span class="accent">Báo cáo sức khỏe</span></h1>
        <div class="subtitle">{{ $val($patient->full_name) }}</div>
        <div class="code">MÃ HỒ SƠ: {{ $val($patient->record_code) }}</div>
        <div class="date">Ngày báo cáo: {{ $fmt($patient->report_date) }}</div>
    </div>
    <div class="chrome-bot">BẢN MẪU · DỮ LIỆU MINH HOẠ<span class="right">{{ $page() }}</span></div>
</div>

{{-- ============ 2. THÔNG TIN CÁ NHÂN (1 trang, 2 cột, icon mỗi dòng) ============ --}}
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">THÔNG TIN CÁ NHÂN</span></div>

    <div class="sec-head">
        <table><tr>
            <td>@include('pdf._icon', ['name' => 'id', 'size' => '12mm'])</td>
            <td><div class="title-txt">Thông tin cá nhân</div><div class="desc">Hành chính · liên hệ · ngày khám</div></td>
        </tr></table>
    </div>

    <table class="cols">
        <tr>
            <td>
                <table class="info-grid">
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'user', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Họ và tên</div><div class="info-value">{{ $val($patient->full_name) }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'id', 'size' => '5mm'])</td><td class="lv"><div class="info-label">PID</div><div class="info-value">{{ $val($patient->pid) }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'calendar', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Ngày sinh</div><div class="info-value">{{ $fmt($patient->dob) }} @if($patient->age) ({{ $patient->age }} tuổi) @endif</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'user', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Giới tính</div><div class="info-value">{{ $gender }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'briefcase', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Nghề nghiệp</div><div class="info-value">{{ $val($patient->job) }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'flag', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Dân tộc</div><div class="info-value">{{ $val($patient->ethnicity) }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'flag', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Ngoại kiều</div><div class="info-value">{{ $val($patient->expat) }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'shield', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Bảo hiểm</div><div class="info-value">{{ $val($patient->insurance) }}</div></td></tr>
                </table>
            </td>
            <td>
                <table class="info-grid">
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'phone', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Điện thoại</div><div class="info-value">{{ $val($patient->phone) }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'map', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Địa chỉ</div><div class="info-value">{{ $val($patient->address) }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'users', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Người nhà</div><div class="info-value">{{ $val($patient->family_contact_name) }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'phone', 'size' => '5mm'])</td><td class="lv"><div class="info-label">SĐT người nhà</div><div class="info-value">{{ $val($patient->family_contact_phone) }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'calendar', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Ngày khám</div><div class="info-value">{{ $fmt($patient->exam_date) }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'calendar', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Ngày báo cáo</div><div class="info-value">{{ $fmt($patient->report_date) }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'id', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Mã hồ sơ</div><div class="info-value">{{ $val($patient->record_code) }}</div></td></tr>
                </table>
            </td>
        </tr>
    </table>

    <div style="margin-top: 8mm;">
        <h3 class="col-title">Tiểu sử và bệnh lý</h3>
        <div class="label">Lý do đến khám</div><div class="value">{{ $val($patient->chief_complaint) }}</div>
        <div class="divider"></div>
        <div class="label">Quá trình bệnh lý</div><div class="value">{{ $val($patient->present_illness) }}</div>
        <div class="divider"></div>
        <div class="label">Tiền sử bản thân</div><div class="value">{{ $val($patient->past_history) }}</div>
        <div class="divider"></div>
        <div class="label">Tiền sử gia đình</div><div class="value">{{ $val($patient->family_history) }}</div>
    </div>

    <div class="chrome-bot">Thông tin cá nhân · Tiểu sử và bệnh lý<span class="right">{{ $page() }}</span></div>
</div>

{{-- ============ 3. SINH HIỆU + KHÁM LS (1 trang, 2 cột) ============ --}}
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">CHỈ SỐ SINH TỒN · KHÁM LS</span></div>

    <div class="sec-head">
        <table><tr>
            <td>@include('pdf._icon', ['name' => 'heartbeat', 'size' => '12mm'])</td>
            <td><div class="title-txt">Chỉ số sinh tồn &amp; Khám lâm sàng</div><div class="desc">Đo tại thời điểm thăm khám</div></td>
        </tr></table>
    </div>

    <table class="cols">
        <tr>
            <td>
                <h3 class="col-title">Chỉ số sinh tồn</h3>
                <table class="info-grid">
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'heartbeat', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Mạch</div><div class="info-value">{{ $patient->vital_pulse ? $patient->vital_pulse.' lần/phút' : '—' }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'thermometer', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Nhiệt độ</div><div class="info-value">{{ $patient->vital_temp ? $patient->vital_temp.' °C' : '—' }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'gauge', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Huyết áp</div><div class="info-value">{{ $patient->vital_bp ? $patient->vital_bp.' mmHg' : '—' }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'lungs', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Nhịp thở</div><div class="info-value">{{ $patient->vital_br ? $patient->vital_br.' lần/phút' : '—' }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'scale', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Cân nặng</div><div class="info-value">{{ $patient->vital_weight ? $patient->vital_weight.' kg' : '—' }}</div></td></tr>
                    <tr><td class="ic">@include('pdf._icon', ['name' => 'ruler', 'size' => '5mm'])</td><td class="lv"><div class="info-label">Chiều cao</div><div class="info-value">{{ $patient->vital_height ? $patient->vital_height.' cm' : '—' }}</div></td></tr>
                </table>
            </td>
            <td>
                <h3 class="col-title">Khám lâm sàng</h3>
                <div class="label">Toàn thân</div><div class="value">{{ $val($patient->exam_general) }}</div>
                <div class="divider"></div>
                <div class="label">Các bộ phận</div><div class="value">{{ $val($patient->exam_systems) }}</div>
            </td>
        </tr>
    </table>

    <div class="chrome-bot">Chỉ số sinh tồn · Khám lâm sàng<span class="right">{{ $page() }}</span></div>
</div>

{{-- ============ 4. BMI 1 TRANG RIÊNG ============ --}}
@php
    $bmi = $patient->bmi;
    $bmiLabel = $patient->bmi_label ?? '—';
    $bmiBand = match (true) { $bmi === null => 0, $bmi < 18.5 => 1, $bmi < 25 => 2, $bmi < 30 => 3, default => 4 };
@endphp
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">CHỈ SỐ CƠ THỂ</span></div>

    <div class="sec-head">
        <table><tr>
            <td>@include('pdf._icon', ['name' => 'scale', 'size' => '14mm'])</td>
            <td><div class="title-txt">Chỉ số cơ thể (BMI)</div><div class="desc">Tính từ cân nặng và chiều cao hiện tại. Phản ánh thừa cân/thiếu cân.</div></td>
        </tr></table>
    </div>

    <div class="bmi-wrap">
        <div class="bmi-number">{{ $bmi ?? '—' }}</div>
        <div class="bmi-unit">kg / m²</div>
        <div class="bmi-label-big">{{ $bmiLabel }}</div>
    </div>

    <table class="bmi-bar">
        <tr>
            <td class="b1" style="width: 25%; @if($bmiBand===1) border: 1.5pt solid #10293F; @endif">GẦY<br>&lt; 18.5</td>
            <td class="b2" style="width: 30%; @if($bmiBand===2) border: 1.5pt solid #10293F; @endif">BÌNH THƯỜNG<br>18.5 – 24.9</td>
            <td class="b3" style="width: 20%; @if($bmiBand===3) border: 1.5pt solid #10293F; @endif">THỪA CÂN<br>25 – 29.9</td>
            <td class="b4" style="width: 25%; @if($bmiBand===4) border: 1.5pt solid #10293F; @endif">BÉO PHÌ<br>≥ 30</td>
        </tr>
    </table>

    <table class="bmi-info-row">
        <tr><td class="lbl">Cân nặng</td><td>{{ $patient->vital_weight ? $patient->vital_weight.' kg' : '—' }}</td></tr>
        <tr><td class="lbl">Chiều cao</td><td>{{ $patient->vital_height ? $patient->vital_height.' cm' : '—' }}</td></tr>
        <tr><td class="lbl">BMI</td><td>{{ $bmi ?? '—' }} kg/m²</td></tr>
        <tr><td class="lbl">Phân loại</td><td><span class="accent" style="font-weight: bold;">{{ $bmiLabel }}</span></td></tr>
    </table>

    <div class="chrome-bot">BMI · Chỉ số cơ thể<span class="right">{{ $page() }}</span></div>
</div>

{{-- ============ 5+. MỖI GROUP CLS = 1 TRANG ============ --}}
@foreach($labByGroup as $gkey => $items)
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">CẬN LÂM SÀNG · {{ mb_strtoupper($groupLabels[$gkey] ?? $gkey, 'UTF-8') }}</span></div>

    <div class="sec-head">
        <table><tr>
            <td>@include('pdf._icon', ['name' => $groupIcons[$gkey] ?? 'droplet', 'size' => '14mm'])</td>
            <td><div class="title-txt">{{ $groupLabels[$gkey] ?? $gkey }}</div><div class="desc">Kết quả xét nghiệm trong đợt khám. Khoảng tham chiếu để đối chiếu, phân loại A/B/C/D do bác sĩ đánh giá.</div></td>
        </tr></table>
    </div>

    <table class="lab">
        <thead>
            <tr>
                <td style="width: 46%;">Chỉ số</td>
                <td style="width: 12%;">Đơn vị</td>
                <td style="width: 24%;">Khoảng tham chiếu</td>
                <td style="width: 12%; text-align: right;">Kết quả</td>
                <td style="width: 6%; text-align: center;">Grade</td>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $it)
                <tr class="{{ $it->value ? '' : 'empty' }}">
                    <td>{{ $it->name }}</td>
                    <td>{{ $val($it->unit) }}</td>
                    <td>{{ $val($it->reference_range) }}</td>
                    <td style="text-align: right; font-weight: bold; color: #10293F;">{{ $val($it->value) }}</td>
                    <td style="text-align: center;">
                        @if($it->grade)<span class="grade-badge grade-{{ $it->grade }}">{{ $it->grade }}</span>
                        @else<span class="grade-none">—</span>@endif
                    </td>
                </tr>
                @if($it->note)
                    <tr><td colspan="5" style="font-size: 8pt; color: #607381; padding-top: 0; padding-bottom: 3mm; font-style: italic;">↳ {{ $it->note }}</td></tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <div class="chrome-bot">CLS · {{ $groupLabels[$gkey] ?? $gkey }}<span class="right">{{ $page() }}</span></div>
</div>
@endforeach

{{-- ============ CHẨN ĐOÁN HÌNH ẢNH (mỗi dịch vụ 1 trang) ============ --}}
@php
    $imagingGroupLabels = \App\Support\ImagingCatalog::GROUPS;
    $imaging = $patient->imaging ?? collect();
@endphp
@foreach($imaging as $it)
@php
    $forPdfMode = $forPdf ?? false;
    $paths = $it->allImagePaths();
    $imgs = [];
    foreach ($paths as $p) {
        $disk = storage_path('app/public/'.$p);
        if (file_exists($disk)) {
            $imgs[] = $forPdfMode ? $disk : asset('storage/'.$p);
        }
    }
    $hasImgs = count($imgs) > 0;
@endphp
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">CHẨN ĐOÁN HÌNH ẢNH</span></div>

    <div class="sec-head">
        <table><tr>
            <td>@include('pdf._icon', ['name' => 'clipboard', 'size' => '12mm'])</td>
            <td>
                <div class="title-txt">{{ $imagingGroupLabels[$it->group] ?? $it->group }}</div>
                <div class="desc">{{ $it->name }}@if($it->code) · Mã {{ $it->code }}@endif</div>
            </td>
        </tr></table>
    </div>

    <table style="width:100%; border-collapse: collapse; margin-top: 2mm; font-size: 10.5pt;">
        <tr>
            <td style="width: 30mm; padding: 1mm 0; font-weight: 600; color: #10293F;">Kỹ thuật:</td>
            <td style="padding: 1mm 0;">{{ $it->name }}</td>
        </tr>
    </table>

    {{-- NỬA TRÊN: Mô tả --}}
    <div style="margin-top: 3mm; font-size: 10.5pt; min-height: 120mm;">
        <div style="font-weight: 600; color: #10293F; margin-bottom: 2mm;">Mô tả:</div>
        <div style="padding-left: 6mm; white-space: pre-wrap; line-height: 1.55;">{{ $val($it->description) }}</div>
    </div>

    {{-- NỬA DƯỚI: Ảnh (nhiều) + Kết luận + Chữ ký BS --}}
    <div style="border-top: 1px solid #cbd5e1; margin-top: 4mm; padding-top: 3mm;">
        <table style="width:100%; border-collapse: collapse;">
            <tr>
                <td style="width: 60%; vertical-align: top; padding-right: 4mm;">
                    <div style="font-weight: 600; color: #10293F; margin-bottom: 2mm;">Hình ảnh kết quả @if($hasImgs)({{ count($imgs) }})@endif:</div>
                    @if($hasImgs)
                        <table style="width:100%; border-collapse: collapse;">
                            @php $per = count($imgs) === 1 ? 1 : 2; $maxH = count($imgs) <= 2 ? '45mm' : '32mm'; $maxW = $per === 1 ? '95mm' : '48mm'; @endphp
                            @foreach(array_chunk($imgs, $per) as $rowImgs)
                                <tr>
                                    @foreach($rowImgs as $src)
                                        <td style="text-align: center; padding: 1mm; vertical-align: top; width: {{ 100/$per }}%;">
                                            <img src="{{ $src }}" style="display:inline-block; max-width: {{ $maxW }}; max-height: {{ $maxH }}; width: auto; height: auto; border: 1px solid #cbd5e1;">
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </table>
                    @else
                        <div style="text-align:center; padding: 10mm 6mm; border: 1px dashed #cbd5e1; color: #94a3b8; font-size: 9pt;">(Chưa có ảnh kết quả)</div>
                    @endif
                    <div style="margin-top: 3mm; font-size: 10.5pt;">
                        <span style="font-weight: 600; color: #10293F;">Kết luận:</span>
                        <span style="font-weight: 700; text-transform: uppercase; color: #10293F; margin-left: 3mm;">{{ $val($it->conclusion) }}</span>
                    </div>
                </td>
                <td style="width: 40%; vertical-align: top; text-align: center; padding-top: 4mm;">
                    <div style="font-size: 10pt; color: #334155; font-style: italic;">Ngày {{ now()->format('d') }} tháng {{ now()->format('m') }} năm {{ now()->format('Y') }}</div>
                    <div style="font-weight: 700; margin-top: 2mm; letter-spacing: 1px;">BÁC SĨ CHUYÊN KHOA</div>
                    <div style="height: 20mm;"></div>
                    <div style="font-weight: 700;">{{ $val($it->doctor_name) }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="chrome-bot">Chẩn đoán hình ảnh · {{ $imagingGroupLabels[$it->group] ?? $it->group }}<span class="right">{{ $page() }}</span></div>
</div>
@endforeach

{{-- ============ CHẨN ĐOÁN & HƯỚNG XỬ TRÍ ============ --}}
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">E/F · CHẨN ĐOÁN</span></div>

    <div class="sec-head">
        <table><tr>
            <td>@include('pdf._icon', ['name' => 'clipboard', 'size' => '12mm'])</td>
            <td><div class="title-txt">Chẩn đoán &amp; Điều trị</div><div class="desc">Kết luận của bác sĩ sau thăm khám.</div></td>
        </tr></table>
    </div>

    <h3 class="col-title">Chẩn đoán</h3>
    <div class="note-block" style="min-height: 60mm; margin-bottom: 8mm;">{{ $val($patient->diagnosis) }}</div>

    <h3 class="col-title">Hướng điều trị</h3>
    <div class="note-block" style="min-height: 60mm;">{{ $val($patient->treatment) }}</div>

    @if($patient->followup_date)
        <div style="margin-top: 6mm; font-size: 10pt;">
            @include('pdf._icon', ['name' => 'calendar', 'size' => '5mm'])
            <strong>Hẹn tái khám:</strong> {{ $fmt($patient->followup_date) }}
        </div>
    @endif

    <div class="chrome-bot">Chẩn đoán & Điều trị<span class="right">{{ $page() }}</span></div>
</div>

{{-- ============ CHỮ KÝ + GHI CHÚ ============ --}}
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">GHI CHÚ · CHỮ KÝ</span></div>

    <div class="sec-head">
        <table><tr>
            <td>@include('pdf._icon', ['name' => 'note', 'size' => '12mm'])</td>
            <td><div class="title-txt">Ghi chú &amp; Chữ ký bác sĩ</div></td>
        </tr></table>
    </div>

    <div class="note-block">{{ $val($patient->notes) }}</div>

    <div class="signature">
        <p>Ngày: <span class="line"></span> &nbsp;&nbsp; Chữ ký bác sĩ: <span class="line"></span></p>
    </div>

    <div class="disclaimer">Báo cáo này chỉ mang tính minh hoạ dựa trên dữ liệu nhập tay trong hệ thống OneCare365. Không thay thế chẩn đoán y khoa.</div>
    <div class="chrome-bot">BẢN MẪU · DỮ LIỆU MINH HOẠ<span class="right">{{ $page() }}</span></div>
</div>
