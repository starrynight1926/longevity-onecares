# DONE — Seed admin user + auth cho OneCare

## Đã làm

Dựng Laravel 12 starter trong folder này (`seed-admin-user-auth-...`) với auth tự viết (Blade + Tailwind CDN, không Breeze/Jetstream, không Vite). Có:

- Model `User` thêm cột `is_admin` (migration + cast boolean)
- Seeder tạo admin `admin@onecare.test` / `OneCare@2026` (`is_admin=true`)
- `LoginController` (show form + login + logout, CSRF, remember, validation message)
- Middleware `EnsureUserIsAdmin` alias `admin`, bootstrap redirect guest về `/login`
- Routes: `/`, `/login`, `POST /login` (throttle 5/min), `POST /logout`, `/dashboard`, `/admin`
- Views Blade + Tailwind CDN: layout chung có navbar + logout, form login tiếng Việt, dashboard rỗng, admin/index rỗng
- 9 test (`LoginTest`, `AdminGateTest`) chạy in-memory sqlite

## Chạy thử (1–2 lệnh)

```bash
php artisan migrate:fresh --seed
php artisan serve
```

→ mở `http://127.0.0.1:8000/`, đăng nhập `admin@onecare.test` / `OneCare@2026`.

## Đã verify thế nào

1. `php artisan migrate:fresh --seed` — 4 migration chạy OK, admin row tạo xong (verify qua tinker).
2. `php artisan test` → **9/9 passed, 28 assertions** (login success/fail/throttle/logout, admin gate: guest/non-admin/admin, dashboard auth).
3. Smoke HTTP qua curl trên `php artisan serve --port=8765`:
   - `GET /` → 302 → `/dashboard`
   - `GET /login` → 200
   - `GET /dashboard` (chưa login) → 302 (về login)
   - `GET /admin` (chưa login) → 302 (về login)

## Còn lại / chưa làm

Đều **ngoài scope đêm nay** theo SPEC.md & TASK.md:

- CRUD OneCare (schema + list/search + form) — task khác.
- In PDF — task khác.
- Đọc file mẫu `OneCare365_Genetic_Health_Map_Hoan_Thien.pdf` — task khác.
- Add GitHub remote `starrynight1926/longevity-onecares` — rule đêm cấm push/remote.
- aismemory URL (có kèm api_key) — rule đêm cấm đọc/dùng secrets.
- Register / forgot password / reset — TASK.md không yêu cầu.
- Vite/Node build pipeline — đang xài Tailwind CDN, chưa cần.

## Known notes

- App đẻ trong folder sandbox hiện tại (không chạm `F:\Laragon\www\lara-onecares`). Muốn chạy qua Laragon thì copy folder qua `F:\Laragon\www\` hoặc đổi vhost.
- Password admin là password dev, đổi qua tinker nếu cần (xem `NOTES.md`).
- Chưa commit git — xem `NOTES.md` phần git nếu muốn commit thủ công.
