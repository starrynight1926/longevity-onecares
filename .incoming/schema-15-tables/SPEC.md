# SPEC — Schema DB OneCare365 Health Map

## Goal
Thiết kế schema DB Laravel để nhập liệu 1 hồ sơ OneCare365 Health Map (31 trang nội dung PDF `OneCare365_Genetic_Health_Map_Hoan_Thien.pdf`), đủ để task kế tiếp render lại PDF giống y mẫu. Chạy trên SQLite dev và sẵn sàng MySQL.

## Scope đêm nay (phase GRILL)
- VIẾT: `GRILL.md`, `NOTES.md`, `SPEC.md` (file này), `schema.sql` (DDL SQLite để preview).
- KHÔNG viết: file PHP Laravel, không init Laravel project, không sờ `F:/Laragon/www/lara-onecares` (rule phiên đêm: ở trong folder hiện tại).
- Task "build" (phiên sau) sẽ sinh migration/seeder PHP dựa trên SPEC này.

## Quyết định chính (và lý do)
| # | Quyết định | Lý do |
|---|---|---|
| 1 | Chia ~15 bảng, không nhồi JSON blob | Query được, validate được, user ghét "code chết / cột chết" (CLAUDE.md §3) |
| 2 | Catalog (gene/cancer/lab/section) tách khỏi result | 59 Gene cố định — không lặp lại trong mỗi report |
| 3 | 1 patient : N reports | PDF trang 11,25 có baseline/3m/6m/12m → cần versioning |
| 4 | Enum lưu là `string` + PHP enum cast | SQLite không hỗ trợ ENUM native, giữ cross-DB |
| 5 | `softDeletes()` trên `patients` + `reports` | Dữ liệu y tế không xóa cứng (CLAUDE.md §4) |
| 6 | `record_code` string unique ("OC365-GEN-0001") | Cho con người đọc và tra cứu |
| 7 | Catalog seeder dùng `updateOrCreate` theo `code` | Idempotent, không nhân đôi khi re-seed |
| 8 | Sample report lấy từ Ms. Trần Minh Anh (PDF trang 2) | 1 bộ số thật từ PDF để test render đối chiếu |
| 9 | Chưa gắn auth / `users` table | TASK chỉ nói form nhập; auth là task riêng |
| 10 | Dùng Laravel 11, PHP ≥8.2 | Laragon đã có (suy từ sự tồn tại `lara12-*` projects) |

## Danh sách bảng (15)

### Catalog (seed cố định)
- **`gene_catalog`** — 59 gene. Cột: `id`, `code` unique, `name_vi`, `category` (A..J), `order_no`, timestamps.
- **`cancer_catalog`** — 20 cancer. Cột: `id`, `code`, `name_vi`, `order_no`, timestamps.
- **`lab_catalog`** — ~32 xét nghiệm. Cột: `id`, `code`, `name`, `unit`, `ref_low`, `ref_high` nullable, `group` (huyết học/chuyển hóa/gan/thận/...), timestamps.
- **`section_catalog`** — 16 hạng mục báo cáo. Cột: `id`, `code`, `name_vi`, `name_en`, `order_no` (1..16), `icon_slug`, timestamps.

### Patient & report
- **`patients`** — `id`, `full_name`, `gender` (Nam/Nữ/Khác), `dob`, `phone` nullable, `email` nullable, `address` nullable, timestamps, softDeletes.
- **`family_history_items`** — `id`, `patient_id` FK, `condition` (Tăng huyết áp, ĐTĐ, Đột quỵ, Ung thư, Bệnh tim mạch...), `status` (Có/Không/Không rõ), `detail` nullable, timestamps.
- **`reports`** — `id`, `patient_id` FK, `record_code` unique ("OC365-GEN-0001"), `report_date`, `overall_score` tinyint nullable, `overall_grade` char(1) nullable (A/B/C/D), `biological_age` decimal(4,1) nullable, `chronological_age` decimal(4,1) nullable, `sleep_hours` decimal(3,1), `steps_per_day` int, `aerobic_minutes_week` int, `diet_note` text, `alcohol_note` text, `smoking_status`, `symptoms_text` text, `status` (draft/published), `created_by` nullable, timestamps, softDeletes.

### Report result layers
- **`report_gene_results`** — `id`, `report_id` FK, `gene_id` FK → gene_catalog, `risk_level` (Cao/Trung_binh/Trung_binh_dan_so/Thap). Unique (report_id, gene_id).
- **`report_cancer_results`** — `id`, `report_id`, `cancer_id`, `risk_level`. Unique (report_id, cancer_id).
- **`report_lab_results`** — `id`, `report_id`, `lab_id`, `value_num` decimal nullable, `value_text` nullable (cho kết quả định tính "Âm tính", "BI-RADS 1"), `note` nullable.
- **`report_sections`** — `id`, `report_id`, `section_id` FK → section_catalog, `score` tinyint nullable (0-100), `grade` char(1) nullable, `status_text` nullable ("Ổn định - tiếp tục dự phòng"), `interpretation_md` text (bullet diễn giải bác sĩ), `next_action_md` text (hành động tiếp theo). Unique (report_id, section_id).
- **`section_indicators`** — `id`, `report_section_id` FK, `label`, `baseline`, `threshold`, `target_12m`, `order_no`.
- **`report_priorities`** — `id`, `report_id`, `rank` (1..5), `title`, `description`, `priority_level` (Cao/Vua/Duy_tri), `icon_slug`.
- **`monitoring_milestones`** — `id`, `report_id`, `milestone_code` (NOW/M1/M3/M6/M9/M12), `label_vi`, `action_md`, `deliverables_md`, `order_no`.
- **`doctor_notes`** — `id`, `report_id` unique FK, `doctor_name` nullable, `consulted_at` nullable, `summary_md` text (6 bullet trang 31), `disclaimer_md` nullable.

