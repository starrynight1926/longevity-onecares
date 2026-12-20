# GRILL — Seed admin user + auth cho trang quản lý OneCare

Grill chạy đêm, user ngủ. Tao hỏi — tao trả lời — ghi `Source:` cho từng câu.

## Round 1 — Nền móng (mọi nhánh sau đều treo lên đây)

### Q1. App Laravel đẻ ở đâu? Thư mục hiện tại hay `F:\Laragon\www\lara-onecares`?
Thư mục hiện tại: `F:\sleepytoken\out\2026-12-20-3\seed-admin-user-auth-cho-trang-qu-n-l-on\`. Repo thật `lara-onecares` nằm ngoài sandbox, bên trong chỉ có 1 file PDF mẫu — chưa phải Laravel app. Rule đêm nay cấm chỉnh ngoài folder hiện tại. Sáng mai user tự copy/clone qua Laragon nếu muốn.
Source: TASK.md:7 ("Tạo Laravel starter app (hoặc dựng trong repo nếu đã có)"); rule "Stay inside the current folder"; `ls F:/Laragon/www/lara-onecares/` chỉ có `OneCare365_Genetic_Health_Map_Hoan_Thien.pdf`.

### Q2. Phiên bản Laravel nào?
Laravel 12 (release 2025-02-24, LTS-grade, PHP 8.2+). Môi trường có PHP 8.4.23 + Composer 2.8.4 — thừa điều kiện. Laravel 12 vẫn dùng cấu trúc "streamlined app" từ v11, Blade mặc định, không phá cú pháp nào task cần.
Source: `php -v` → 8.4.23; `composer -V` → 2.8.4; laravel.com/docs/12.x (phiên bản hiện hành cuối 2026); CLAUDE.md §8 "bám tài liệu & thứ tự" — chọn version standard, không thử nghiệm.

### Q3. DB nào?
SQLite file `database/database.sqlite`. Đúng chỉ dẫn trong one-care-ui.md ("SQLite nếu chưa có MySQL"), zero-config, sáng dậy chạy luôn, đẩy qua MySQL sau cũng chỉ sửa `.env`. Laravel 11+ bật SQLite mặc định.
Source: `F:\sleepytoken\projects\one-care-ui.md:13`; laravel.com/docs/12.x/database — `DB_CONNECTION=sqlite` default.

### Q4. Scaffold auth: Breeze, Jetstream, hay tự viết Blade?
Tự viết controller + Blade + Tailwind. Lý do:
- one-care-ui.md:14 yêu cầu "khong them package ngoai neu khong can" — Breeze thực ra cũng require-dev, nhưng kéo theo Vite + node + Alpine + routes/views auto-generate khó dọn.
- Chỉ cần 1 form login, 1 logout POST, 1 middleware `auth`, 1 field `is_admin`. ~80 dòng.
- Giữ app gọn, dễ gắn CRUD OneCare sau.
Source: `F:\sleepytoken\projects\one-care-ui.md:14`; TASK.md:7 cho phép "tự viết login đơn giản bằng Blade+Tailwind"; CLAUDE.md §3 "không để lại rác".

## Round 2 — Mở rộng từ Round 1

### Q5. Model role: bảng `roles` + pivot hay chỉ cột `is_admin` boolean?
Chỉ cột `is_admin` tinyint trên `users`. Hiện chỉ có 1 role (admin), chưa task nào yêu cầu nhiều role. YAGNI theo CLAUDE.md §3. Middleware `AdminMiddleware` check `auth()->user()?->is_admin`. Sau này cần role matrix thì migrate tiếp.
Source: TASK.md:7 ("middleware gate cho khu quản lý" — số ít); CLAUDE.md §3; laravel.com/docs/12.x/middleware.

### Q6. Seed admin: email/password nào?
- email: `admin@onecare.test`
- password: `OneCare@2026`
- name: `Admin OneCare`
- is_admin: `true`

Ghi rõ trong `README.md` lẫn `NOTES.md`. Password đủ 12 ký tự + ký tự đặc biệt, không phải `password` trần (tránh tip linter chửi), nhưng vẫn predictable cho dev. KHÔNG dùng `.env` cho pass (task yêu cầu ghi thẳng ra README).
Source: TASK.md:7 ("seed 1 tài khoản admin (email/password ghi rõ trong README)"); rule "Never read, print or copy secrets" — pass này tao tự sinh cho demo, không phải secret user cấp, nên OK.

### Q7. Routes nào tồn tại sáng mai?
- `GET /` → redirect `/dashboard`
- `GET /login` (guest) → form
- `POST /login` → authenticate
- `POST /logout` (auth)
- `GET /dashboard` (auth) → view rỗng "Chào {name}", có link Logout
- `GET /admin` (auth + admin) → view rỗng "Khu quản lý OneCare — CRUD sẽ gắn ở đây"

`/admin` là cái gate các task CRUD sau gắn vào. `/dashboard` cho user thường (nếu sau có).
Source: TASK.md:7 ("route /login, /dashboard rỗng sẵn sàng"); one-care-ui.md:14 (trang quản lý cần gate quyền — rule UX phân tầng, CLAUDE.md §6).

### Q8. Tailwind: Vite build hay CDN?
CDN `cdn.tailwindcss.com` trong layout Blade. Lý do:
- Không kéo node_modules (~300MB) cho một starter.
- one-care-ui.md:14 chửi package ngoài.
- CDN script chạy tốt cho dev/demo. Deploy prod thì sau switch sang Vite cũng chỉ build asset.
Source: `F:\sleepytoken\projects\one-care-ui.md:14`; tailwindcss.com/docs/installation/play-cdn.

## Round 3 — Chi tiết chạy & verify

### Q9. Test: có hay không, ở mức nào?
Có, Feature test Pest/PHPUnit với sqlite `:memory:`:
- `test_login_page_renders`
- `test_admin_can_login`
- `test_wrong_password_rejected`
- `test_guest_redirected_from_dashboard`
- `test_non_admin_blocked_from_admin_route`
- `test_admin_can_access_admin_route`

Config `phpunit.xml` đổi `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`. Không đụng file DB thật.
Source: CLAUDE.md §4 ("Dùng sqlite in-memory / fixture khi test"), §5 ("Test sau mỗi thay đổi có ý nghĩa"); one-care-ui.md:25.

### Q10. Comment đầu file tạo mới?
one-care-ui.md:25 bắt mỗi file mới có comment ngắn lý do. Sẽ áp cho mọi migration/controller/middleware/view tao tạo. Laravel generated file (ví dụ `app/Models/User.php`) chỉnh thì thêm 1 dòng comment lý do sửa.
Source: `F:\sleepytoken\projects\one-care-ui.md:25`.

### Q11. Lệnh chạy sáng mai?
```
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```
Mở `http://127.0.0.1:8000/login`, login `admin@onecare.test` / `OneCare@2026`.

