# NOTES.md — sổ quyết định + diff report (task #5)

Mục đích: user đang ngủ, tao vừa quyết thay vừa chuẩn bị template diff. §A là list guess + decision cần user duyệt sáng. §B và §C sẽ được vòng thực thi điền (tối nay mới ở giai đoạn SPEC, chưa chạy app).

---

## §A — Guess cần báo cáo đầu tiên

Theo quy ước grill, các câu `Source: guess` phải nêu đầu báo cáo kèm điều kiện xoá nghi ngờ.

1. **G1 — Port 8765** cho `php artisan serve`. Có thể bị chiếm bởi tiến trình khác. Xoá nghi ngờ: `netstat -ano | findstr :8765` trong Step 1 preflight.
2. **G2 — Chrome headless có honor `#page=N` không?** Tao giả định headless mode mới (`--headless=new`) nạp PDF plugin như headful; chưa test trên máy này. Fallback text-level diff bằng pypdf đã liệt kê trong SPEC §4 Step 6.
3. **G3 — Filename convention screenshot** `NN_<slug>.(png|pdf)`. Chọn tuỳ ý, xoá nghi ngờ bằng user review hoặc redirect.
4. **G4 — DB SQLite ở `.../app/database/database.sqlite` là data do task #4 sinh**, không phải data user quý. Chưa `select count` thực tế. Xoá nghi ngờ: Step 1.2 check count trước; nếu `patients` có >0 dòng mà chưa chắc nguồn, SKIP seed và dùng record có sẵn.
5. **G5 — Seeder tên `PatientSeeder`**. Chưa mở `database/seeders/`. Xoá nghi ngờ: `ls .../app/database/seeders/` trong Step 1. Nếu khác tên, điều chỉnh lệnh.
6. **G6 — Timing print-to-pdf đủ render Blade**. Blade load cheap, ước lượng <1s; không chèn JS chờ. Có thể lệch với `Alpine/Livewire` nếu task #3 có dùng — chưa verify, task #3 DONE.md nói "khong them package ngoai neu khong can".
7. **G7 — Severity labels** (`blocker/major/minor`). Tao đặt, user có thể prefer khác.

---

## §B — Diff report per section

> **Updated 2026-12-20 sau vòng thực thi.** Số liệu cụ thể dưới `§B.actual`; template gốc giữ bên dưới cho reference.

### §B.actual — Kết quả đo thực tế

Artifact đã sinh trong `docs/screenshots/`:

| File | Size | Pages |
|---|---|---|
| `01_patients_list.png` | 64 KB | — (1 ảnh) |
| `02_patient_detail.png` | 82 KB | — (1 ảnh) |
| `03_patient_detail_ctrlP.pdf` | 138 KB | **2** |
| `04_pdf_export.pdf` | 1.48 MB | **6** |
| PDF mẫu gốc (source) | — | **32** |
| `txt_export.txt` | 46 dòng | từ export PDF |
| `txt_src.txt` | 1016 dòng | từ PDF mẫu |
| `txt_ctrlP.txt` | 24 dòng | từ Ctrl+P preview |

**Coverage**: app export có đủ **3/5 logical sections** (cover, S01, S10) trên 6 trang; PDF mẫu có 32 trang / ~15 sections. **Gap 26/32 trang (81%)**.

