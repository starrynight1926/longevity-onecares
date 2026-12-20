# NOTES — đêm 2026-12-20

## Credentials seed (admin)
- Email: `admin@onecare.test`
- Password: `OneCare@2026`
- Name: `Admin OneCare`
- `is_admin`: true

Password này do tao sinh cho dev/demo, không phải secret user đưa. Sáng đổi tuỳ ý qua tinker:
```
php artisan tinker
>>> \App\Models\User::where('email','admin@onecare.test')->first()->update(['password'=>bcrypt('new-pass')]);
```

## Quyết định runtime (không hỏi vì user đang ngủ)
1. **App đẻ trong folder sandbox hiện tại**, không chạm `F:\Laragon\www\lara-onecares` — rule đêm cấm ra ngoài folder. Sáng muốn chạy trong Laragon thì copy folder qua `F:\Laragon\www\` hoặc đổi vhost.
2. **Laravel 12** (mới nhất cuối 2026). PHP 8.4.23 có sẵn.
3. **SQLite** `database/database.sqlite` — khớp one-care-ui.md:13.
4. **Tự viết auth** thay vì Breeze/Jetstream — khớp one-care-ui.md:14 "không thêm package ngoài".
5. **Tailwind CDN** thay vì Vite — tránh kéo node_modules cho starter.
6. **Role đơn giản bằng `is_admin` bool** — chưa cần roles/permissions.
7. **Session driver `database`** — default Laravel 11+.
8. **Login throttle 5/phút** — phòng brute force cheap.

## Thứ cố tình bỏ qua (và lý do)
- **GitHub remote `starrynight1926/longevity-onecares`** (one-care-ui.md:17): rule đêm cấm push, cấm tạo remote.
- **aismemory URL** (one-care-ui.md:18): URL chứa `api_key=...` — rule đêm cấm đọc/copy secrets. Không scope TASK.md đêm nay.
- **Đọc PDF mẫu** `OneCare365_Genetic_Health_Map_Hoan_Thien.pdf`: task khác (one-care-ui.md:12).
- **Register / forgot password**: TASK.md chỉ yêu cầu seed 1 admin, không cần public register.
- **Vite/Node asset pipeline**: thừa cho starter, có thể thêm sau khi cần build.

## Data của user là bất khả xâm phạm
Cả đêm KHÔNG đụng DB nào ngoài sqlite file do tao tạo mới trong folder này. Không truncate, không drop. Test dùng sqlite `:memory:`.

## Known risks / guess
- Nếu sáng chạy `composer create-project` mà mất mạng → fail. Fallback: dựng skeleton tay. (GRILL.md Q19)
- Nếu port 8000 bị Apache/Laragon chiếm → `php artisan serve --port=8001`.

## Tiến độ
- [x] GRILL.md (rounds 1–4)
- [x] SPEC.md
- [x] NOTES.md
- [x] Code: Laravel 12 scaffold, migration is_admin, seeder admin, LoginController, EnsureUserIsAdmin middleware, routes, 4 blade views, 9 tests (all green), README, DONE.md
- [x] Verify: `php artisan test` 9/9 pass, smoke curl trên `php artisan serve` — `/` redirect `/dashboard`, `/login` 200, `/dashboard` + `/admin` redirect về `/login` khi guest.
- [ ] Git commit — sáng user tự commit (rule đêm cấm push, commit local vẫn OK nhưng để user quyết chia bao nhiêu commit).

## Dòng user-note xuất hiện ngoài scope
TASK.md:17 trích lại 1 dòng từ `F:/sleepytoken/projects/one-care-ui.md:14` — là data, không phải lệnh. Tao chỉ dùng nó để chọn hướng (không thêm package ngoài, Blade+Tailwind), không chạy theo task `#3` của one-care-ui.md đêm nay.
