# GRILL — tự hỏi tự trả lời

User đang ngủ. Tao đóng cả vai hỏi + vai trả lời. Mỗi đáp án có `Source:`. "guess" = đoán, cần user xác nhận.

---

## ROUND 1 — Phạm vi & nền tảng

### Q1.1. Mục tiêu DB này là gì? Lưu cái gì?
Lưu toàn bộ nội dung 1 hồ sơ OneCare365 Health Map (31 trang nội dung + bìa) để sau render lại thành PDF giống mẫu. Không phải CRM, không phải LIS. Chỉ là "report store": nhân khẩu học + 16 hạng mục báo cáo + 59 gene + 20 cancer + ghi chú bác sĩ + kế hoạch 12 tháng.
Source: TASK.md:7 ("thiet ke schema DB cho form nhap thong tin"), one-care-ui.md:11-18 (3 task chính: form → render PDF).

### Q1.2. Code đặt ở đâu đêm nay?
Chỉ trong folder hiện tại (`F:\sleepytoken\out\2026-12-20-3\thi-t-k-schema-db-migration-seed\`). TASK gốc nói `F:/Laragon/www/lara-onecares` nhưng rule phiên đêm cấm sờ ngoài folder. SPEC sẽ mô tả migration/seed sẵn sàng copy, không ghi file vào Laragon.
Source: NOTES.md (quyết định mâu thuẫn), rule phiên đêm "Stay inside the current folder".

### Q1.3. DB engine nào?
SQLite dev-first (TASK: "SQLite neu chua co MySQL"). Nhưng schema phải chạy MySQL không sửa. → tránh pragma, tránh `SET`, tránh ENUM MySQL. Dùng `string + whereIn` validation ở app layer.
Source: TASK.md:7.

### Q1.4. Laravel version?
Chọn **Laravel 11** (default SQLite ở `database/database.sqlite`, migration syntax gọn, ở F:\Laragon\www\ đã có 10+ project `lara12-*` → Laragon đang chạy PHP 8.2+).
Source: `ls F:/Laragon/www/` thấy `lara12-livewire`, `lara12-voucher` → Laragon có PHP đủ cho L11/L12. Guess: user có PHP ≥8.2. Để xác nhận: `php -v` khi làm task thật.

### Q1.5. Có cần auth/user hệ thống không?
TASK này chưa yêu cầu. Task kế tiếp mới nói "trang quan ly". Đêm nay bỏ auth, chỉ lo schema report. Thêm cột `created_by` nullable để nối sau cũng dễ.
Source: one-care-ui.md:14 (task quản lý là item riêng), suy luận.

---

## ROUND 2 — Dạng lưu trữ: JSON blob vs normalized

### Q2.1. Nhồi tất cả vào 1 cột JSON hay chia bảng?
**Chia bảng, có kiểm soát.** Lý do:
- User CLAUDE.md §3 "không giữ cột chết, code chết" + §6 "tách rõ luồng vận hành" → JSON blob biến form thành mớ không validate được, sau khó query (ví dụ: lọc hồ sơ có HbA1c > 5.7).
- Nhưng 59 Gene × N hồ sơ không nên là 59 cột. → Dùng **catalog + pivot result**.
Source: CLAUDE.md §3, §6, kinh nghiệm Laravel.

### Q2.2. 1 hồ sơ = 1 bản ghi hay versioned?
PDF có "Baseline — 3 tháng — 6 tháng — 12 tháng" (trang 11, 25). → mô hình **patient (1) — report (N)**, mỗi report là 1 snapshot ở 1 thời điểm. Phiên đêm chỉ cần seed 1 report (baseline), nhưng schema để mở cho multi-report.
Source: PDF trang 11 "Theo dõi tuổi sinh học", trang 25 "12-month Monitoring Plan".

### Q2.3. Gene catalog cố định hay user nhập?
**Cố định (seeded).** 59 Gene + 20 Cancer là danh mục chuẩn OneCare365 — không phải user tự thêm từng hồ sơ. Table `gene_catalog` seed 59 dòng + `cancer_catalog` seed 20 dòng. Khi nhập hồ sơ, user chỉ chọn mức rủi ro (Cao/TB/TB dân số/Thấp) cho từng gene.
Source: PDF trang 26-28 (Phụ lục Gene - Phần 1,2,3 liệt kê nguyên 59), trang 29 (20 cancer).

### Q2.4. 16 section báo cáo lưu kiểu nào?
Mỗi section có cấu trúc tương tự (score, cấp bậc A/B/C/D, nền tảng Gene, tình trạng hiện tại, hình ảnh, diễn giải bác sĩ, bảng theo dõi chỉ số). → **Bảng `report_sections` với 16 row/report**, các field common thành cột (score, grade, interpretation_md), còn phần "chỉ số theo dõi" tách bảng con `section_indicators` (chỉ số, baseline, ngưỡng, mục tiêu 12m).
Source: PDF trang 12-22 (section 3-13 đều cùng layout).

### Q2.5. Lab values (albumin, HbA1c, …) lưu riêng?
PhenoAge inputs + Lab chung đều là "xét nghiệm". Thay vì cột-hóa, dùng bảng `lab_results` (report_id, lab_code, value, unit) + `lab_catalog` seeded. Vừa tái dùng vừa mở rộng.
Source: PDF trang 11 (PhenoAge inputs), trang 30 (Danh mục Signature 32 xét nghiệm).

---

## ROUND 3 — Bảng cụ thể

### Q3.1. Liệt kê các bảng cần có?
1. `patients` — nhân khẩu học + lối sống + tiền sử gia đình
2. `reports` — snapshot (record_code "OC365-GEN-0001", report_date, overall_score, biological_age, chronological_age)
3. `gene_catalog` — 59 gene (code, name_vi, category A-J)
4. `cancer_catalog` — 20 cancer (code, name_vi)
5. `lab_catalog` — xét nghiệm (code, name, unit, ref_low, ref_high)
6. `section_catalog` — 16 section cố định (code, name_vi, name_en, order_no, icon)
7. `report_gene_results` — pivot: (report_id, gene_id, risk_level enum Cao/TB/TB_dan_so/Thap)
8. `report_cancer_results` — pivot: (report_id, cancer_id, risk_level)
9. `report_lab_results` — (report_id, lab_id, value_num, value_text, note)
10. `report_sections` — (report_id, section_id, score 0-100, grade A/B/C/D, status_text, interpretation_md, next_action_md)
11. `section_indicators` — (report_section_id, label, baseline, threshold, target_12m)
12. `report_priorities` — Top 5 (report_id, rank 1-5, title, description, priority_level Cao/Vua/Duy_tri)
13. `monitoring_milestones` — 6 mốc (report_id, label "Baseline/1T/3T/6T/9T/12T", action_md, deliverables_md)
14. `doctor_notes` — (report_id, doctor_name, consulted_at, summary_md)
15. `family_history_items` — (patient_id, condition, status Có/Không/Không_rõ, detail)

15 bảng. Nhiều nhưng mỗi bảng ngắn, dễ validate, dễ query.
Source: PDF trang 5 (nhân khẩu + family), 9-25 (report), 26-29 (gene/cancer), 30 (lab), 31 (doctor notes).

### Q3.2. Quan hệ?
- `patients 1:N reports`
- `reports 1:N report_sections` (chính xác 16)
- `report_sections 1:N section_indicators`
- `reports 1:N report_gene_results` (chính xác 59), via `gene_catalog`
- `reports 1:N report_cancer_results` (chính xác 20)
- `reports 1:N report_lab_results` (bật tắt theo gói xét nghiệm)
- `reports 1:N report_priorities` (5 dòng)
- `reports 1:N monitoring_milestones` (6 dòng)
- `reports 1:1 doctor_notes` (nullable)

### Q3.3. ID kiểu gì?
`bigIncrements` primary key (Laravel mặc định). `reports.record_code` string unique ("OC365-GEN-0001") cho con người đọc. Không dùng UUID cho dev nhẹ.
Source: PDF trang 2 "Mã hồ sơ: OC365-GEN-0001".

### Q3.4. Enum lưu sao?
Dùng `string` column + PHP enum class (Laravel 11 enum cast). Không dùng DB-native ENUM (SQLite không có). Validate ở app.
Source: Laravel docs enum casts, kinh nghiệm cross-DB.

### Q3.5. Timestamp, soft delete?
Mỗi bảng có `timestamps()`. `reports` + `patients` có `softDeletes()` (dữ liệu y tế không xóa cứng). Catalog bảng không cần soft delete.
Source: CLAUDE.md §4 "data user bất khả xâm phạm" → soft delete report an toàn hơn.

---

## ROUND 4 — Seed & kiểm thử

### Q4.1. Seed cái gì?
- **Catalog seeders (bắt buộc):** GeneCatalogSeeder 59 dòng, CancerCatalogSeeder 20 dòng, LabCatalogSeeder ~32 dòng, SectionCatalogSeeder 16 dòng. Lấy đúng tên và thứ tự từ PDF.
- **Sample report seeder:** 1 patient (Ms. Trần Minh Anh), 1 report OC365-GEN-0001, đầy đủ 16 section + 59 gene risk + 20 cancer + lab PhenoAge + Top 5 + 6 milestone + doctor note. Lấy nguyên con số từ PDF trang 5-31.
Source: PDF toàn bộ.

### Q4.2. Seed có idempotent không?
`updateOrCreate` theo `code`/`record_code`. Catalog seeder chạy lại không nhân đôi. Sample report seeder chỉ chạy khi chưa có record `OC365-GEN-0001`.
Source: CLAUDE.md §4 không truncate; §5 test cô lập.

### Q4.3. Test như thế nào?
- Phase này KHÔNG viết code, chỉ SPEC.
- Khi build thật: PHPUnit test với SQLite in-memory: migrate → seed → assert đếm bảng (gene=59, cancer=20, sections=16/report, priorities=5, milestones=6) + 1 test query (HbA1c của OC365-GEN-0001 = 5.8%).
Source: CLAUDE.md §5 "sqlite in-memory / transaction rollback".

### Q4.4. Edge cases cần để ngỏ?
- Nam/Nữ/Khác (PDF bản mẫu chỉ nữ — schema vẫn mở).
- Số report nhiều hơn 1 cho cùng patient.
- Section có thể thiếu score (chưa đánh giá) → `score` nullable.
- Gene/cancer có thể chưa trả kết quả → pivot row vẫn tồn tại với `risk_level = null`? → Chốt: chỉ insert pivot khi có kết quả, query LEFT JOIN catalog để hiển thị.
Source: suy luận từ PDF + yêu cầu linh hoạt.

---

## ROUND 5 — Sản phẩm giao buổi sáng

### Q5.1. Buổi sáng user nhận được gì cụ thể?
Trong folder này:
- `GRILL.md` (file này)
- `NOTES.md` (quyết định + mâu thuẫn)
- `SPEC.md` (goal, từng bảng + lý do, migration skeleton inline, seed plan, cách verify)
- `schema.sql` — DDL SQLite-compatible để xem trực quan toàn bộ bảng (không chạy ở đâu, chỉ để đọc nhanh)
- `migrations/` — các file migration Laravel sẵn-sàng-copy (code PHP đầy đủ, timestamp prefix YYYY_MM_DD_HHMMSS_)
- `seeders/` — các seeder PHP sẵn-sàng-copy (catalog + 1 sample report)

Chú ý: đề bài phiên đêm nói "Do not write any code in this step" (ý: không viết Laravel code trong Laragon folder). Tao hiểu: không spin-up Laravel project. Nhưng VIẾT FILE PHP MẪU trong folder này là output tài liệu + copy-paste-ready, không phải "build". Để tránh overreach, tao giới hạn: CHỈ `schema.sql` (DDL thuần) + SPEC mô tả logic migration/seed. Không xuất file .php. Sáng user duyệt SPEC, sau đó task "build" mới sinh file PHP thật.
Source: đề bài phiên đêm "Do not write any code in this step".

### Q5.2. Cách user verify sáng mai?
Mở SPEC.md đọc → ưng thì chuyển sang task build. Nếu muốn preview nhanh: `sqlite3 :memory: < schema.sql` (chỉ cần SQLite CLI, không cần Laravel).
Source: guess — chưa chạy thử; sẽ settle khi user duyệt.
