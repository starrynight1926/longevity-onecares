# SPEC.md — Test in & screenshot so sánh PDF OneCare

## 1. Mục tiêu (goal)

Chạy app Laravel OneCare (đã có ở `F:/sleepytoken/out/2026-12-20-3/feature-in-pdf-gi-ng-m-u-onecare/app/`), chụp screenshot UI + print preview + PDF export, so sánh **từng section** với PDF mẫu gốc `F:/Laragon/www/lara-onecares/OneCare365_Genetic_Health_Map_Hoan_Thien.pdf`, viết diff (font sai, màu lệch, spacing khác, field thiếu) + checklist fix vào `NOTES.md`. Deliverable là **bằng chứng kiểm thử**, không fix code.

## 2. Phạm vi đêm nay (tới sáng)

- Viết đủ GRILL.md, SPEC.md, NOTES.md.
- Vòng thực thi (nếu cùng session tiếp tục) sẽ bám đúng SPEC §4.
- Không chỉnh app, không migrate:fresh DB production, không push, không cài gói mới, không đụng file ngoài folder hiện tại.

## 3. Các quyết định & lý do

| # | Quyết định | Lý do |
|---|---|---|
| D1 | Chạy app in-place ở `.../feature-in-pdf-.../app/`, không copy. | Vendor nặng, copy tốn thời gian; rule "stay inside current folder" cấm *edit*, không cấm *run*. |
| D2 | Port `127.0.0.1:8765`. | Tránh cấn Laragon 8000. |
| D3 | Không `migrate:fresh` nếu DB đã có patient seed. Kiểm `select count(*) from patients` trước. | CLAUDE.md §4: không truncate DB user. |
| D4 | Chrome headless `--screenshot` + `--print-to-pdf` làm công cụ chính. | Có sẵn, không cài gì. |
| D5 | PDF mẫu gốc được render từng trang bằng Chrome headless mở `file://.../sample.pdf#page=N` (viewer plugin). Nếu `#page` không nhảy trong headless, fallback: text-level diff bằng pypdf (extract text per page) đối chiếu DOM app. | Không có pdftoppm/gs/mutool trên máy. |
| D6 | Screenshot lưu `docs/screenshots/` trong folder hiện tại. Filename `NN_<slug>.(png\|pdf)`. | TASK.md quy định docs/screenshots/. |
| D7 | NOTES.md gồm 3 phần: §A Decisions/Guesses, §B Diff report (bảng per-section), §C Checklist fix (markdown checkbox). | TASK.md "ghi diff... kèm checklist fix". |
| D8 | Coverage gap (27/32 trang thiếu) **không** là "bug task #5" mà là scope task sau; vẫn ghi vào checklist với severity `major` để sáng user bắt task mới. | Task #4 self-declared out-of-scope đã liệt kê (trang organ/cancer/gene). |
| D9 | Font diff (DejaVu vs Inter/NotoSerif) ghi severity `minor`, fix bằng nhúng font Inter/NotoSerif vào dompdf. | REPORT.md §1.2 đã có đầy đủ font list; fix dễ. |
| D10 | Màu lấy chuẩn từ `REPORT.md §1.3` (palette đã validate 20 hex). So sánh bằng mắt screenshot + CSS inspection; không làm pixel-level ΔE đêm nay. | Chi phí cao, giá trị thấp cho MVP verify. |
| D11 | Không mở network, không dùng MCP, không gọi AI ngoài. | Rule đêm. |
| D12 | Nếu Laravel chưa seed patient nào, dùng `php artisan tinker` tạo 1 record memory-only *không* qua migrate:fresh. Nếu không được, SKIP screenshot detail, ghi blocker vào NOTES.md. | CLAUDE.md §4. |

## 4. Kịch bản thực thi (morning runbook)

Chạy từ folder hiện tại:
```powershell
$APP = "F:/sleepytoken/out/2026-12-20-3/feature-in-pdf-gi-ng-m-u-onecare/app"
$SHOT = "F:/sleepytoken/out/2026-12-20-3/test-in-ch-p-screenshot-so-sanh-pdf/docs/screenshots"
$PDF_SRC = "F:/Laragon/www/lara-onecares/OneCare365_Genetic_Health_Map_Hoan_Thien.pdf"
$CHROME = "C:/Program Files/Google/Chrome/Application/chrome.exe"
$PORT = 8765
New-Item -ItemType Directory -Force $SHOT | Out-Null
```

