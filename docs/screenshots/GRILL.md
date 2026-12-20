# GRILL.md — Test in & screenshot so sánh PDF

Mục đích: user ngủ, tao vừa hỏi vừa trả thay. Mỗi vòng là mọi câu hỏi mà tiền đề đã chốt. Nguồn trong mục `Source:` là bằng chứng; nếu đoán thì ghi `Source: guess` kèm điều kiện xoá nghi ngờ. Các guess được gom đầu NOTES.md để sáng user đọc trước.

---

## Vòng 1 — Tiền đề & môi trường

### Q1.1  Task này đứng ở đâu trong chuỗi one-care-ui.md?

Task #5 (`test in bang Ctrl+P... chup screenshot... so sanh PDF goc... ghi diff vao NOTES.md`). Phụ thuộc #4 (feature-in-pdf). Ba task tiền nhiệm (#1 PDF research, #3 UI form, #4 PDF feature) đã **done** theo `F:/sleepytoken/out/2026-12-20-3/tasks.json`.
Source: `F:/sleepytoken/projects/one-care-ui.md:16`; `F:/sleepytoken/out/2026-12-20-3/tasks.json` (status: done cho 4 task trước).

### Q1.2  App để test nằm ở đâu, chạy được không?

Nằm ở `F:/sleepytoken/out/2026-12-20-3/feature-in-pdf-gi-ng-m-u-onecare/app/` — Laravel full stack (artisan/composer/vendor/public/routes). Có route `GET /patients/{patient}/pdf` tên `patients.pdf`, action `PatientController@pdf` stream dompdf; template `resources/views/pdf/patient.blade.php` 3 trang (Bìa / S01 / Doctor Notes). Đã verify pass `php artisan test --filter=PdfExportTest` 3/3, generate `sample.pdf` ~1.5 MB ký `%PDF-1.7`.
Source: `F:/sleepytoken/out/2026-12-20-3/feature-in-pdf-gi-ng-m-u-onecare/DONE.md`; `.../app/resources/views/pdf/patient.blade.php` (đã đọc 100 dòng đầu).

### Q1.3  Tao được phép làm gì với app sibling?

Rule đêm: "stay inside the current folder. Do not edit or delete anything outside it." → Được **đọc** app sibling, được **chạy** app ở chỗ nó đang nằm (chạy không phải "edit or delete"), nhưng không sửa file ngoài. Mọi artifact (screenshot, PDF export, báo cáo diff) đi vào folder hiện tại. Nếu phải sửa (ví dụ patch `.env` để trỏ SQLite), tao **copy app sang scratchpad** rồi chạy từ đó.
Source: user's own prompt ở message hiện tại ("Stay inside the current folder...").

### Q1.4  Có cần tới `F:/Laragon/www/lara-onecares/` không?

Có — chứa PDF mẫu gốc `OneCare365_Genetic_Health_Map_Hoan_Thien.pdf` để so sánh. Chỉ **đọc**, không ghi.
Source: `ls F:/Laragon/www/lara-onecares` → chỉ 1 file PDF.

### Q1.5  Máy có sẵn công cụ gì để chụp & diff?

| Công cụ | Có? | Dùng cho |
|---|---|---|
| Chrome 64-bit `C:/Program Files/Google/Chrome/Application/chrome.exe` | ✓ | headless screenshot, print-to-pdf, render PDF trang-by-trang |
| PHP 8.2 (`F:/Laragon/bin/php/php-8.2/php.exe`) | ✓ | `php artisan serve` |
| Python 3.13 + Pillow 12.3 + pypdf 6.14.2 | ✓ | pixel diff, so sánh ảnh |
| pdftoppm / Ghostscript / mutool | ✗ | (không cần, Chrome render PDF được) |
| ImageMagick | ✗ | (dùng Pillow thay) |

