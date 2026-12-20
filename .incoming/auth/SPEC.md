# SPEC — Seed admin user + auth cho trang quản lý OneCare

## Goal
Dựng 1 Laravel 12 starter app có auth tự viết (Blade + Tailwind CDN), seed 1 admin, middleware gate cho khu `/admin`. Sẵn sàng để các task CRUD OneCare gắn vào trong các đêm sau.

## Decisions (tóm từ GRILL.md — lý do xem GRILL.md)

| # | Quyết định | Lý do |
|---|---|---|
| 1 | App đẻ trong folder hiện tại, không đụng `F:\Laragon\www\lara-onecares` | Rule "Stay inside current folder" |
| 2 | Laravel 12 + PHP 8.4 | Version hiện hành, PHP sẵn |
| 3 | SQLite file `database/database.sqlite` | one-care-ui.md:13 |
| 4 | Tự viết auth Blade + Tailwind, không Breeze/Jetstream | one-care-ui.md:14 "không thêm package ngoài" |
| 5 | Role = cột `is_admin` boolean, không bảng roles | YAGNI, 1 role |
| 6 | Seed admin: `admin@onecare.test` / `OneCare@2026` | Ghi README + NOTES |
| 7 | Routes: `/login`, `/logout`, `/dashboard`, `/admin` | TASK.md:7 |
| 8 | Tailwind qua CDN, không Vite/Node | Giữ gọn |
| 9 | Session driver `database` | Default Laravel 11+ |
| 10 | Test Pest/PHPUnit với sqlite `:memory:` | CLAUDE.md §4,§5 |
| 11 | CSRF bật mặc định, login có `throttle:5,1` | Phòng brute force cheap |
| 12 | Không register, không forgot password | Ngoài scope |
| 13 | Comment lý do ở đầu mỗi file mới tạo | one-care-ui.md:25 |
| 14 | Git: commit vào branch `master` hiện tại, không push | gitStatus, rule đêm |

## Deliverables — sáng mai cái gì tồn tại

Trong folder hiện tại (`F:\sleepytoken\out\2026-12-20-3\seed-admin-user-auth-cho-trang-qu-n-l-on\`):

1. **Dự án Laravel 12 đầy đủ** (composer.json, app/, routes/, resources/, config/, …).
2. **File DB**: `database/database.sqlite` (đã migrate + seed admin).
3. **Model `User`**: thêm cột `is_admin` (migration kế tiếp).
4. **Migration** `xxxx_add_is_admin_to_users_table.php`.
5. **Seeder** `AdminUserSeeder.php` (gọi từ `DatabaseSeeder`).
6. **Controller** `Auth/LoginController.php` (show form, authenticate, logout).
7. **Middleware** `EnsureUserIsAdmin.php` (alias `admin`).
8. **Views**:
   - `resources/views/layouts/app.blade.php` (layout chung, Tailwind CDN)
   - `resources/views/auth/login.blade.php`
   - `resources/views/dashboard.blade.php` (rỗng, lời chào + logout)
   - `resources/views/admin/index.blade.php` (rỗng, "Khu quản lý — CRUD gắn vào đây")
9. **Routes** trong `routes/web.php`: login/logout/dashboard/admin với middleware chuẩn.
10. **Tests** (Feature):
    - `LoginTest.php`: render form, login đúng/sai, remember, throttle.
    - `AdminGateTest.php`: guest redirect, non-admin blocked, admin passed.
11. **README.md**: cách chạy, seed credentials, các route.
12. **NOTES.md**: credentials, quyết định runtime, thứ bỏ qua.
13. **Git commits** (branch `master`, không push):
    - `chore: scaffold Laravel 12 app`
    - `feat: add is_admin to users + seed admin`
    - `feat: custom blade+tailwind auth, admin middleware, placeholder dashboard/admin routes`
    - `test: cover login + admin gate`

## Out of scope đêm nay

- CRUD OneCare (schema, form, list, search) — task khác.
- In PDF (dompdf/browsershot) — task khác.
- Đọc PDF `OneCare365_Genetic_Health_Map_Hoan_Thien.pdf` — task khác.
- Thêm GitHub remote `starrynight1926/longevity-onecares` — rule cấm push.
- Đăng ký aismemory (URL kèm api_key trong one-care-ui.md:18) — rule cấm đọc/dùng secrets.
- Register, forgot password, role matrix, multi-tenant.
- Vite/Node/npm build pipeline.
- MySQL connection — SQLite đủ, đổi .env sau.

## How to verify (checklist cho morning user)

1. `cd` vào folder này, `php -v` ≥ 8.2, `composer -V` ≥ 2.
2. `composer install` → pass.
3. `cp .env.example .env && php artisan key:generate` → `APP_KEY` sinh.
4. `touch database/database.sqlite && php artisan migrate --seed` → table `users` có 1 row admin.
5. `php artisan test` → tất cả green (6 test).
6. `php artisan serve` → mở `http://127.0.0.1:8000/`.
7. Redirect về `/login`. Nhập `admin@onecare.test` / `OneCare@2026` → vào `/dashboard`.
8. Vào thẳng `/admin` → vì `is_admin=true`, thấy view "Khu quản lý".
9. Logout → về `/login`. Truy cập `/admin` khi chưa login → redirect `/login`.
10. Thử login sai password 6 lần → thấy throttle message.

Pass hết = done. Fail chỗ nào → đọc NOTES.md phần "Known issues" (nếu có).
