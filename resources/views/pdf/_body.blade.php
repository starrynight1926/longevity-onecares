@php
    $fmt = function ($d) { return $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—'; };
    $val = function ($v) { return ($v === null || $v === '') ? '—' : $v; };
    $gender = ['nam'=>'Nam','nu'=>'Nữ','khac'=>'Khác'][$patient->gender ?? ''] ?? '—';
@endphp

{{-- ================= COVER ================= --}}
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">GENETIC · HEALTH MAP</span></div>
    <div class="cover-ornament"></div>
    <div class="cover-inner">
        <h1 class="title">ONECARE365<br><span class="accent">Genetic · Health Map</span></h1>
        <div class="subtitle">{{ $val($patient->full_name) }}</div>
        <div class="code">MÃ HỒ SƠ: {{ $val($patient->record_code) }}</div>
        <div class="date">Ngày báo cáo: {{ $fmt($patient->report_date) }}</div>
    </div>
    <div class="chrome-bot">BẢN MẪU · DỮ LIỆU MINH HỌA<span class="right">1</span></div>
</div>

{{-- ================= S01 ================= --}}
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">S01 · THÔNG TIN CÁ NHÂN</span></div>
    <h2 class="section">Thông tin cá nhân &amp; tiền sử</h2>
    <div class="divider"></div>

    <table class="cols">
        <tr>
            <td>
                <h3 class="col-title">Tổng quan</h3>
                <div class="label">Họ và tên</div><div class="value">{{ $val($patient->full_name) }}</div>
                <div class="divider"></div>
                <div class="label">Ngày sinh</div><div class="value">{{ $fmt($patient->dob) }}</div>
                <div class="divider"></div>
                <div class="label">Giới tính</div><div class="value">{{ $gender }}</div>
                <div class="divider"></div>
                <div class="label">Tuổi</div><div class="value">{{ $val($patient->age) }}</div>
                <div class="divider"></div>
                <div class="label">Mã hồ sơ</div><div class="value">{{ $val($patient->record_code) }}</div>
                <div class="divider"></div>
                <div class="label">Ngày báo cáo</div><div class="value">{{ $fmt($patient->report_date) }}</div>
            </td>
            <td>
                <h3 class="col-title">Tiền sử gia đình</h3>
                <div class="label">Tăng huyết áp</div><div class="value">{{ $val($patient->family_hypertension) }}</div>
                <div class="divider"></div>
                <div class="label">Đái tháo đường</div><div class="value">{{ $val($patient->family_diabetes) }}</div>
                <div class="divider"></div>
                <div class="label">Đột quỵ</div><div class="value">{{ $val($patient->family_stroke) }}</div>
                <div class="divider"></div>
                <div class="label">Ung thư</div><div class="value">{{ $val($patient->family_cancer) }}</div>
                <div class="divider"></div>
                <div class="label">Bệnh tim mạch</div><div class="value">{{ $val($patient->family_heart_disease) }}</div>
            </td>
            <td>
                <h3 class="col-title">Lối sống &amp; triệu chứng</h3>
                <div class="label">Giấc ngủ</div><div class="value">{{ $val($patient->lifestyle_sleep) }}</div>
                <div class="divider"></div>
                <div class="label">Vận động</div><div class="value">{{ $val($patient->lifestyle_exercise) }}</div>
                <div class="divider"></div>
                <div class="label">Dinh dưỡng</div><div class="value">{{ $val($patient->lifestyle_nutrition) }}</div>
                <div class="divider"></div>
                <div class="label">Rượu bia</div><div class="value">{{ $val($patient->lifestyle_alcohol) }}</div>
                <div class="divider"></div>
                <div class="label">Thuốc lá</div><div class="value">{{ $val($patient->lifestyle_smoking) }}</div>
                <div class="divider"></div>
                <div class="label">Triệu chứng</div><div class="value">{{ $val($patient->symptoms) }}</div>
            </td>
        </tr>
    </table>

    <div class="chrome-bot">Nguồn: dữ liệu tự nhập trong hệ thống OneCare<span class="right">2</span></div>
</div>

{{-- ================= SIGNATURE ================= --}}
<div class="page">
    <div class="chrome-top">ONECARE365<span class="right">GHI CHÚ BÁC SĨ</span></div>
    <h2 class="section">Ghi chú của bác sĩ</h2>
    <div class="divider"></div>

    <div class="note-block">{{ $val($patient->notes) }}</div>

    <div class="signature">
        <p>Ngày: <span class="line"></span> &nbsp;&nbsp; Chữ ký bác sĩ: <span class="line"></span></p>
    </div>

    <div class="disclaimer">Báo cáo này chỉ mang tính minh họa dựa trên dữ liệu nhập tay trong hệ thống OneCare365. Không thay thế chẩn đoán y khoa.</div>
    <div class="chrome-bot">BẢN MẪU · DỮ LIỆU MINH HỌA<span class="right">3</span></div>
</div>
