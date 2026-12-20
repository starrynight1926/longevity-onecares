# DONE.md — Test in & screenshot so sánh PDF OneCare

## Đã làm

1. Chạy app Laravel OneCare (sibling folder `feature-in-pdf-gi-ng-m-u-onecare/app`) ở `127.0.0.1:8765` bằng PHP 8.4 built-in server.
2. Chụp màn hình trang list + detail, in Ctrl+P preview, và tải PDF export từ route `/patients/{id}/pdf`.
3. Trích text từ cả PDF export và PDF mẫu gốc (`F:/Laragon/www/lara-onecares/OneCare365_Genetic_Health_Map_Hoan_Thien.pdf`).
4. Đối chiếu từng section, viết diff + severity + fix vào `NOTES.md §B.actual`, cập nhật checklist §C.

## Deliverable (trong `docs/screenshots/`)

- `01_patients_list.png` — screenshot trang `/patients` (64 KB)
- `02_patient_detail.png` — screenshot trang `/patients/1` (82 KB)
- `03_patient_detail_ctrlP.pdf` — Ctrl+P preview (2 trang, 138 KB)
- `04_pdf_export.pdf` — PDF export từ route Laravel (6 trang, 1.48 MB)
- `txt_export.txt`, `txt_ctrlP.txt`, `txt_src.txt` — text extract để diff
- `serve.log` — log của `php -S` khi chạy

## Thử lại trong 2 lệnh

```powershell
# 1) Bật PHP sqlite ext + serve (dùng php.ini tạm trong scratchpad, giữ nguyên PHP global)
$env:PHPRC = "C:/Users/admin/AppData/Local/Temp/claude/s/141192694224/scratchpad"
& "F:/Laragon/bin/php/php-8.4.23-Win32-vs17-x64/php.exe" -S 127.0.0.1:8765 -t "F:/sleepytoken/out/2026-12-20-3/feature-in-pdf-gi-ng-m-u-onecare/app/public" "F:/sleepytoken/out/2026-12-20-3/feature-in-pdf-gi-ng-m-u-onecare/app/public/index.php"

# 2) Trong shell khác: chụp + tải PDF (chrome headless)
& "C:/Program Files/Google/Chrome/Application/chrome.exe" --headless=new --disable-gpu --no-sandbox --virtual-time-budget=6000 --window-size=1366,2400 "--screenshot=.\docs\screenshots\02.png" "http://127.0.0.1:8765/patients/1"; Invoke-WebRequest "http://127.0.0.1:8765/patients/1/pdf" -OutFile ".\docs\screenshots\04.pdf"
```

(`scratchpad/php.ini` chỉ có 2 dòng `extension=pdo_sqlite` + `extension=sqlite3` cùng `extension_dir`. Scratchpad có thể bị clean bất cứ lúc; nếu mất, tự tạo lại.)

## Cách đã check nó chạy

- Curl 2 URL `/patients` và `/patients/1` → HTTP 200.
- `pypdf` đếm được 6/2/32 trang cho 3 PDF.
- `pdftotext -layout` extract ra chuỗi text expected (`"OC365-GEN-0001"`, tên BN).
- Diff bảng 15 section ở NOTES §B.actual: 3 section có mặt (cover, S01, S10), 12 section thiếu, 1 section font/encoding lỗi.

## Còn thiếu (sáng xử)

Xem `NOTES.md §C` (đã cập nhật checkbox):

- Fix font tiếng Việt trong dompdf (đã verify dấu bị vỡ, grep `"Trn Minh Anh"` trong `txt_export.txt`).
- Build 12 section thiếu (S00.intro, S02, S03×13, S04, S05, S06, S07, S08, S09, S99) — đây là scope task sau, không phải bug task #5.
- Sửa cấu hình Laragon: bật `pdo_sqlite` + `sqlite3` trong `F:/Laragon/bin/php/php-8.4.23-Win32-vs17-x64/php.ini` để không phải workaround PHPRC mỗi lần.
- `artisan serve` đã thử, không forward env PHPRC sang child process → vẫn 500. Dùng `php -S` thay thế (xem lệnh ở trên). Fix gốc: sửa `php.ini` của Laragon như trên.

## Ngoài scope đêm nay (ghi nhận để user biết)

- Pixel-level diff (ΔE, SSIM) — nice-to-have, không làm.
- Copy app sang `F:/Laragon/www/` — rule đêm cấm, không làm.
- Commit / push / PR — không làm.
- Không truncate DB, không migrate:fresh. DB của task #4 giữ nguyên 3 patients.