Test: `php artisan test`.
Source: laravel.com/docs/12.x/installation; chuẩn workflow Laravel.

### Q12. Git: init, commit, nhưng không push?
Thư mục hiện tại đã là git repo (`git status` → branch master). Sẽ `git add` + `git commit` lên branch hiện tại. KHÔNG push, KHÔNG tạo remote, KHÔNG động task "thêm github remote" trong one-care-ui.md:17 (task khác, không phải scope đêm nay).
Source: `gitStatus` ở đầu session (branch master); rule đêm nay "Never git push"; one-care-ui.md:23.

### Q13. aismemory URL trong one-care-ui.md:18 có động vào không?
Không. URL đó chứa api_key — là secret, rule cấm đọc/copy secrets. Task TASK.md đêm nay cũng không yêu cầu nó. Ghi vào NOTES.md "đã bỏ qua, không scope đêm nay".
Source: Rule "Never read, print or copy secrets"; TASK.md không nhắc aismemory.

### Q14. Không có @vite/node, làm sao có logo/icon đẹp?
Không cần. Dashboard rỗng, chỉ text + 1 nút logout. Icon xài heroicons inline SVG nếu cần — không gói npm.
Source: TASK.md:7 ("route /login, /dashboard rỗng sẵn sàng" — chữ "rỗng").

### Q15. Có cần CSRF / rate-limit login không?
CSRF — mặc định Laravel bật trên web routes, giữ nguyên. Rate-limit — Laravel 12 có `throttle` middleware sẵn, gắn `throttle:5,1` lên `POST /login`. Tiền cheap, phòng brute force dù app nội bộ.
Source: laravel.com/docs/12.x/routing#rate-limiting; laravel.com/docs/12.x/csrf.

### Q16. Register/forgot password có không?
Không. Task nói "seed 1 tài khoản admin" — hệ nội bộ, admin tạo user khác qua CRUD sau. Không register public, không forgot (sáng user đổi pass qua tinker nếu muốn).
Source: TASK.md:7; CLAUDE.md §3 "không thêm tính năng ngoài scope".

### Q17. Remember-me?
Có checkbox `remember`, dùng `Auth::attempt($creds, $remember)` của Laravel. Mất ~2 dòng, tiện.
Source: laravel.com/docs/12.x/authentication#remembering-users.

### Q18. Session driver?
`database` driver (sessions lưu bảng `sessions` trong sqlite). Chạy ổn single-node. File driver cũng được nhưng database driver ít rác file hơn.
Source: Laravel 11+ default là `database`; laravel.com/docs/12.x/session.

## Round 4 — Rủi ro & rào chắn còn lại

### Q19. `laravel/laravel` skeleton install qua composer có cần internet không?
Có. `composer create-project laravel/laravel .` kéo ~60 packages. Giả định sáng chạy có mạng. Nếu offline → fallback: tao đóng gói thủ công minimal structure (composer.json + app/, routes/, resources/views/). Nhưng mạng đang có (verify được PHP/composer version).
Source: getcomposer.org; packagist.org; guess cho fallback: Source: guess — would settle it: thử `composer create-project laravel/laravel` lúc chạy.

### Q20. Windows path & Laragon: artisan serve bind port nào?
`php artisan serve` default `127.0.0.1:8000`. Laragon Apache có thể đang chiếm 80, nhưng 8000 free. User tự đổi `--port=` nếu đụng.
Source: laravel.com/docs/12.x/artisan#serving-your-application.

### Q21. Encoding file: BOM / LF?
Dùng LF, no BOM, UTF-8. Laravel skeleton chuẩn vậy. PowerShell `Set-Content -Encoding utf8` phải cẩn thận (có BOM). Tao dùng Write tool, nó không thêm BOM.
Source: Laravel source trên github.com/laravel/laravel.

### Q22. Branch git nào commit vào?
Branch `master` hiện tại (đã là repo rồi, không phải branch `night/2026-12-20` trong one-care-ui.md:5 vì đó là branch của REPO khác `F:\Laragon\www\lara-onecares`). Scope đêm nay chỉ là folder sandbox.
Source: git status đầu session; one-care-ui.md:5.

## Những guess (sáng user đọc trước)

1. **Q19 fallback nếu offline composer create-project.** Settle bằng: thử lệnh lúc chạy; nếu fail, tao fallback minimal skeleton tay.

Hết. Chuyển sang SPEC.md.