## Dữ liệu seed

### Catalog
- **GeneCatalogSeeder**: 59 dòng. Nhóm A-J theo PDF trang 26-28:
  - A. Tim mạch & mạch máu não (12 gene)
  - B. Chuyển hóa, thận & gan (11)
  - C. Cơ xương khớp & vận động (6)
  - D. Thần kinh & nhận thức (8)
  - E. Mắt & thị lực (7)
  - F. Miễn dịch & viêm (4)
  - G. Hô hấp (2)
  - H. Tinh thần & giấc ngủ (4)
  - I. Tiêu hóa & dinh dưỡng (3)
  - J. Giác quan & chức năng (2)
- **CancerCatalogSeeder**: 20 dòng theo PDF trang 29 (Phụ lục Cancer Profile).
- **LabCatalogSeeder**: 32 xét nghiệm theo PDF trang 30 (Nguồn dữ liệu đầu vào) — chia group Khám/Huyết học/Chuyển hóa/Gan/Thận/Tim/Nội tiết/Dấu ấn ung thư.
- **SectionCatalogSeeder**: 16 hạng mục theo PDF trang 6 (Nội dung báo cáo). Code `OVERALL_SCORE`, `BIO_AGE`, `CV_STROKE`, ..., `MONITORING_PLAN`.

### Sample report (Ms. Trần Minh Anh)
- 1 patient: Nữ, dob 1988-06-15.
- 1 report: record_code `OC365-GEN-0001`, report_date 2026-12-18, overall_score 77 grade B, bio_age 36.4, chrono 38.5.
- 5 family_history_items đúng PDF trang 5.
- 59 gene results đúng trang 26-28 (Tăng homocysteine=Cao, Thoát vị đĩa đệm=Cao, Chuyển hóa rượu=Cao, Đau nửa đầu=Cao, Mất ngủ=Cao, Viêm mũi dị ứng=Cao, phần còn lại TB / TB dân số / Thấp).
- 20 cancer results trang 29.
- Lab results: albumin 43, creatinine 80, glucose 5.2, hs-CRP 1.8, MCV 89, RDW 13, ALP 72, WBC 5.8, HbA1c 5.8, LDL 3.2, triglyceride 1.9, AST 22, ALT 30, GGT 34, HBsAg "Âm tính", eGFR 87, acid uric 350, calci 2.32, TSH 2.2, FT4 1.25, SpO2 98, homocysteine 14.8.
- 13 report_sections có điểm (các section 3-13 đều có score; section 1 OverallScore có 77; section 2 BioAge có bio_age; section 14-16 không có score, chỉ interpretation).
- section_indicators cho mỗi section theo bảng "Theo dõi các chỉ số chính" trong PDF.
- 5 report_priorities trang 24.
- 6 monitoring_milestones trang 25.
- 1 doctor_notes với 6 bullet trang 31.

## Out of scope đêm nay
- Code PHP migration/seeder thật (sẽ sinh ở task build).
- Laravel project init.
- Form Blade, controller, route, PDF render — là task 3,4 trong one-care-ui.md.
- Auth, phân quyền admin/user.
- Index/performance tuning (dev scale vài trăm hồ sơ, PRIMARY + FK index đủ).
- Đa ngôn ngữ (chỉ Vietnamese).
- Multi-tenant.
- API JSON.

## Cách verify sáng mai
1. Đọc `SPEC.md` + `GRILL.md` + `NOTES.md`. Nếu quyết định ổn → chuyển sang task build.
2. Preview DDL: `sqlite3 :memory: < schema.sql` (nếu có SQLite CLI). Không error = schema hợp lệ về syntax.
3. Checklist khi build (phase sau):
   - [ ] Catalog seeder chạy xong: `gene_catalog`=59, `cancer_catalog`=20, `section_catalog`=16, `lab_catalog`=32 dòng
   - [ ] Sample seeder chạy xong: tồn tại 1 row `reports` với `record_code='OC365-GEN-0001'`
   - [ ] `report_gene_results` của report đó = 59 dòng; `report_cancer_results` = 20 dòng
   - [ ] `report_sections` = 16; `report_priorities` = 5; `monitoring_milestones` = 6
   - [ ] Query `SELECT value_num FROM report_lab_results JOIN lab_catalog ON ... WHERE lab.code='HBA1C'` trả về 5.8
   - [ ] Re-seed lần 2 không nhân đôi (idempotent)
   - [ ] PHPUnit test SQLite in-memory: migrate + seed không error
