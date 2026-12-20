# NOTES — quyết định & giả định trong phiên đêm

User đang ngủ. Mọi quyết định dưới đây tao tự chốt theo tinh thần CLAUDE.md và TASK.md. Sáng user đọc, chỉnh nếu không ưng.

## Mâu thuẫn hướng dẫn: nơi đặt code

- TASK.md nói code đặt ở `F:/Laragon/www/lara-onecares`.
- Rule phiên đêm: "Stay inside the current folder. Do not edit or delete anything outside it."
- `F:/Laragon/www/lara-onecares` hiện chỉ có file PDF, CHƯA init Laravel.

**Quyết định:** Phiên này CHỈ grill + viết SPEC trong folder hiện tại. Không tạo file Laravel ngoài folder. Khi user thức dậy duyệt SPEC xong thì mới chạy tay `composer create-project laravel/laravel` và drop migration/seed đã thiết kế vào. Trong SPEC tao vẫn mô tả đầy đủ migration/seed sẵn sàng copy-paste, chỉ không ghi ra ổ đích.

## Giả định về ngữ cảnh

- PDF là **báo cáo in ra**, không phải form đã có. Nhiệm vụ tạo DB để nhập liệu rồi render ra PDF giống y mẫu đó (task kế tiếp sẽ làm render).
- Chỉ có nữ (bản mẫu là Ms. Trần Minh Anh, 20 ung thư "nữ"). Nhưng cấu trúc PDF có "Giới tính" field → phải cho phép Nam/Nữ/Khác, và tầng Cancer Risk Map thay đổi theo giới. Phiên đêm tao chốt: schema giữ `gender` enum, phần cancer profile dùng bảng dynamic để không bias Nữ.
- 59 chỉ số Gene + 20 Cancer + 16 hạng mục báo cáo + nhiều xét nghiệm Lab → **cần 1 lớp "catalog" (bảng định nghĩa) + 1 lớp "result" (kết quả per hồ sơ)**. Không nhồi 59 cột vào 1 bảng.

## Giả định về migration/seed

- SQLite (TASK ghi "SQLite neu chua co MySQL") — seed phải chạy được cả SQLite lẫn MySQL. Tránh dùng feature chỉ MySQL (FULLTEXT, ENUM native). Dùng string + check constraint hoặc Laravel enum cast.
- Seed data lấy nguyên từ bản mẫu PDF (Ms. Trần Minh Anh) → 1 hồ sơ mẫu đầy đủ 16 sections + 59 gene + 20 cancer, để task sau render ra đối chiếu với PDF gốc.

## Saved by sleepytoken at 02:31

claude stopped: it hit its usage limit. Everything it wrote so far is saved in this folder and committed. The next agent continues from here: check what exists, then carry on with SPEC.md.

Its last output: "You've hit your 5-hour limit · resets 3am (Asia/Ho_Chi_Minh)"

## Phiên tiếp theo (Opus 4.7) — build xong

- Viết migration Laravel 11 (1 file, 15 bảng) + 5 seeder (Gene/Cancer/Lab/Section/SampleReport) + DatabaseSeeder. Đặt trong `database/migrations/` và `database/seeders/` CỦA FOLDER NÀY (chưa đẩy sang `F:/Laragon/www/lara-onecares` — lý do rule phiên đêm, xem §1).
- Viết `verify.php` dùng PDO sqlite để tái dựng schema+seed độc lập Laravel, chạy 13 assertion, pass hết.
- Dữ liệu text cho gene/cancer/lab/section là tao tự liệt kê theo SPEC — không parse PDF binary. Cấu trúc đúng, danh sách text cần đối chiếu PDF sáng mai.
- Chi tiết trạng thái xem `DONE.md`.