Source: `where chrome`, `where php`, `where python`, `python -c "import PIL, pypdf"` (vừa chạy); Chrome headless `--print-to-pdf` / `--screenshot` là feature chính thống, có từ Chrome 59 (<https://developer.chrome.com/blog/headless-chrome>).

### Q1.6  Đêm nay viết code không?

**Không.** User chỉ dẫn: "Before any code, grill this idea... Do not write any code in this step." Vòng hiện tại là spec. SPEC.md sẽ là script cho sáng/vòng thực thi tiếp theo.
Source: message user hiện tại.

### Q1.7  "Nothing is built yet" — nhưng app đã có ở sibling folder, có mâu thuẫn?

Mâu thuẫn ngữ cảnh: user nói "Nothing is built yet" tại folder task này. Folder `test-in-ch-p-screenshot-so-sanh-pdf/` thực tế trống (chỉ TASK.md + .git + .sleepytoken) — đúng là "chưa build gì trong scope folder này". App để test là output task #4, nằm folder khác. Tao đọc câu "nothing is built yet" nghĩa là **task #5 chưa có deliverable**, không nghĩa là "app chưa tồn tại".
Source: `ls` folder hiện tại (TASK.md + .git + .sleepytoken); `F:/sleepytoken/out/2026-12-20-3/feature-in-pdf-gi-ng-m-u-onecare/DONE.md` xác nhận app tồn tại.

---

## Vòng 2 — Mức bao phủ app hiện có vs PDF mẫu gốc

### Q2.1  PDF mẫu gốc có mấy section?

**10 section logic** (S01..S10) + chrome + bìa, trải 32 trang A4. Chi tiết trong `REPORT.md` của task #1:
- S00 chrome/intro: trang 1–4, 6–8
- **S01** Thông tin cá nhân & tiền sử (trang 5)
- **S02** ONECARE365 HEALTH MAP (trang 9)
- **S03** 13 hệ cơ quan (trang 10–22) — 13 trang/subsection
- **S04** Cancer Risk Map (trang 23)
- **S05** Top 5 Health Priorities (trang 24)
- **S06** 12-month Monitoring Plan (trang 25)
- **S07** Phụ lục Gene A/B/C (trang 26–28)
- **S08** Phụ lục Cancer Profile (trang 29)
- **S09** Nguồn dữ liệu đầu vào (trang 30)
- **S10** Ghi chú của bác sĩ (trang 31)
- Trang 32 bìa sau trắng.

Source: `F:/sleepytoken/out/2026-12-20-3/c-pdf-onecare-va-vi-t-notes-md/REPORT.md` §1.4.

### Q2.2  App hiện in bao nhiêu section?

**3 trang**: Bìa · S01 · Doctor Notes. Trong 32 trang mẫu, app hiện phủ: trang 1 (bìa), trang 5 (S01), trang 31 (S10).
Source: `.../feature-in-pdf-gi-ng-m-u-onecare/DONE.md` (3 trang); `.../patient.blade.php` (đọc đủ 3 block page). Task #4 cũng đã tự khai: "Chưa làm: trang organ/cancer/gene (schema `patients` chưa có các bảng đó)."

### Q2.3  Diff mong đợi ở mức section-coverage?

Thiếu 7 section (S02 Healthmap, S03 13 organ, S04 Cancer Map, S05 Top5, S06 12-month, S07 Gene A/B/C, S08 Cancer appendix, S09 Inputs) — tức khoảng **27/32 trang** chưa dựng. Đây là diff *do thiết kế* (task #4 scope hẹp), không phải bug nên không "fix" trong task #5; checklist sáng chỉ **liệt kê** để task sau làm.
Source: suy ra từ Q2.1 + Q2.2.

### Q2.4  Font & màu — khả năng lệch?

- Template dùng `DejaVu Sans` / `DejaVu Serif` fallback (dompdf không có Inter/NotoSerif). PDF gốc dùng `Inter-Regular/Italic/Bold` + `NotoSerif-Bold` embedded subset. Dự đoán lệch: hình dáng chữ, kerning, cỡ tương đối, chiều cao dòng.
- Màu: template đã áp đúng `#283746 / #10293F / #607381 / #F7F5F0 / #2DAAA3 / #D6E0E4` (REPORT.md §1.3); **palette primary khớp**.
- Spacing: template dùng mm padding 20mm/18mm, PDF gốc nội dung bắt đầu y≈752pt (≈ top 10.7mm text baseline, Inter 14.99pt header). Khả năng chrome-top lệch vài mm.

Source: `.../patient.blade.php` (quy định font + màu); `REPORT.md` §1.2–1.3.

---

## Vòng 3 — Quy trình chạy & chụp

### Q3.1  Chạy app ở đâu — in-place hay copy?

**In-place** ưu tiên: `cd .../feature-in-pdf-gi-ng-m-u-onecare/app && php artisan serve --host=127.0.0.1 --port=8765`. Phải làm 2 tiền kiện:
1. DB: task #4 đã dùng SQLite (xem storage/database.sqlite ở app) — chỉ cần đảm bảo seeded. Nếu không, chạy `php artisan migrate:fresh --seed` **chỉ khi** không đè data user (DB này do task #4 tự sinh trong scope out/, không phải production).
2. `.env` đã có — không sửa.

Nếu phải patch (ví dụ port xung đột), copy folder `app/` sang scratchpad `C:/Users/admin/AppData/Local/Temp/claude/s/891511949039/scratchpad/app/` rồi chạy từ đó. Vendor nặng (~hàng trăm MB) — copy có thể lâu; thử in-place trước.

Source: Rule đêm; `DONE.md` cách chạy (`php artisan serve` → 127.0.0.1:8000). Chọn port 8765 để tránh cấn Laragon mặc định 8000 (nếu Laragon đang chạy).

### Q3.2  Port nào?

`127.0.0.1:8765` — hiếm bị chiếm, dễ nhận ra trong screenshot URL bar.
Source: guess; xoá nghi ngờ bằng `netstat -ano | findstr :8765` trước khi serve.

### Q3.3  Trang nào cần chụp?

1. `GET /patients` (danh sách)
2. `GET /patients/{id}` (chi tiết — nơi có nút "In PDF")
3. `GET /patients/{id}/pdf` — file PDF export, render từng trang.
4. **Ctrl+P preview** = Chrome print preview của `GET /patients/{id}`. Chrome headless có flag `--print-to-pdf` tạo PDF print preview (giả lập Ctrl+P). Lưu PDF này, so sánh với PDF export chính thức `/pdf`.

Source: TASK.md "test Ctrl+P preview và export PDF"; Chrome `--print-to-pdf` doc.

### Q3.4  Kỹ thuật chụp

```
chrome.exe --headless=new --disable-gpu --hide-scrollbars \
  --window-size=1366,2000 \
  --screenshot=docs/screenshots/01_patients_list.png \
  http://127.0.0.1:8765/patients
```
Full-page: thêm `--full-page-screenshot` (Chrome 128+) hoặc đặt `--window-size` đủ lớn.

Print preview capture:
```
chrome.exe --headless=new --disable-gpu \
  --print-to-pdf=docs/screenshots/03_patient_detail_ctrlP.pdf \
  --print-to-pdf-no-header \
  --no-pdf-header-footer \
  http://127.0.0.1:8765/patients/1
```

PDF → ảnh (mỗi trang 1 PNG), dùng Chrome xem PDF local:
```
chrome.exe --headless=new --disable-gpu \
  --window-size=1240,1754 \
  --screenshot=docs/screenshots/pdf_page01.png \
  "file:///F:/.../sample.pdf#page=1&zoom=100"
```
Lưu ý: headless Chrome PDF viewer chỉ render trang 1 trong 1 lần chạy; muốn trang N phải split PDF trước, hoặc mở trong chế độ `--headful` + screenshot. Backup plan: dùng Pillow + pypdf extract text + so sánh text; hoặc dùng `pdftocairo` nếu sáng tao có thể cài. **Đêm nay không cài gói.**

Source: Chrome headless flags <https://developer.chrome.com/docs/chromium/headless>; `--print-to-pdf` doc; Pillow không render PDF (known).

### Q3.5  Nếu Chrome PDF viewer không render trang N trong headless?

Fallback A: dùng `chrome --headless --print-to-pdf` cho sample.pdf là không có ý nghĩa. Fallback B: trích text từng trang bằng pypdf và so sánh **text-level** (có trong REPORT.md task #1 đã làm) — vẫn phát hiện field thiếu, nhưng không bắt được font/màu/spacing. Fallback C: mở sample.pdf bằng real Chrome window (không headless), dùng `--window-size` + `--screenshot` kết hợp `#page=N` — Chrome PDF viewer tôn trọng anchor `#page=` nhưng chỉ ổn khi window không headless.

Quyết định: SPEC ghi kế hoạch chính (headless screenshot 1 trang bìa + text diff cho các trang còn lại). Nếu sáng muốn full visual diff thì user tự chạy Fallback C với Chrome thật.

Source: guess (`#page=N` hành vi trong headless); xoá nghi ngờ bằng test 1 lần với trang 2 xem có render không.

---

## Vòng 4 — Diff & báo cáo

### Q4.1  Diff ghi ở đâu, mẫu nào?

Diff ghi vào `NOTES.md` của folder hiện tại (TASK.md yêu cầu "ghi diff vào NOTES.md kèm checklist fix cho sáng mai"). Trong folder này, `NOTES.md` dùng chung cả (a) sổ quyết định đêm + (b) diff report. Tách 2 phần rõ: §A Decisions/Guesses (đầu file), §B Diff report, §C Checklist.
Source: TASK.md; convention từ `NOTES.md` của task #1 sibling.

### Q4.2  Diff mô tả như thế nào?

Bảng per-section:

| Section | Có trong app? | Font đúng? | Màu đúng? | Spacing | Field thiếu | Severity | Fix |
|---|---|---|---|---|---|---|---|

Severity: `blocker` (không in nổi) · `major` (sai cấu trúc) · `minor` (lệch style). Checklist cuối: bullet có checkbox markdown `- [ ]` đúng format one-care-ui.md.

Source: TASK.md ("font sai, màu lệch, spacing khác, field thiếu").

### Q4.3  Screenshot filename convention

`docs/screenshots/NN_<slug>.png` — NN tăng dần theo kịch bản chụp. Ví dụ:
- 01_patients_list.png
- 02_patient_detail.png
- 03_patient_detail_ctrlP.pdf (print preview)
- 04_pdf_export_page1_cover.png
- 05_pdf_export_page2_s01.png
- 06_pdf_export_page3_doctor.png
- 10_original_pdf_page1_cover.png
- 11_original_pdf_page5_s01.png
- 12_original_pdf_page31_doctor.png
- 90_sidebyside_cover.png (nếu làm được ghép bằng Pillow)

Source: guess; xoá nghi ngờ bằng sáng user review.

---

## Vòng 5 — Ràng buộc & out-of-scope

### Q5.1  Không được làm gì?

- Không push, không PR, không email, không mua tool, không gửi network.
- Không đọc `.env`/secret.
- Không `truncate` DB hay `migrate:fresh` nếu DB có data user đang trong production. **DB SQLite ở `.../app/database/database.sqlite` là do task #4 tự sinh trong scope out/** nên seed lại được, nhưng tao kiểm tra kích thước + `select count` trước khi fresh để tránh phá seed đã có.
- Không cài npm/composer package mới.

Source: user's own global CLAUDE.md §4 ("Dữ liệu của user là bất khả xâm phạm") + rule đêm.

### Q5.2  Không fix app tối nay — đúng không?

Đúng. Task #5 là **verify + document diff**, không phải fix. Checklist fix là sản phẩm giao, không phải code patch. Fix nằm task sau (chưa có slug).
Source: TASK.md "kèm checklist fix cho sáng mai" (ý: sáng mới fix).

### Q5.3  Đêm nay có chạy app thật không?

**Đêm nay (vòng này) KHÔNG** — mới ở giai đoạn SPEC. Vòng tiếp theo (vòng *thực thi* sau khi SPEC chốt) sẽ chạy. Nếu user định nghĩa "tối nay chỉ grill + SPEC" thì sáng user bật tiếp lệnh "làm theo SPEC". Nếu user định nghĩa "tối nay làm toàn bộ task #5" thì tao đọc SPEC tự mình xong tự chạy luôn cho tới morning report — nhưng user's prompt hiện tại nói rõ "Do not write any code in this step" ⇒ step hiện tại dừng ở SPEC.
Source: user's prompt hiện tại.

---

## Vòng 6 — Deliverable đêm nay

### Q6.1  File nào phải tồn tại sau message này?

1. `GRILL.md` — file này.
2. `SPEC.md` — spec cho vòng thực thi.
3. `NOTES.md` — ít nhất §A (decisions + guesses). Diff report & checklist sẽ được vòng thực thi cập nhật thêm.

Source: user's prompt hiện tại ("Write every round, questions and answers, to GRILL.md. Then write SPEC.md... Decide, and write the decision and the reason in NOTES.md.").

### Q6.2  "Working project by morning" nghĩa là gì ở task này?

Task này là **kiểm thử + báo cáo**, không phải build sản phẩm chức năng. Vậy "working project" = bộ bằng chứng: screenshot rõ nét, NOTES.md có diff + checklist, có thể reproduce bằng cách chạy lại SPEC §How to check it works.

Source: diễn giải TASK.md's "What should exist by morning".