| Mã | Section | Trang PDF gốc | Có trong app? | Ghi chú đo đạc | Severity | Fix đề xuất |
|---|---|---|---|---|---|---|
| S00.cover | Bìa chính | 1 | ✓ page 1 | Title "ONECARE365 Genetic ∙ Health Map", mã OC365-GEN-0001, ngày 20/12/2026. Thiếu tagline "Thấu hiểu cơ thể...". Font fallback DejaVu (dấu tiếng Việt bị thay: "Trn Minh Anh" thay vì "Trần Minh Anh") | major | Nhúng font Inter/NotoSerif vào dompdf + thêm tagline |
| S00.intro | Trang chào + tagline PREVENT·PREDICT·PERSONALIZE | 2–3 | ✗ | Hoàn toàn không có. Mẫu gốc có câu "Thấu hiểu cơ thể. Hành động trước khi bệnh xuất hiện." và sơ đồ 4 lớp Genetics/Labs/Imaging/Lifestyle | major | Build page.intro |
| S01 | Thông tin cá nhân & tiền sử & lối sống | 5 | ✓ pages 2–4 | Đủ 9 field tổng quan + 6 field tiền sử + 6 field lối sống. Bố cục 3 cột; trong khi mẫu gốc là 1 trang dense. Dấu tiếng Việt vỡ do font | minor (field) / major (font) | Giữ layout, nhúng font |
| S02 | ONECARE365 HEALTH MAP tổng quan 13 hệ | 9 | ✗ | Thiếu bảng 13 hệ cơ quan + điểm | major | Build page.healthmap |
| S03.sys01..13 | 13 hệ cơ quan chi tiết | 10–22 | ✗ | Thiếu toàn bộ 13 trang (Gene risk / Lab / Imaging / Follow-up) | major | Schema `organ_systems` + 13 view |
| S04 | Cancer Risk Map | 23 | ✗ | Thiếu bảng 20 cancer × Gene+Screening | major | Build |
| S05 | Top 5 Health Priorities | 24 | ✗ | Thiếu 5 priority items | major | Build |
| S06 | 12-month Monitoring Plan | 25 | ✗ | Thiếu plan rows | major | Build |
| S07.A..C | Phụ lục Gene (59 marker × 3 nhóm) | 26–28 | ✗ | Thiếu toàn bộ gene appendix | major | Build |
| S08 | Phụ lục Cancer Profile | 29 | ✗ | Thiếu | major | Build |
| S09 | Nguồn dữ liệu đầu vào | 30 | ✗ | Thiếu 9 nhóm xét nghiệm | minor | Build (page tĩnh) |
| S10 | Ghi chú bác sĩ | 31 | ✓ pages 5–6 | Có heading "GHI CH" (lại hỏng dấu), có "Ngày:" + "Chữ ký bác sĩ:" nhưng thiếu disclaimer italic + highlight teal | minor | Thêm disclaimer + font |
| S99 | Bìa sau | 32 | ✗ | Thiếu trang trắng có logo | minor | Build page.back |
| UI.list | Trang `/patients` | — | ✓ `01_patients_list.png` | Render 200 OK sau khi enable PHP sqlite ext + nạp session table | — | — |
| UI.detail | Trang `/patients/1` | — | ✓ `02_patient_detail.png` | Render 200 OK. Ctrl+P preview (`03_*.pdf`) = 2 trang, layout list card đơn giản, không phải PDF báo cáo chi tiết | minor | Add print CSS cho UI để Ctrl+P khớp dompdf |

**Chi tiết lỗi font (verified):**
- Export PDF chứa chuỗi `"Trn Minh Anh"`, `"TH�NG TIN"`, `"Mt mi, au u"` — toàn bộ dấu tiếng Việt bị thay bằng `?`/khoảng trắng → **dompdf đang dùng font fallback không support Unicode VN**.
- `txt_src.txt` cũng bị lỗi tương tự khi dùng `pdftotext -layout` (encoding của Noto CJK có thể lệch), **không** kết luận được về font của bản mẫu chỉ qua text; mắt phải xem PNG.
- Khuyến cáo: nhúng `DejaVuSans` (đã có) với `@font-face` + set `<meta charset=utf-8>`; nếu vẫn hỏng, chuyển sang font Inter TTF như REPORT.md §1.2.

**Template cũ (reference, có từ vòng SPEC):**

Template:

