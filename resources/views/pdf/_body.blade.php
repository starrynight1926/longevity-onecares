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
    <div class="chrome-top">ONECARE365<span class="right">PHIẾU KHÁM BỆNH</span></div>
    <div class="cover-ornament"></div>
    <div class="cover-inner">
        <h1 class="title">ONECARE365<br><span class="accent">Phiếu khám bệnh</span></h1>
        <div class="subtitle">{{ $val($patient->full_name) }}</div>
        <div class="code">MÃ HỒ SƠ: {{ $val($patient->record_code) }}</div>
        <div class="date">Ngày báo cáo: {{ $fmt($patient->report_date) }}</div>
    </div>
    <div class="chrome-bot">BẢN MẪU · DỮ LIỆU MINH HOẠ<span class="right">{{ $page() }}</span></div>
</div>

{{-- ============ 2. THÔNG TIN CÁ NHÂN (1 trang, 2 cột, icon mỗi dòng) ============ --}}
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">A · HÀNH CHÍNH</span></div>

    <div class="sec-head">
        <table><tr>
            <td>@include('pdf._icon', ['name' => 'id', 'size' => '12mm'])</td>
            <td><div class="title-txt">Thông tin bệnh nhân</div><div class="desc">A. Hành chính · theo mẫu phiếu khám</div></td>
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
        <h3 class="col-title">B. Hỏi bệnh</h3>
        <div class="label">Lý do đến khám</div><div class="value">{{ $val($patient->chief_complaint) }}</div>
        <div class="divider"></div>
        <div class="label">Quá trình bệnh lý</div><div class="value">{{ $val($patient->present_illness) }}</div>
        <div class="divider"></div>
        <div class="label">Tiền sử bản thân</div><div class="value">{{ $val($patient->past_history) }}</div>
        <div class="divider"></div>
        <div class="label">Tiền sử gia đình</div><div class="value">{{ $val($patient->family_history) }}</div>
    </div>

    <div class="chrome-bot">A/B · Hành chính & Hỏi bệnh<span class="right">{{ $page() }}</span></div>
</div>

{{-- ============ 3. SINH HIỆU + KHÁM LS (1 trang, 2 cột) ============ --}}
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">SINH HIỆU · KHÁM LS</span></div>

    <div class="sec-head">
        <table><tr>
            <td>@include('pdf._icon', ['name' => 'heartbeat', 'size' => '12mm'])</td>
            <td><div class="title-txt">Sinh hiệu &amp; Khám lâm sàng</div><div class="desc">Đo tại thời điểm thăm khám</div></td>
        </tr></table>
    </div>

    <table class="cols">
        <tr>
            <td>
                <h3 class="col-title">Sinh hiệu</h3>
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
                <h3 class="col-title">C. Khám lâm sàng</h3>
                <div class="label">Toàn thân</div><div class="value">{{ $val($patient->exam_general) }}</div>
                <div class="divider"></div>
                <div class="label">Các bộ phận</div><div class="value">{{ $val($patient->exam_systems) }}</div>
            </td>
        </tr>
    </table>

    <div class="chrome-bot">Sinh hiệu · Khám lâm sàng<span class="right">{{ $page() }}</span></div>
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

{{-- ============ CHẨN ĐOÁN & HƯỚNG XỬ TRÍ ============ --}}
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">E/F · CHẨN ĐOÁN</span></div>

    <div class="sec-head">
        <table><tr>
            <td>@include('pdf._icon', ['name' => 'clipboard', 'size' => '12mm'])</td>
            <td><div class="title-txt">Chẩn đoán &amp; Hướng xử trí</div><div class="desc">Kết luận của bác sĩ sau thăm khám.</div></td>
        </tr></table>
    </div>

    <h3 class="col-title">E. Chẩn đoán</h3>
    <div class="note-block" style="min-height: 60mm; margin-bottom: 8mm;">{{ $val($patient->diagnosis) }}</div>

    <h3 class="col-title">F. Hướng xử trí</h3>
    <div class="note-block" style="min-height: 60mm;">{{ $val($patient->treatment) }}</div>

    @if($patient->followup_date)
        <div style="margin-top: 6mm; font-size: 10pt;">
            @include('pdf._icon', ['name' => 'calendar', 'size' => '5mm'])
            <strong>Hẹn tái khám:</strong> {{ $fmt($patient->followup_date) }}
        </div>
    @endif

    <div class="chrome-bot">E/F · Chẩn đoán & Hướng xử trí<span class="right">{{ $page() }}</span></div>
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