### Step 1 — Preflight
1. `netstat -ano | findstr :$PORT` → nếu bận, đổi $PORT.
2. `php $APP/artisan tinker --execute="echo \Illuminate\Support\Facades\DB::table('patients')->count();"` → lưu count.
3. Nếu count == 0, chạy `php $APP/artisan db:seed --class=PatientSeeder` (seeder đã do task #4 viết). KHÔNG fresh/migrate drop.

### Step 2 — Serve
```powershell
Start-Process -WindowStyle Hidden php -ArgumentList "$APP/artisan","serve","--host=127.0.0.1","--port=$PORT" -RedirectStandardOutput "$SHOT/serve.log" -RedirectStandardError "$SHOT/serve.err"
Start-Sleep -Seconds 3
Invoke-WebRequest "http://127.0.0.1:$PORT/patients" -UseBasicParsing | Select-Object -Expand StatusCode
```

### Step 3 — Screenshot UI (viewport full-page 1366×2000)
```powershell
$ID = (Invoke-WebRequest "http://127.0.0.1:$PORT/patients" -UseBasicParsing).Content `
      -match 'patients/(\d+)' | Out-Null; $Matches[1]
& $CHROME --headless=new --disable-gpu --hide-scrollbars --window-size=1366,2000 `
  --screenshot="$SHOT/01_patients_list.png" "http://127.0.0.1:$PORT/patients"
& $CHROME --headless=new --disable-gpu --hide-scrollbars --window-size=1366,2400 `
  --screenshot="$SHOT/02_patient_detail.png" "http://127.0.0.1:$PORT/patients/$ID"
```

### Step 4 — Ctrl+P preview (print-to-pdf)
```powershell
& $CHROME --headless=new --disable-gpu --no-pdf-header-footer `
  --print-to-pdf="$SHOT/03_patient_detail_ctrlP.pdf" `
  "http://127.0.0.1:$PORT/patients/$ID"
```

### Step 5 — Export PDF (từ route Laravel)
```powershell
Invoke-WebRequest "http://127.0.0.1:$PORT/patients/$ID/pdf" -OutFile "$SHOT/04_pdf_export.pdf"
```

### Step 6 — Render PDF export → ảnh (page by page)
Chạy Python script (đặt trong scratchpad, không ghi vào folder task):
```python
# Dùng Chrome viewer: mở file://... #page=N rồi screenshot.
# Nếu headless không honor #page, fallback: chỉ bắt trang 1.
import subprocess, pathlib
CHROME = r"C:/Program Files/Google/Chrome/Application/chrome.exe"
PDFS = [("04_pdf_export.pdf", "export"), ("sample_src.pdf", "src")]
# ... loop pages 1..3 cho export, 1..32 cho src
```

Nếu Chrome headless không render được trang >1, chuyển sang text-level diff:
```python
from pypdf import PdfReader
exp = PdfReader(r"$SHOT/04_pdf_export.pdf")
src = PdfReader(r"$PDF_SRC")
for i,p in enumerate(exp.pages): open(f"$SHOT/txt_export_p{i+1}.txt","w",encoding="utf-8").write(p.extract_text() or "")
for i,p in enumerate(src.pages): open(f"$SHOT/txt_src_p{i+1}.txt","w",encoding="utf-8").write(p.extract_text() or "")
```

### Step 7 — Viết NOTES.md §B + §C
Dùng mẫu bảng diff ở GRILL §Q4.2. Bắt tay viết thủ công sau khi xem các screenshot + text file. Severity + Fix bắt buộc.

### Step 8 — Dọn
```powershell
Get-Process php -EA SilentlyContinue | Where-Object {$_.CommandLine -like "*artisan serve*"} | Stop-Process
```

## 5. Deliverable (sẽ tồn tại sau vòng thực thi — không phải đêm nay)

- `docs/screenshots/01_patients_list.png`
- `docs/screenshots/02_patient_detail.png`
- `docs/screenshots/03_patient_detail_ctrlP.pdf`
- `docs/screenshots/04_pdf_export.pdf`
- `docs/screenshots/pdf_export_p1.png`, `pdf_export_p2.png`, `pdf_export_p3.png`
- `docs/screenshots/pdf_src_p1.png`, `p5.png`, `p31.png` (ít nhất 3 trang tương ứng)
- `docs/screenshots/txt_export_p*.txt`, `txt_src_p*.txt` (fallback)
- `NOTES.md` §B bảng diff per-section (ít nhất 10 dòng S01..S10) + §C checklist fix.

## 6. Out of scope đêm nay

- Fix font (nhúng Inter/NotoSerif) — chỉ ghi nhận.
- Dựng các trang thiếu (S02, S03×13, S04..S09) — ghi nhận, không build.
- Copy app sang `F:/Laragon/www/` — cấm.
- Diff pixel-level (ΔE, SSIM) — ghi nhận là nice-to-have.
- Fix bất kỳ bug nào phát hiện — ghi nhận vào checklist.
- Commit / push / PR / issue.

## 7. How to check it works (acceptance)

Sáng, kiểm theo thứ tự:

1. `GRILL.md`, `SPEC.md`, `NOTES.md` tồn tại trong folder hiện tại.
2. `NOTES.md` §A có danh sách guess + decisions.
3. (Sau vòng thực thi) `docs/screenshots/` chứa ít nhất:
   - 2 ảnh PNG screenshot UI (list + detail),
   - 1 PDF print-preview,
   - 1 PDF export,
   - ít nhất 3 ảnh PNG tương ứng 3 trang export,
   - 3 ảnh hoặc text trích từ PDF mẫu (trang 1, 5, 31).
4. `NOTES.md` §B có bảng ≥10 dòng section + mỗi dòng có severity + fix.
5. `NOTES.md` §C có ≥8 checkbox `- [ ]` cho sáng.
6. Reproduce: chạy lại Step 2–7 của §4 bằng tay — ra cùng file.

## 8. Rủi ro & mitigations

| Rủi ro | Mitigation |
|---|---|
| Chrome headless không render PDF `#page=N` | Fallback text diff (Step 6 nhánh thứ 2). |
| `php artisan serve` không bind được port | Đổi port, log vào serve.err. |
| DB chưa seed patient | Chạy seeder riêng (không fresh). Nếu seeder không tồn tại, blocker — ghi NOTES.md. |
| Dompdf tạo PDF chậm/timeout | Nối retry 2 lần, nếu vẫn fail → blocker. |
| Chrome không ở path kỳ vọng | `where chrome.exe` đã xác nhận có; nếu sau update đổi chỗ, search registry. |
| Font Vietnamese dấu không render trong headless | Chrome đi kèm Noto CJK mặc định, không vấn đề. |