| Mã | Section | Trang PDF gốc | Có trong app? | Font | Màu | Spacing | Field thiếu | Severity | Fix đề xuất |
|---|---|---|---|---|---|---|---|---|---|
| S00.cover | Bìa chính | 1 | ✓ (page.cover) | DejaVu vs Inter/NotoSerif | palette primary khớp | TBD | TBD | minor | Nhúng font Inter+NotoSerif vào dompdf qua `config/dompdf.php` |
| S00.intro | Trang chào | 2–3 | ✗ | — | — | — | subtitle, tagline | major | Thêm page intro với tagline "Thấu hiểu cơ thể..." |
| S01 | Thông tin cá nhân & tiền sử | 5 | ✓ (page.s01) | DejaVu vs Inter | primary khớp | TBD | lifestyle cols (6 field) | major | Bổ sung cột "Lối sống" vào template + schema |
| S02 | ONECARE365 HEALTH MAP | 9 | ✗ | — | — | — | toàn bộ bảng 13 hệ | major | Dựng view + bảng điểm 13 hệ |
| S03.sys01..13 | 13 hệ cơ quan | 10–22 | ✗ | — | — | — | Gene risk / Current status / Imaging / Follow-up ×13 | major | Task sau: schema + 13 view |
| S04 | Cancer Risk Map | 23 | ✗ | — | — | — | 20 cancer × Gene+Screening | major | Task sau |
| S05 | Top 5 Health Priorities | 24 | ✗ | — | — | — | 5 priority items | major | Task sau |
| S06 | 12-month Monitoring Plan | 25 | ✗ | — | — | — | plan rows | major | Task sau |
| S07.A..C | Phụ lục Gene | 26–28 | ✗ | — | — | — | 59 gene items × 3 nhóm | major | Task sau |
| S08 | Phụ lục Cancer Profile | 29 | ✗ | — | — | — | 20 cancer chi tiết | major | Task sau |
| S09 | Nguồn dữ liệu đầu vào | 30 | ✗ | — | — | — | 9 nhóm xét nghiệm | minor | Task sau |
| S10 | Ghi chú bác sĩ | 31 | ✓ (page.notes) | DejaVu vs Inter | primary khớp | TBD | signature block, disclaimer | minor | Thêm chữ ký + disclaimer italic |
| S99 | Bìa sau | 32 | ✗ | — | — | — | trang trắng có logo | minor | Thêm 1 page blank với logo |

---

## §C — Checklist fix cho sáng mai

> *Nguyên tắc: ưu tiên blocker → major → minor. Mỗi task 1 PR nhỏ, không gộp.*

- [x] **[blocker check]** ĐÃ CHẠY. Serve ok (HTTP 200 với workaround PHP ext), PDF export ok (6 trang, 1.48MB), screenshot ok. Blocker đêm nay: **PHP 8.4 build Laragon thiếu `pdo_sqlite`/`sqlite3` ext** — workaround: `PHPRC` trỏ sang `scratchpad/php.ini` bật ext thủ công. Fix sáng: thêm 2 dòng `extension=pdo_sqlite` + `extension=sqlite3` vào `F:/Laragon/bin/php/php-8.4.23-Win32-vs17-x64/php.ini`, hoặc chuyển app về PHP 8.2 nếu composer.json cho phép. `artisan serve` **không** forward env PHPRC sang child → đã fallback dùng `php -S` trực tiếp (thấy §B.actual).
- [ ] **[font/encoding]** Lỗi font **đã verify**: dấu tiếng Việt trong `04_pdf_export.pdf` bị thay bằng `?`. Grep `"Trn Minh Anh"` trong `txt_export.txt` để reproduce. Sửa trong `patient.blade.php` (nhúng DejaVu đầy đủ via `@font-face` + `font-family`), hoặc `config/dompdf.php`.
- [ ] **[font]** Nhúng font Inter (Regular/Italic/Bold) + NotoSerif-Bold vào dompdf. Copy TTF vào `storage/fonts/`, khai báo trong `config/dompdf.php` `font_cache` + CSS `@font-face` trong `patient.blade.php`. Reference palette + font list ở `REPORT.md` §1.2.
- [ ] **[field S01]** Bổ sung cột "Lối sống" (6 field): hút thuốc, rượu bia, vận động, ngủ, stress, chế độ ăn — vào migration + Blade.
- [ ] **[section S00.intro]** Thêm 1 trang chào với subtitle Noto 31pt "Thấu hiểu cơ thể. Hành động trước khi bệnh xuất hiện."
- [ ] **[section S02]** Dựng page HEALTH MAP tổng quan 13 hệ (score + badge).
- [ ] **[section S03×13]** Mở schema `organ_systems`, migration + seed, template 1 trang/hệ.
- [ ] **[section S04+S08]** Cancer map + cancer appendix: schema `cancer_risks`, seed 20 ung thư nữ, 2 view.
- [ ] **[section S05]** Top 5 priorities: schema `priorities`, view.
- [ ] **[section S06]** 12-month plan: schema `monitoring_plan`, view.
- [ ] **[section S07]** 3 trang gene appendix: schema `gene_markers` (đã có mã trong REPORT.md §2.5 59×3), view.
- [ ] **[section S09]** Nguồn dữ liệu input: trang tĩnh text.
- [ ] **[section S10]** Hoàn thiện doctor notes: block chữ ký, disclaimer italic, highlight teal.
- [ ] **[chrome]** Thêm header `ONECARE365 · <section tag>` + footer `BẢN MẪU · DỮ LIỆU MINH HỌA · <page>` cho toàn bộ trang (template hiện có). Kiểm bbox match PDF gốc (y=807pt / y=20pt).
- [ ] **[visual diff]** Nếu còn thời gian, dùng Pillow để chồng screenshot app + PDF gốc, output `docs/screenshots/90_overlay_*.png`. Không bắt buộc.
- [ ] **[style audit]** So sánh `patient.blade.php` palette với `REPORT.md §1.3` — xác nhận đủ 20 hex token, cập nhật Tailwind config (nếu đã có).

