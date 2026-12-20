# OneCare — Laravel starter (auth + admin gate)

Laravel 12 starter cho project OneCare. Có sẵn:
- Auth tự viết bằng Blade + Tailwind CDN (không Breeze/Jetstream)
- 1 tài khoản admin seed sẵn
- Middleware `admin` gate khu `/admin`
- Route placeholder `/dashboard` + `/admin` để các task CRUD gắn vào

## Credentials seed

| Field | Value |
|---|---|
| Email | `admin@onecare.test` |
| Password | `OneCare@2026` |
| `is_admin` | `true` |

Chỉ dùng cho dev/demo. Đổi ngay bằng tinker nếu cần.

## Cách chạy

```bash
composer install            # nếu vendor/ trống
php artisan migrate:fresh --seed   # tạo sqlite + seed admin
php artisan serve           # http://127.0.0.1:8000
```

Mở `http://127.0.0.1:8000/` → redirect `/login` → đăng nhập bằng credentials ở trên → vào `/dashboard`. Link "Khu quản lý" hiện vì `is_admin=true`.

## Routes

| Method | URI | Middleware | Mục đích |
|---|---|---|---|
| GET | `/` | — | redirect `/dashboard` |
| GET | `/login` | guest | form đăng nhập |
| POST | `/login` | guest + `throttle:5,1` | xử lý đăng nhập |
| POST | `/logout` | auth | đăng xuất |
| GET | `/dashboard` | auth | trang chào (rỗng) |
| GET | `/admin` | auth + admin | khu quản lý (rỗng, cho task sau) |

## Test

```bash
php artisan test
```

9 test, in-memory sqlite, không chạm DB file thật.

## Files chính đã thêm

- `app/Http/Controllers/Auth/LoginController.php`
- `app/Http/Middleware/EnsureUserIsAdmin.php`
- `app/Models/User.php` (thêm cột `is_admin`)
- `database/migrations/2026_12_19_204316_add_is_admin_to_users_table.php`
- `database/seeders/DatabaseSeeder.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/auth/login.blade.php`
- `resources/views/dashboard.blade.php`
- `resources/views/admin/index.blade.php`
- `routes/web.php`
- `bootstrap/app.php` (alias middleware `admin` + redirect guest)
- `tests/Feature/LoginTest.php`, `tests/Feature/AdminGateTest.php`
