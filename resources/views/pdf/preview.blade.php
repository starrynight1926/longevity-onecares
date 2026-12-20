<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Xem trước PDF — {{ $patient->record_code }}</title>
<style>
@include('pdf._styles')

/* Preview-only chrome: shown on screen, hidden when printing */
html, body { background: #e5e7eb; }
body { padding: 0; }
.preview-toolbar {
    position: sticky; top: 0; z-index: 50;
    background: #10293F; color: #fff;
    padding: 10px 18px;
    display: flex; align-items: center; justify-content: space-between;
    box-shadow: 0 2px 6px rgba(0,0,0,.15);
    font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
}
.preview-toolbar .info { font-size: 13px; letter-spacing: .5px; }
.preview-toolbar .info strong { color: #2DAAA3; }
.preview-toolbar .actions { display: flex; gap: 8px; }
.preview-toolbar button, .preview-toolbar a {
    font-family: inherit; font-size: 13px;
    padding: 8px 14px; border-radius: 6px;
    border: 1px solid rgba(255,255,255,.2);
    background: transparent; color: #fff; cursor: pointer; text-decoration: none;
}
.preview-toolbar .btn-primary { background: #2DAAA3; border-color: #2DAAA3; font-weight: 600; }
.preview-toolbar .btn-primary:hover { background: #26938d; }
.preview-toolbar button:hover, .preview-toolbar a:hover { background: rgba(255,255,255,.08); }
.preview-hint {
    max-width: 210mm; margin: 12px auto 0; padding: 10px 14px;
    background: #fff7ed; border: 1px solid #fed7aa; color: #9a3412;
    font-family: system-ui, sans-serif; font-size: 13px; border-radius: 6px;
}
.preview-stage { padding: 16px 0 32px; }
.preview-stage .page {
    margin: 0 auto 14px;
    box-shadow: 0 2px 10px rgba(0,0,0,.12);
}

@media print {
    @page { size: A4 portrait; margin: 0; }
    html, body { background: #F7F5F0; width: 210mm; }
    .preview-toolbar, .preview-hint { display: none !important; }
    .preview-stage { padding: 0; margin: 0; }
    .preview-stage .page {
        margin: 0 auto;
        box-shadow: none;
        page-break-after: always;
        width: 210mm;
        height: 297mm;
        overflow: hidden;
    }
    .preview-stage .page:last-child { page-break-after: auto; }
}
</style>
</head>
<body>

<div class="preview-toolbar">
    <div class="info">
        Xem trước bản in · <strong>{{ $patient->record_code }}</strong> — {{ $patient->full_name }} · Khổ A4 dọc
    </div>
    <div class="actions">
        <a href="{{ route('patients.show', $patient) }}">← Quay lại</a>
        <a href="{{ route('patients.pdf', $patient) }}">Tải PDF</a>
        <button type="button" class="btn-primary" onclick="window.print()">In ngay</button>
    </div>
</div>

<div class="preview-hint">
    Kiểm tra kích thước và bố cục trước khi in. Trong hộp thoại in, chọn khổ <strong>A4</strong>, lề <strong>None</strong>, và bật <strong>Background graphics</strong> để giữ màu nền. Bấm <strong>In ngay</strong> hoặc nhấn Ctrl+P.
</div>

<div class="preview-stage">
    @include('pdf._body')
</div>

</body>
</html>
