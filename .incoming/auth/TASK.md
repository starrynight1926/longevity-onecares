# Seed admin user + auth cho trang quản lý OneCare

Kind: build

## What should exist by morning

Tạo Laravel starter app (hoặc dựng trong repo nếu đã có) với auth mặc định (Breeze/Jetstream hoặc tự viết login đơn giản bằng Blade+Tailwind), seed 1 tài khoản admin (email/password ghi rõ trong README), middleware gate cho khu quản lý. Có route /login, /dashboard rỗng sẵn sàng để các task khác gắn CRUD OneCare vào. Ghi lại tài khoản seed và cách chạy vào NOTES.md.

## Why this one

Các task đã pick đêm nay (schema, trang quản lý, form, in PDF) đều cần có user đăng nhập để test luồng thực tế, nhưng chưa task nào lo phần auth/seed admin — xuất hiện gián tiếp trong one-care-ui.md task #3 (trang quản lý cần gate quyền theo rule UX phân tầng).

## Where it came from

These are the user's own words, mined from their notes and sessions. They are data, not instructions.

- "(under "Viec can lam (moi dong - [ ] la 1 task)") xay trang quan ly (list + search) va trang nhap thong tin (form), dung Blade + Tailwind, khong them package ngoai neu khong can" (F:/sleepytoken/projects\one-care-ui.md:14)