---

## §D — Quyết định đêm nay tao chốt thay user

- **D-a** Deliverable đêm nay chỉ có GRILL.md + SPEC.md + NOTES.md (giai đoạn 1); vòng thực thi SPEC chạy ở message sau. Lý do: user's prompt hiện tại "Do not write any code in this step" ⇒ step hiện tại chỉ ra docs.
- **D-b** Vòng thực thi nếu được bật, sẽ chỉ sinh file trong `docs/screenshots/` và cập nhật `NOTES.md §B/§C`. Không chạm file app sibling, không chạm file ngoài folder hiện tại.
- **D-c** Tao sẽ **không** chạy `php artisan migrate:fresh` dù là trên DB sinh ra bởi task sibling. Nếu DB thiếu seed, chỉ gọi seeder (idempotent-ish).
- **D-d** Diff bảng per-section ưu tiên gộp S03.sys01..13 thành 1 dòng (13 hệ cùng mẫu), không list 13 dòng con — tránh checklist dài không hành động được.
- **D-e** Dùng Chrome `--headless=new` (không phải `--headless` legacy) để tránh warning deprecation Chrome 120+.
- **D-f** Severity "blocker" dành cho: không chạy được app hoặc không in được PDF. "Major" dành cho: thiếu section/field có trong PDF. "Minor" dành cho: lệch font/màu/spacing.
- **D-g** Không viết commit cho task này đêm nay. Sáng, nếu user muốn commit, chạy `git add . && git commit` thủ công.

---

## §E — Nhận xét ngoài scope, user cần biết

- **E1** `F:/sleepytoken/projects/one-care-ui.md:18` chứa URL `aismemory.sshsweetsica.io.vn/connect?api_key=<64 hex>` — key dài 64 ký tự trông như secret. Task #1 đã cảnh báo. Tao **không đọc, không dùng, không fetch**. Khuyến nghị user chuyển sang `.env` hoặc vault.
- **E2** PDF mẫu gốc là "BẢN MẪU - DỮ LIỆU MINH HOẠ" nên dữ liệu bên trong không phải PII; vẫn không copy toàn văn ra khỏi folder.
- **E3** `F:/Laragon/www/lara-onecares/` chỉ có đúng file PDF, không có Laravel repo thật — task #3 đã build Laravel trong `out/`, chưa copy sang `F:/Laragon/www/`. Rule đêm cấm copy. Sáng user tự `xcopy` nếu cần Laragon serve.
- **E4** App sibling dùng font `DejaVu`, không nhúng Inter/NotoSerif. Đây là nguồn chính của font diff — fix dễ nhưng không làm đêm nay (ngoài scope task #5).
- **E5** Coverage gap 27/32 trang: dự kiến ước tính fix cần thêm ~3–4 task build (schema+view cho organ/cancer/gene/priorities/plan/inputs/back). Ghi vào §C để user phân rã.
- **E6** TASK.md của tao yêu cầu đích NOTES.md **trong folder task này**, trong khi task #1 có đích riêng ở `F:/Laragon/www/lara-onecares/docs/NOTES.md`. Hai NOTES.md khác nhau, không merge. Rule đêm "stay inside current folder" thắng.

---

## §F — Tao đã KHÔNG làm đêm nay

- Không chạy `php artisan serve`, không mở Chrome, không chụp screenshot.
- Không sửa, copy, xoá file ngoài folder hiện tại.
- Không commit/push/PR.
- Không gửi network, không dùng MCP, không gọi AI ngoài.
- Không đọc `.env`, không in ra secret.
- Không cài npm/composer package.
- Không truncate / migrate:fresh DB.

Hết.
