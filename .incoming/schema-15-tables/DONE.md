# DONE — Schema DB OneCare Health Map

## Đã làm gì

1. **SPEC.md + GRILL.md + NOTES.md** (do phiên trước viết) — đặc tả 15 bảng, 4 catalog seeder + 1 sample seeder, lý do từng quyết định.
2. **schema.sql** — DDL preview SQLite, 15 bảng + index.
3. **database/migrations/2026_12_20_000001_create_onecare_schema.php** — migration Laravel 11 chuẩn, tạo đủ 15 bảng, có FK cascade, unique, softDeletes, chạy được cả SQLite và MySQL.
4. **database/seeders/** — 5 seeder + DatabaseSeeder:
   - `GeneCatalogSeeder` — 59 gene chia 10 nhóm A–J (idempotent qua `updateOrInsert`).
   - `CancerCatalogSeeder` — 20 loại ung thư.
   - `LabCatalogSeeder` — 32 xét nghiệm với unit, ref_low/high, group.
   - `SectionCatalogSeeder` — 16 hạng mục báo cáo.
   - `SampleReportSeeder` — 1 hồ sơ Ms. Trần Minh Anh (`OC365-GEN-0001`) với đầy đủ 5 family history, 59 gene results (6 nguy cơ Cao), 20 cancer results, 22 lab values, 16 sections, 5 priorities, 6 milestones, 1 doctor_notes.
5. **verify.php** — script standalone (PDO SQLite, không cần Laravel) tái dựng schema + seed data y hệt, đối chiếu checklist §9 của SPEC. Dùng để verify thiết kế ngay cả khi Laravel project chưa tồn tại.

## Cách dùng trong 1–2 lệnh

**Verify độc lập (không cần Laravel):**
```bash
php verify.php
```
Kỳ vọng in `ALL CHECKS PASSED` (13/13 dòng OK).

**Khi init Laravel project (`F:/Laragon/www/lara-onecares`):**
```bash
cp -r database/migrations/* <laravel>/database/migrations/
cp -r database/seeders/*    <laravel>/database/seeders/
php artisan migrate --seed
```
(Nếu Laravel project chưa tồn tại, chạy `composer create-project laravel/laravel lara-onecares` trước, cấu hình `DB_CONNECTION=sqlite` trong `.env`.)

## Đã kiểm tra gì

Chạy `php verify.php` — 13 assertion đều OK:
- 4 catalog đúng số lượng (59/20/16/32).
- 1 report `OC365-GEN-0001` tồn tại.
- Result layers đúng số (59 gene / 20 cancer / 16 section / 5 priority / 6 milestone).
- Join query lab HbA1c → 5.8 khớp SPEC.
- 6 gene nguy cơ Cao đúng danh sách SPEC (homocysteine, thoát vị, chuyển hóa rượu, migraine, mất ngủ, viêm mũi dị ứng).
- Re-seed lần 2 không nhân đôi (`gene_catalog` vẫn = 59) → chứng minh idempotent.

Thêm:
- `sqlite3 test.db < schema.sql` chạy sạch → 15 bảng đúng tên.
- Toàn bộ FK + CHECK constraint + UNIQUE compile được trên SQLite 3.19.

## Còn lại gì cho sáng mai

1. **Init Laravel project thật** trong `F:/Laragon/www/lara-onecares` rồi copy `database/` sang + chạy `migrate --seed`. Phiên đêm không được rời folder nên chưa làm (xem NOTES.md §1).
2. **Dữ liệu seed hiện là reasonable approximation của PDF** — tên 59 gene, 20 cancer, 32 lab, 16 section tao tự liệt kê theo mô tả trong SPEC vì không parse được PDF binary. Sáng mai mở PDF `OneCare365_Genetic_Health_Map_Hoan_Thien.pdf` đối chiếu, sửa tên/order_no trong các file seeder nếu lệch. Cấu trúc bảng chắc chắn đúng, chỉ dữ liệu text có thể cần tinh chỉnh.
3. **Chưa có PHPUnit test** trong Laravel (SQLite in-memory + RefreshDatabase). `verify.php` thay thế tạm. Khi build phase sau nên viết `tests/Feature/SchemaTest.php` với `use RefreshDatabase`.
4. **`report_lab_results.value_num` cho `HBSAG`** hiện để `null` + `value_text='Âm tính'` — sáng mai quyết: nên có thêm cột `qualitative` enum riêng không, hay giữ pattern value_num/value_text hiện tại là đủ. Tao chọn đủ (xem GRILL.md).
5. **Section 2 (BIO_AGE)** không có score, dữ liệu tuổi sinh học đã lưu trong `reports.biological_age` — có 1 chút trùng khái niệm. Giữ nguyên vì tránh phá cấu trúc chung 16 sections.
6. **Chưa có `users` table + `reports.created_by` FK** — chờ task auth riêng.
