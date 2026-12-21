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
    html, body { background: #F7F5F0; }
    .preview-toolbar, .preview-hint { display: none !important; }
    .preview-stage { padding: 0; margin: 0; }
    .preview-stage .page {
        margin: 0 auto;
        box-shadow: none;
        page-break-after: always;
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
        <button type="button" id="btn-qr">Chia sẻ QR</button>
        <a href="{{ route('patients.pdf', $patient) }}">Tải PDF</a>
        <button type="button" class="btn-primary" onclick="window.print()">In ngay</button>
    </div>
</div>

<div id="qr-modal" style="display:none; position:fixed; inset:0; z-index:100; background:rgba(0,0,0,.6); align-items:center; justify-content:center; font-family:system-ui,-apple-system,'Segoe UI',sans-serif;">
    <div style="background:#fff; border-radius:12px; padding:24px 28px; max-width:360px; width:90%; text-align:center; box-shadow:0 10px 40px rgba(0,0,0,.3);">
        <h3 style="margin:0 0 6px; font-size:16px; color:#10293F;">Chia sẻ kết quả</h3>
        <p style="margin:0 0 16px; font-size:13px; color:#64748b;">Quét QR để mở trang kết quả</p>
        <div id="qr-canvas" style="display:flex; justify-content:center; padding:12px; background:#fff; border:1px solid #e2e8f0; border-radius:8px;"></div>
        <div style="margin-top:14px; font-size:11px; color:#64748b; word-break:break-all;">
            <a id="qr-url" href="{{ route('patients.result', $patient) }}" target="_blank" style="color:#2DAAA3; text-decoration:none;">{{ route('patients.result', $patient) }}</a>
        </div>
        <div style="margin-top:16px; display:flex; gap:8px; justify-content:center;">
            <button type="button" id="btn-copy" style="padding:8px 14px; border-radius:6px; border:1px solid #cbd5e1; background:#fff; color:#334155; cursor:pointer; font-size:13px;">Sao chép link</button>
            <button type="button" id="btn-qr-close" style="padding:8px 14px; border-radius:6px; border:0; background:#10293F; color:#fff; cursor:pointer; font-size:13px;">Đóng</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
(function(){
    const url = @json(route('patients.result', $patient));
    const modal = document.getElementById('qr-modal');
    const canvas = document.getElementById('qr-canvas');
    let generated = false;
    document.getElementById('btn-qr').addEventListener('click', () => {
        if (!generated) {
            new QRCode(canvas, { text: url, width: 220, height: 220, correctLevel: QRCode.CorrectLevel.M });
            generated = true;
        }
        modal.style.display = 'flex';
    });
    document.getElementById('btn-qr-close').addEventListener('click', () => modal.style.display = 'none');
    modal.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });
    document.getElementById('btn-copy').addEventListener('click', async () => {
        try { await navigator.clipboard.writeText(url); const b = document.getElementById('btn-copy'); const t = b.textContent; b.textContent = 'Đã chép!'; setTimeout(() => b.textContent = t, 1500); } catch(e){}
    });
})();
</script>

<div class="preview-hint">
    Kiểm tra kích thước và bố cục trước khi in. Trong hộp thoại in, chọn khổ <strong>A4</strong>, lề <strong>None</strong>, và bật <strong>Background graphics</strong> để giữ màu nền. Bấm <strong>In ngay</strong> hoặc nhấn Ctrl+P.
</div>

<div class="preview-stage">
    @include('pdf._body')
</div>

</body>
</html>
