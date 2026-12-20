<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>OneCare365 — {{ $patient->record_code }}</title>
<style>
    @page { size: A4 portrait; margin: 0; }
    * { box-sizing: border-box; }
    body { font-family: 'DejaVu Sans', sans-serif; color: #283746; background: #F7F5F0; margin: 0; }
    .page { width: 210mm; height: 297mm; padding: 20mm 18mm; page-break-after: always; position: relative; background: #F7F5F0; }
    .page:last-child { page-break-after: auto; }
    .chrome-top { position: absolute; top: 10mm; left: 18mm; right: 18mm; font-size: 9pt; color: #10293F; letter-spacing: 3px; font-weight: bold; }
    .chrome-top .right { float: right; letter-spacing: 1px; font-weight: normal; color: #607381; }
    .chrome-bot { position: absolute; bottom: 10mm; left: 18mm; right: 18mm; font-size: 7pt; color: #607381; letter-spacing: 1px; }
    .chrome-bot .right { float: right; }
    h1.title { font-family: 'DejaVu Serif', serif; font-weight: bold; color: #10293F; margin: 0; }
    h2.section { font-family: 'DejaVu Serif', serif; font-weight: bold; color: #10293F; font-size: 20pt; margin: 0 0 6mm 0; }
    h3.col-title { font-size: 10pt; color: #2DAAA3; text-transform: uppercase; letter-spacing: 1.5px; margin: 0 0 3mm 0; font-weight: bold; }
    .accent { color: #2DAAA3; }
    .muted { color: #607381; }
    .divider { border-bottom: 0.5pt solid #D6E0E4; margin: 2mm 0; }
    .label { font-size: 7pt; color: #607381; text-transform: uppercase; letter-spacing: 1px; margin-top: 2mm; }
    .value { font-size: 10pt; color: #283746; margin-bottom: 1mm; }

    /* Cover page */
    .cover-inner { position: absolute; top: 85mm; left: 18mm; right: 18mm; text-align: center; }
    .cover-inner .title { font-size: 28pt; color: #10293F; line-height: 1.2; }
    .cover-inner .subtitle { font-family: 'DejaVu Serif', serif; font-size: 22pt; color: #10293F; margin-top: 12mm; font-weight: bold; }
    .cover-inner .code { font-size: 14pt; color: #2DAAA3; font-weight: bold; margin-top: 6mm; letter-spacing: 2px; }
    .cover-inner .date { font-size: 10pt; color: #607381; margin-top: 2mm; }
    .cover-ornament { position: absolute; left: 50%; top: 70mm; width: 40mm; height: 0.8pt; background: #2DAAA3; margin-left: -20mm; }

    /* S01 page */
    table.cols { width: 100%; border-collapse: collapse; }
    table.cols td { width: 33.33%; vertical-align: top; padding: 0 4mm; }
    table.cols td:first-child { padding-left: 0; }
    table.cols td:last-child { padding-right: 0; }

    .note-block { background: #FFFFFF; border: 0.5pt solid #D6E0E4; padding: 6mm 7mm; min-height: 110mm; font-size: 10pt; line-height: 1.6; color: #283746; }
    .signature { margin-top: 20mm; font-size: 10pt; color: #283746; }
    .signature .line { display: inline-block; width: 60mm; border-bottom: 0.5pt solid #10293F; }
    .disclaimer { position: absolute; left: 18mm; right: 18mm; bottom: 20mm; font-size: 8pt; color: #607381; font-style: italic; text-align: center; }
</style>
</head>
<body>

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

</body>
</html>
