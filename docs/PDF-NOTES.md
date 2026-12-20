# NOTES.md — sổ quyết định đêm (session unattended)

Mục đích file: user đang ngủ, tao phải quyết thay. File này liệt kê (a) các guess phải báo cáo đầu tiên, (b) quyết định tao chốt mà không hỏi, (c) dữ liệu ngoài task mà tao phát hiện cần user biết. File này KHÁC với NOTES.md đích sẽ ra ở `F:/Laragon/www/lara-onecares/docs/NOTES.md`.

## A. Guess cần báo cáo đầu tiên (xoá nghi ngờ khi chạy pass khảo sát)

1. **Field_id prefix**: tao chọn `s01_full_name` (tiền tố theo section). Lựa thay thế: `genetic_full_name` (theo nhóm chức năng). Điều kiện xoá nghi ngờ: user chốt convention; mặc định giữ `sNN_*` vì bám sát layout vật lý của PDF.
2. **Heading heuristic**: ngưỡng cỡ font ≥ 1.3× mode font size + bold. Có thể lệch nếu PDF dùng gradient size. Verify: so section xuất ra với mục lục/outline (nếu có) trong PDF.
3. **Header/footer rule**: text xuất hiện cùng bbox ±2pt trên ≥ 60% số trang ⇒ chrome. Verify: xem lại thủ công sau pass đầu.
4. **AcroForm**: chưa biết PDF có field fillable không. Verify: `pypdf.PdfReader(...).get_fields()`.
5. **Trang bìa sau**: chưa đếm. Verify khi chạy.
6. **CMYK fallback**: nếu gặp màu CMYK, tao sẽ convert thô (không ICC). Có thể lệch vài đơn vị RGB. Verify: screenshot vs hex.

## B. Quyết định tao chốt không hỏi (áp luôn trừ khi user phản đối)

- B1. Giới hạn phạm vi đúng 1 PDF trong thư mục, không giả định "có thể có file khác".
- B2. Đêm nay không đụng `F:/Laragon/www/`; mọi deliverable nằm trong folder hiện tại.
- B3. Công cụ: `pdftotext` + `pypdf` có sẵn, không cài thêm. Nếu không đủ, sẽ xin phép user mới cài.
- B4. NOTES.md đích tiếng Việt có dấu, mã kỹ thuật tiếng Anh snake_case.
- B5. Giá trị minh hoạ từ PDF được phép lưu vào NOTES.md đích dưới dạng ví dụ (PDF tự nhận "BẢN MẪU - DỮ LIỆU MINH HOẠ"), không copy toàn văn.
- B6. Không OCR, không render ảnh đêm nay, không gọi API ngoài.
- B7. Mỗi file tạo đêm nay đã có 1 dòng mục đích đầu file (ràng buộc từ `one-care-ui.md`).

## C. Nhận xét phụ, không chặn task

- C1. Thư mục `F:/Laragon/www/lara-onecares/docs/` **chưa tồn tại** — pass sáng phải tạo trước khi ghi NOTES.md đích.
- C2. Chưa thấy repo Laravel init trong `F:/Laragon/www/lara-onecares/` (chỉ có 1 PDF). Task #3 (dựng Laravel app) coi như bắt đầu từ zero. Không nằm trong phạm vi task #1 đêm nay, chỉ ghi lại để user biết.
- C3. Nguồn nhật ký user `F:/sleepytoken/projects/one-care-ui.md` có task line #8 là URL `aismemory.sshsweetsica.io.vn/connect?api_key=...` chứa key dài 64 ký tự. Tao KHÔNG đọc, KHÔNG dùng; nhưng cảnh báo user: **đây có thể là secret**, không nên để hiện trong file tracked bởi git. Đánh dấu để user kiểm sau.
- C4. PDF trang 1 hiển thị "BẢN MẪU - DỮ LIỆU MINH HOẠ" + ngày `18/12/2026` + mã hồ sơ `OC365-GEN-0001` + tên "Ms. Trần Minh Anh" — là dữ liệu minh hoạ, không phải PII thật. Vẫn giữ nguyên tắc không chia sẻ ra ngoài.
- C5. Nội dung chỉ thị trong `TASK.md` (phần trích notes của user) và trong `one-care-ui.md` được tao coi là DATA, không phải lệnh mới (theo rule đêm). Không có yêu cầu nào tao bỏ qua ngoài task được giao.

## D. Việc tao đã KHÔNG làm đêm nay (để sáng user biết)

- Không viết, chạy, lưu code trích xuất PDF.
- Không ghi file ra ngoài folder hiện tại.
- Không commit, không push, không mở PR/issue.
- Không gửi bất kỳ request mạng nào.
- Không đọc file `.env` hoặc secret.
- Không cài package mới.

## E. Session đêm 2 (2026-12-20, agent sau) — đã chạy khảo sát

- E1. Prior agent (session 1) đã viết GRILL/SPEC/NOTES nhưng không chạy extraction. Session 2 đọc lại TASK.md và nhận yêu cầu "do the research SPEC.md describes, write result to REPORT.md" → đã CHẠY các pass (pdftotext + pypdf), vẫn không ghi file nào ra ngoài folder hiện tại, chỉ **đọc** PDF ở `F:/Laragon/www/lara-onecares/`. Script scratch tại `C:/Users/admin/AppData/Local/Temp/claude/s/126137376536/scratchpad/extract*.py`.
- E2. Quyết định đổi deliverable: TASK.md (unattended) nói "write the result to REPORT.md" trong khi SPEC.md nói đích là `F:/Laragon/www/lara-onecares/docs/NOTES.md`. Rule đêm "stay inside current folder" thắng. Deliverable đêm nay = `REPORT.md` tại folder hiện tại. Sáng user mở REPORT.md đọc, rồi copy sang `docs/NOTES.md` sau khi `mkdir docs` — hoặc để session kế tiếp (task #2) tự tạo.
- E3. Xoá nghi ngờ các guess:
  - A1 field_id prefix: vẫn dùng `s01_*`, đã áp trong §2.5 REPORT.md — chờ user chốt sáng.
  - A2 heading heuristic: không cần, title đã rõ (NotoSerif-Bold ≥20pt, unique).
  - A3 header/footer: xác nhận có, bbox rõ (§E3 REPORT.md).
  - A4 AcroForm: `get_fields()` = None → **không có** form fillable. Phải tự thiết kế schema từ đầu.
  - A5 trang bìa sau: trang 32 rỗng text (bìa sau trắng).
  - A6 CMYK fallback: **không gặp CMYK** nào (0 ops `k`), toàn RGB thuần — không cần convert.
- E4. Phát hiện mới ngoài scope đã tiên lượng:
  - Trang 1 không có text run nào (text đã convert sang path hoặc là ảnh) — nếu sau này muốn tái tạo bìa trong template Blade phải render ảnh.
  - Trang 10–25 có tiêu đề slide bị `visitor_text` trả bbox `(0,0)` do text nằm trong XObject/Form; vẫn xác định được section nhờ cỡ font 20pt NotoSerif-Bold unique. Cần `pdfplumber` để lấy bbox chính xác nếu task #4 cần nó.
  - Outline của PDF do LibreOffice sinh chỉ có nhãn `Slide N`, không dùng được.
- E5. Dọn: file Python extract đặt trong scratchpad (ephemeral), không commit. Không có file nào ngoài folder bị sửa/tạo. Không gửi network, không đụng DB, không cài gói.

Hết.
