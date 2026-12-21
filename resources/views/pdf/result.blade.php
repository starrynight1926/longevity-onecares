<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Kết quả khám — {{ $patient->record_code }}</title>
<style>
@include('pdf._styles')

html, body { background: #e5e7eb; }
body { padding: 0; }
.preview-toolbar {
    position: sticky; top: 0; z-index: 50;
    background: #10293F; color: #fff;
    padding: 10px 18px;
    display: flex; align-items: center; justify-content: space-between;
    box-shadow: 0 2px 6px rgba(0,0,0,.15);
    font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
    flex-wrap: wrap; gap: 8px;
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
.preview-stage { padding: 16px 0 32px; }
.preview-stage .page { margin: 0 auto 14px; box-shadow: 0 2px 10px rgba(0,0,0,.12); }

@media print {
    @page { size: A4 portrait; margin: 0; }
    html, body { background: #F7F5F0; }
    .preview-toolbar { display: none !important; }
    .preview-stage { padding: 0; margin: 0; }
    .preview-stage .page { margin: 0 auto; box-shadow: none; page-break-after: always; overflow: hidden; }
    .preview-stage .page:last-child { page-break-after: auto; }
}
</style>
</head>
<body>

<div class="preview-toolbar">
    <div class="info">
        <strong>{{ $patient->record_code }}</strong> — {{ $patient->full_name }}
    </div>
    <div class="actions">
        <a href="{{ route('patients.pdf', $patient) }}">Tải PDF</a>
        <button type="button" class="btn-primary" onclick="window.print()">In ngay</button>
    </div>
</div>

<div class="preview-stage">
    @include('pdf._body')
</div>

</body>
</html>
