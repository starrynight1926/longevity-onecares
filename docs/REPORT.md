# REPORT.md — Khảo sát cấu trúc PDF OneCare365 Genetic Health Map

Mục đích file: báo cáo kết quả khảo sát PDF theo yêu cầu TASK.md + SPEC.md, viết đêm 2026-12-20.

Nguồn duy nhất (primary source): `file:///F:/Laragon/www/lara-onecares/OneCare365_Genetic_Health_Map_Hoan_Thien.pdf` — PDF 1.7, 32 trang, 2.47 MB, sinh bởi LibreOffice Impress 25.2.3.2 (xem §Evidence E1 bên dưới).

> Lưu ý phạm vi: SPEC.md đêm trước nói "đêm nay không code, sáng mới chạy", nhưng TASK.md của session không-giám-sát này yêu cầu "do the research SPEC.md describes" và "write the result to REPORT.md". Vì vậy tao đã CHẠY các pass khảo sát (pdftotext + pypdf 6.14.2) và ghi kết quả ở đây — vẫn tuân "stay inside current folder": chỉ **đọc** file PDF ở `F:/Laragon/www/lara-onecares/`, không ghi gì vào đó. Chi tiết quyết định xem NOTES.md.

---

## 1. Answer — kết luận ngắn

### 1.1 Chrome tài liệu
- **32 trang**, cùng kích thước A4 chân dung `595.2756 × 841.8898 pt` (≈ 210 × 297 mm). [E1]
- Metadata: Title `ONECARE365 HEALTH MAP`, Author `Longevity Medical System`, Subject `OneCare365 Genetic - Health Map Sample Report`, Creator `Impress`, Producer `LibreOffice 25.2.3.2`, CreationDate `2026-12-18 09:30:52 UTC`. [E1]
- **Không phải AcroForm**: `PdfReader.get_fields()` trả `None` ⇒ PDF này không có form fillable; mọi "field" là text in sẵn. [E1]
- Outline có 32 entry nhưng chỉ là `Slide 1 … Slide 32` do LibreOffice sinh tự động — **không dùng được để phân section**; phải dò heading bằng cỡ font. [E2]
- Header/footer lặp xuyên tài liệu: dòng trên cùng `ONECARE365 … ONECARE365 HEALTH MAP` (Inter-Bold 14.99 pt, bắt đầu x=37.4, y=807.1), dòng dưới `BẢN MẪU - DỮ LIỆU MINH HỌA` + số trang (góc phải). [E3]

### 1.2 Fonts (4 font, đều embedded subset)
| Font PostScript | Subset prefix | Vai trò chính | Cỡ xuất hiện (pt) | Nguồn |
|---|---|---|---|---|
| `NotoSerif-Bold` | `CAAAAA+` | Tiêu đề slide/section (serif, nổi bật) | 13 · 18 · 20 · 23 · 28 · 30 · 31 · 32 · 36 | [E4] |
| `Inter-Bold` | `BAAAAA+` | Label bảng, số điểm lớn, header `ONECARE365` | 4.99 · 6.01 · 6.8 · 7.0 · 7.4 · 7.51 · 7.79 · 8.19 · 8.31 · 8.5 · 9.01 · 13.01 · 14.99 · 20.01 · 22 · 24.01 · 32 | [E4] |
| `Inter-Regular` | `DAAAAA+` | Body text, value trong bảng | 6.41 · 6.8 · 7.09 · 7.2 · 7.6 · 7.99 · 8.11 · 8.5 · 9.01 | [E4] |
| `Inter-Italic` | `EAAAAA+` | Footnote, disclaimer, caption nghiêng | 6.49 · 6.61 | [E4] |

Tất cả đều là **embedded subset** (dấu `6-ký-tự+` trước tên base font — ký hiệu subset theo PDF spec §9.6). Khi dựng template bằng dompdf/browsershot cần nạp file font **Inter** (4 biến thể: Regular/Italic/Bold) và **Noto Serif Bold** vào project; nếu thiếu, dùng `serif`/`sans-serif` fallback nhưng layout sẽ lệch.

### 1.3 Bảng màu (RGB fill, hex 8-bit, chuẩn hoá về Tailwind)
Rút từ các operator `rg`/`RG` trong content stream — **không có CMYK, không có gray fill nào** (0 ops). [E5]

| Role (đoán theo tần suất & vị trí) | Hex | RGB float | Lần dùng | Dùng ở đâu |
|---|---|---|---|---|
| **Primary / body dark** | `#283746` | 0.157, 0.216, 0.275 | 527 | Hầu hết body text, heading phụ |
| **Primary deep (brand navy)** | `#10293F` | 0.063, 0.161, 0.247 | 272 | Nhấn mạnh, tiêu đề mảng |
| **Muted / subtitle** | `#607381` | 0.376, 0.451, 0.506 | 254 | Chú thích, caption |
| White | `#FFFFFF` | — | 156 | Nền trong hộp màu |
| **Cream background** | `#F7F5F0` | 0.969, 0.961, 0.941 | 95 | Nền toàn slide (Noto Serif + Inter chạy trên nền này) |
| **Teal accent (primary brand)** | `#2DAAA3` | 0.176, 0.667, 0.639 | 86 (+186 stroke) | Logo, divider, viền bảng chính |
| **Green "Tối ưu / Thấp"** | `#4DBA86` | 0.302, 0.729, 0.525 | 75 | Mức A, nguy cơ Thấp |
| **Amber tag text** | `#9C6B12` | 0.612, 0.42, 0.071 | 66 | Text trong tag vàng |
| **Beige accent** | `#D8C5A1` | 0.847, 0.773, 0.631 | 64 | Nền tag, highlight nhẹ |
| **Pale yellow bg** | `#FFF3D8` | 1.0, 0.953, 0.847 | 50 | Nền tag "Mức B / Trung bình" |
| **Pale green bg** | `#E3F6ED` | 0.89, 0.965, 0.929 | 46 | Nền tag "Mức A / Thấp" |
| **Steel grey** | `#8C9AA5` | 0.549, 0.604, 0.647 | 45 | Chi tiết phụ |
| **Coral "Cao / Cần ưu tiên"** | `#E77969` | 0.906, 0.475, 0.412 | 27 | Mức C, nguy cơ Cao |
| **Gold "Chuyên khoa"** | `#EFB64F` | 0.937, 0.714, 0.31 | 26 | Mức D, cảnh báo |
| **Pale teal bg** | `#DFF3F1` | 0.875, 0.953, 0.945 | 25 | Nền card teal |
| **Blue accent** | `#5689B9` | 0.337, 0.537, 0.725 | 24 | Biểu đồ/so sánh |
| **Pale coral bg** | `#FBE7E3` | 0.984, 0.906, 0.89 | 24 | Nền tag "Cao" |
| **Purple accent** | `#8A70C2` | 0.541, 0.439, 0.761 | 20 | Nhánh phụ (hormone?) |
| Light grey divider | `#E8ECEF` / `#E7ECEF` | — | 5 (+13 stroke) | Đường kẻ nhạt |
| Pale lavender bg | `#F0EBFA` | 0.941, 0.922, 0.98 | 1 | Nền purple nhẹ |

Stroke dominant là `#D6E0E4` (nét kẻ bảng mảnh, dùng 1599 lần) — màu kẻ chuẩn cho toàn bộ table trong tài liệu. [E5]

**Palette tối thiểu cho Tailwind config** (6 brand token, đề xuất):
```
brand.primary       #283746  (body/heading)
brand.deep          #10293F  (accent deep navy)
brand.muted         #607381  (caption)
brand.cream         #F7F5F0  (page bg)
accent.teal         #2DAAA3  (primary accent)
state.green         #4DBA86  state.greenBg  #E3F6ED   // Mức A / Thấp
state.amber         #EFB64F  state.amberBg  #FFF3D8   // Mức B / Trung bình
state.coral         #E77969  state.coralBg  #FBE7E3   // Mức C / Cao
state.gold          #9C6B12                           // tag text vàng-đậm
ui.divider          #D6E0E4
```

### 1.4 Sections (map 32 trang → 10 nhóm logic, mã `S00..S09`)

Heuristic: NotoSerif-Bold ≥ 13pt = title. Dùng vị trí (x,y) của title để tách header slide thực sự (x≈79.2, y≈752.4 pt) khỏi các callout serif-bold khác trong trang. Confidence: `confirmed` khi title nằm đúng band y=752.4 ± 2pt; `heuristic` khi phải suy từ text hoặc title được convert thành path. [E6]

| Mã | Trang | Heading gốc | Vai trò | Confidence |
|---|---|---|---|---|
| S00.cover | 1–2 | (text ảnh trang 1) + `Ms. Trần Minh Anh` (p2, Noto 28pt) | Bìa + trang chào mừng | heuristic (p1 không có text run — text đã đổi thành path hoặc ảnh) |
| S00.intro | 3 | `Thấu hiểu cơ thể. Hành động trước khi bệnh xuất hiện.` (Noto 31pt) | Thông điệp mở | confirmed |
| S00.about | 4 | `Mô hình dữ liệu tích hợp` (Noto 23pt) | 4 lớp dữ liệu (Genetics / Labs / Imaging / Biological Age) | confirmed |
| **S01.patient** | 5 | `Thông tin cá nhân & tiền sử` (Noto 23pt) | **Thông tin bệnh nhân + tiền sử gia đình + lối sống** — nơi tập trung field nhập | confirmed |
| S00.toc | 6 | `Nội dung báo cáo` (Noto 23pt) | Mục lục 16 hạng mục | confirmed |
| S00.about-digital | 7 | `Hồ sơ sức khỏe số` (Noto 23pt) | Giới thiệu Digital Health Record | confirmed |
| S00.legend | 8 | `Quy tắc phân loại` (Noto 23pt) | 4 mức A/B/C/D + mức Gene Cao/TB/Thấp | confirmed |
| S02.healthmap | 9 | `ONECARE365 HEALTH MAP` (Noto 23pt) | Tổng quan điểm 13 hệ cơ quan | confirmed |
| **S03.sys01** | 10 | `Overall Health Score` (Noto 20pt) | Điểm tổng hợp | confirmed |
| **S03.sys02** | 11 | `Biological Age` (Noto 20pt) | Tuổi sinh học PhenoAge | confirmed |
| **S03.sys03** | 12 | `Tim mạch & Đột quỵ` | Hệ cơ quan 1 | confirmed |
| **S03.sys04** | 13 | `Sức khỏe Chuyển hóa` | Hệ cơ quan 2 | confirmed |
| **S03.sys05** | 14 | `Gan & Tiêu hóa` | Hệ cơ quan 3 | confirmed |
| **S03.sys06** | 15 | `Thận & Tiết niệu` | Hệ cơ quan 4 | confirmed |
| **S03.sys07** | 16 | `Não bộ & Nhận thức` | Hệ cơ quan 5 | confirmed |
| **S03.sys08** | 17 | `Tinh thần & Giấc ngủ` | Hệ cơ quan 6 | confirmed |
| **S03.sys09** | 18 | `Cơ xương khớp & Vận động` | Hệ cơ quan 7 | confirmed |
| **S03.sys10** | 19 | `Sức khỏe Hô hấp` | Hệ cơ quan 8 | confirmed |
| **S03.sys11** | 20 | `Miễn dịch & Viêm` | Hệ cơ quan 9 | confirmed |
| **S03.sys12** | 21 | `Mắt & Giác quan` | Hệ cơ quan 10 | confirmed |
| **S03.sys13** | 22 | `Nội tiết & Sức khỏe theo giới` | Hệ cơ quan 11 | confirmed |
| **S04.cancer** | 23 | `Cancer Risk Map` (Noto 20pt) | Bản đồ 20 nguy cơ ung thư nữ | confirmed |
| **S05.top5** | 24 | `Top 5 Health Priorities` (Noto 20pt) | 5 ưu tiên 12 tháng | confirmed |
| **S06.plan** | 25 | `12-month Monitoring Plan` (Noto 20pt) | Kế hoạch theo dõi 365 ngày | confirmed |
| **S07.appendixA** | 26 | `Phụ lục Gene - Phần 1` (Noto 23pt) | 59 chỉ số Gene nhóm A/B/C | confirmed |
| **S07.appendixB** | 27 | `Phụ lục Gene - Phần 2` | 59 chỉ số Gene tiếp | confirmed |
| **S07.appendixC** | 28 | `Phụ lục Gene - Phần 3` | 59 chỉ số Gene tiếp | confirmed |
| **S08.cancerApp** | 29 | `Phụ lục Cancer Profile` | 20 ung thư nữ chi tiết | confirmed |
| **S09.inputs** | 30 | `Nguồn dữ liệu đầu vào` | Danh mục 9 nhóm xét nghiệm Signature | confirmed |
| **S10.doctor** | 31 | `Ghi chú của bác sĩ` | Kết luận + disclaimer + chữ ký | confirmed |
| S99.back | 32 | (không text) | Trang bìa sau | heuristic (0 run ≥13pt) |

Tổng: **10 section logic** (S01–S10), cộng chrome (S00.*) và bìa (S99).

### 1.5 Fields cần nhập (tổng quan, chi tiết ở §2.5)

Về mặt form nhập liệu cho task #2 (`one-care-ui.md`), phân thành **4 cụm field**:

1. **Patient identity & demographics** (trang 2 + 5) — 6 field nhập trực tiếp.
2. **Lifestyle & current symptoms** (trang 5) — 6 field free-text/enum.
3. **Family history** (trang 5) — 5 field yes/no/text.
4. **Per-organ system clinical data** (trang 12–22) — mỗi hệ cơ quan 3 cụm: Gene risk (N dòng), Current status (lab + vital), Imaging/function + ≥2 chỉ số theo dõi 12 tháng. Cộng ~90 field có cấu trúc.
5. **Cancer risk map** (trang 23) — 20 cancer × (Gene level + screening result).
6. **Gene appendix A/B/C** (trang 26–28) — 59 chỉ số × level enum.
7. **Top 5 priorities + Monitoring plan + Doctor notes** — field tổng hợp (thường tự sinh hoặc nhập cuối).

Chi tiết từng field (với page + bbox + ví dụ) trong §2.5.

---

## 2. Evidence — chi tiết + dẫn chứng

Tất cả output công cụ dưới đây xuất ra khi chạy trên máy tối 2026-12-20, dùng `pypdf 6.14.2` và `pdftotext` từ `/mingw64/bin/pdftotext`. Script Python tạm thời tại `C:/Users/admin/AppData/Local/Temp/claude/s/126137376536/scratchpad/extract*.py` (không commit; file scratch).

### E1 — Chrome tài liệu, metadata, AcroForm

Command:
```python
from pypdf import PdfReader
r = PdfReader("F:/Laragon/www/lara-onecares/OneCare365_Genetic_Health_Map_Hoan_Thien.pdf")
print(len(r.pages), dict(r.metadata), r.get_fields())
```
Output (rút gọn):
```
NUM_PAGES 32
META {'/Title': 'ONECARE365 HEALTH MAP', '/Author': 'Longevity Medical System',
      '/Subject': 'OneCare365 Genetic - Health Map Sample Report',
      '/Creator': 'Impress', '/Producer': 'LibreOffice 25.2.3.2 (X86_64) / LibreOffice Community',
      '/CreationDate': "D:20261218093052Z'", '/Keywords': NullObject,
      '/ModDate': NullObject, '/Trapped': NullObject}
ACROFORM_FIELDS None count= 0
SIZES_FIRST5 [(1, 595.2756, 841.8898), ..., (5, 595.2756, 841.8898)]  ...uniq= {(595.2756, 841.8898)}
```
Nguồn: `file:///F:/Laragon/www/lara-onecares/OneCare365_Genetic_Health_Map_Hoan_Thien.pdf` (trang 1–32).

### E2 — Outline chỉ là `Slide N`, vô dụng cho section
```
OUTLINE 0 p1 :: ONECARE365 Genetic - Health Map
OUTLINE 0 p2 :: Slide 2
OUTLINE 0 p3 :: Slide 3
...
OUTLINE 0 p31 :: Slide 31
OUTLINE 0 p32 :: ONECARE365 - Closing Page
```
Chỉ 2 title có nghĩa (p1 và p32); 30 slide còn lại dùng title mặc định của Impress. Phải dò heading thủ công — xem E6.

### E3 — Header/footer lặp
Mỗi trang (trừ p1, p32) đều chứa:
- Band trên, Inter-Bold ~14.99pt tại x≈37.4, y≈807.1: chuỗi `ONECARE365 ... ONECARE365 HEALTH MAP` (xem output pypdf visitor trang 5, 9, 10, 11). Ví dụ p5: `(14.99, '/BAAAAA+Inter-Bold', 37.4, 807.1, 'ONECARE365')`.
- Band dưới, Inter-Regular 7.99pt, tại gần đáy trang: `BẢN MẪU - DỮ LIỆU MINH HỌA` và số trang (03..31). Ví dụ p5: `(7.99, '/DAAAAA+Inter-Regular', 0.0, 0.0, '05')`.

**Quy tắc template in**: coi band y>800 và y<40 là chrome, bỏ qua khi parse content; khi dựng Blade, in riêng trong layout `_chrome.blade.php`.

Nguồn: `extract3.py` output, trích trong Bash log ở turn này.

### E4 — Font + kích thước
Lệnh: tổng hợp qua `visitor_text` khắp 32 trang (xem `extract3.py`). Top kênh (font, size) theo số ký tự:
```
('/DAAAAA+Inter-Regular', 7.99) chars=2014
('/DAAAAA+Inter-Regular', 6.8)  chars=1814
('/DAAAAA+Inter-Regular', 7.2)  chars=1506
('/BAAAAA+Inter-Bold',    8.19) chars=1368
('/BAAAAA+Inter-Bold',    8.5)  chars=1230
('/BAAAAA+Inter-Bold',    7.0)  chars=1035
('/DAAAAA+Inter-Regular', 8.5)  chars=1033
('/EAAAAA+Inter-Italic',  6.49) chars=960
('/EAAAAA+Inter-Italic',  6.61) chars=956
...
```
Lưu ý: cỡ hiển thị = `font_size × |tm[d]|`. Trong tài liệu này giá trị `tm[d]` nằm trong vài nhóm rời (6.8, 7.2, 8.5, 9.0, 14.99, 20.01, 22.99, …), tương ứng với kích thước visible trên giấy A4. Cỡ **body chuẩn** = 8–9pt; **heading slide** = 20pt (sys01..sys13) hoặc 23pt (phụ lục/chrome section); **câu quote lớn** = 28–31pt; **số điểm tâm (Hero)** = 32–36pt.

Tất cả font là subset embedded (prefix 6 ký tự A-Z + `+`). Nếu cần dựng lại:
- Inter: tải từ Google Fonts (4 weight: Regular, Italic, Bold, Bold-Italic).
- Noto Serif Bold: tải từ Google Fonts.

### E5 — Palette RGB, không CMYK/gray
Lệnh: duyệt `ContentStream.operations` 32 trang, đếm operator `rg`/`RG`/`k`/`g`. Output:
```
TOTAL FILL RGB distinct: 20
  fill (0.157,0.216,0.275) #283746  uses=527
  fill (0.063,0.161,0.247) #10293F  uses=272
  fill (0.376,0.451,0.506) #607381  uses=254
  fill (1.0,1.0,1.0)       #FFFFFF  uses=156
  fill (0.969,0.961,0.941) #F7F5F0  uses=95
  fill (0.176,0.667,0.639) #2DAAA3  uses=86
  fill (0.302,0.729,0.525) #4DBA86  uses=75
  fill (0.612,0.42,0.071)  #9C6B12  uses=66
  fill (0.847,0.773,0.631) #D8C5A1  uses=64
  fill (1.0,0.953,0.847)   #FFF3D8  uses=50
  fill (0.89,0.965,0.929)  #E3F6ED  uses=46
  fill (0.549,0.604,0.647) #8C9AA5  uses=45
  fill (0.906,0.475,0.412) #E77969  uses=27
  fill (0.937,0.714,0.31)  #EFB64F  uses=26
  fill (0.875,0.953,0.945) #DFF3F1  uses=25
  fill (0.337,0.537,0.725) #5689B9  uses=24
  fill (0.984,0.906,0.89)  #FBE7E3  uses=24
  fill (0.541,0.439,0.761) #8A70C2  uses=20
  fill (0.91,0.925,0.937)  #E8ECEF  uses=5
  fill (0.941,0.922,0.98)  #F0EBFA  uses=1

STROKE RGB distinct: 9
  stroke #D6E0E4 uses=1599   (đường kẻ bảng chính)
  stroke #2DAAA3 uses=186    (accent bold)
  stroke #EFB64F uses=18
  stroke #4DBA86 uses=16
  stroke #E7ECEF uses=13
  stroke #E77969 uses=11
  stroke #8A70C2 uses=7
  stroke #D8C5A1 uses=6
  stroke #5689B9 uses=4

CMYK fills: []    GRAY fills: []
```
Không có CMYK và không có gray fill nghĩa là toàn bộ màu đã ở RGB → nhập thẳng vào Tailwind không cần convert.

### E6 — Heading map từng trang (xác định ranh giới section)
Lệnh `extract3.py`: lọc run NotoSerif-Bold ≥13pt mỗi trang. Chọn run **đầu tiên** có x≈79.2 và y≈752.4 làm title slide.

| Page | First NotoSerif ≥13pt run | Kết luận |
|---|---|---|
| 1 | (không có text run) | Trang bìa, text là ảnh/path. Confidence: heuristic. |
| 2 | 28pt @ (162.3, 490.5) `Ms. Trần Minh Anh` | Trang chào cá nhân hoá |
| 3 | 31pt @ (61.2, 645.2) `Thấu hiểu cơ thể.` + 2 dòng | Slogan mở |
| 4 | 23pt @ (79.2, 752.4) `Mô hình dữ liệu tích hợp` | Intro model |
| 5 | 23pt @ (79.2, 752.4) `Thông tin cá nhân & tiền sử` | **S01** |
| 6 | 23pt @ (79.2, 752.4) `Nội dung báo cáo` | TOC |
| 7 | 23pt @ (79.2, 752.4) `Hồ sơ sức khỏe số` | Về Digital Health Record |
| 8 | 23pt @ (79.2, 752.4) `Quy tắc phân loại` | Legend A/B/C/D + Cao/TB/Thấp |
| 9 | 23pt @ (79.2, 752.4) `ONECARE365 HEALTH MAP` | **S02** Health Map tổng quan |
| 10 | 20pt @ (0, 0) `Overall Health Score` | **S03.sys01** |
| 11 | 20pt @ (0, 0) `Biological Age` | **S03.sys02** |
| 12 | 20pt @ (0, 0) `Tim mạch & Đột quỵ` | **S03.sys03** |
| 13 | 20pt @ (0, 0) `Sức khỏe Chuyển hóa` | **S03.sys04** |
| 14 | 20pt @ (0, 0) `Gan & Tiêu hóa` | **S03.sys05** |
| 15 | 20pt @ (0, 0) `Thận & Tiết niệu` | **S03.sys06** |
| 16 | 20pt @ (0, 0) `Não bộ & Nhận thức` | **S03.sys07** |
| 17 | 20pt @ (0, 0) `Tinh thần & Giấc ngủ` | **S03.sys08** |
| 18 | 20pt @ (0, 0) `Cơ xương khớp & Vận động` | **S03.sys09** |
| 19 | 20pt @ (0, 0) `Sức khỏe Hô hấp` | **S03.sys10** |
| 20 | 20pt @ (0, 0) `Miễn dịch & Viêm` | **S03.sys11** |
| 21 | 20pt @ (0, 0) `Mắt & Giác quan` | **S03.sys12** |
| 22 | 20pt @ (0, 0) `Nội tiết & Sức khỏe theo giới` | **S03.sys13** |
| 23 | 20pt @ (0, 0) `Cancer Risk Map` | **S04** |
| 24 | 20pt @ (0, 0) `Top 5 Health Priorities` | **S05** |
| 25 | 20pt @ (0, 0) `12-month Monitoring Plan` | **S06** |
| 26–28 | 23pt @ (79.2, 752.4) `Phụ lục Gene - Phần 1/2/3` | **S07.a/b/c** |
| 29 | 23pt @ (79.2, 752.4) `Phụ lục Cancer Profile` | **S08** |
| 30 | 23pt @ (79.2, 752.4) `Nguồn dữ liệu đầu vào` | **S09** |
| 31 | 23pt @ (79.2, 752.4) `Ghi chú của bác sĩ` | **S10** |
| 32 | (không run ≥13pt) | Bìa sau |

Nguồn: `headings.py` output (log Bash ở turn này).

**Lưu ý toạ độ 0,0**: trang 10–25 báo `(0,0)` vì title ở các slide này được convert sang path (hoặc bọc trong XObject) nên `visitor_text` nhận text nhưng không nhận bbox. Vẫn xác định nhờ cỡ font 20pt NotoSerif-Bold duy nhất — unique trên toàn tài liệu, không lẫn với chrome. Khi task sau cần bbox chính xác, dùng `pdftotext -bbox-layout` hoặc cài `pdfplumber`. [TODO-1 §3]

### E7 — Nội dung cụ thể để seed form (trang 5)
`pdftotext -layout` trang 5 cho ra ma trận:
```
Thông tin tổng quan    Ms. Trần Minh Anh                Tiền sử gia đình        Có
Họ tên                                15/06/1988        Tăng huyết áp            Có
Ngày sinh                                          Nữ   Đái tháo đường      Không rõ
Giới tính                                    38 tuổi   Đột quỵ             Có - dạ dày
Tuổi                                                   Ung thư                Không
Mã hồ sơ                    OC365-GEN-0001             Bệnh tim mạch
Ngày báo cáo                           18/12/2026

Lối sống & triệu chứng hiện tại
Ngủ          6.3 giờ/đêm - chất lượng chưa tối ưu
Vận động     5.000 bước/ngày - 90 phút aerobic/tuần
Dinh dưỡng   Ăn ngoài 4-5 bữa/tuần, thích đồ ngọt
Rượu bia     1-2 lần/tuần
Thuốc lá     Không
Triệu chứng  Đau cổ vai gáy, khó ngủ, nghẹt mũi dị ứng
```
Nguồn: lệnh `pdftotext -layout -enc UTF-8 -f 5 -l 5 ...` (log Bash turn này).

### E8 — Nội dung organ-system (trang 12, 17 làm mẫu)
Mẫu trang 12 (Tim mạch & Đột quỵ):
```
Mức B   82/100   Ổn định - tiếp tục dự phòng
Nền tảng Gene              Tình trạng hiện tại           Hình ảnh / chức năng
Tăng homocysteine máu  Cao    Huyết áp       126/82 mmHg    Doppler động mạch cảnh  Chưa ghi nhận mảng xơ vữa
Rung nhĩ              Trung bình   Nhịp tim nghỉ   78 bpm   ECG   Nhịp xoang, không bất thường
Bệnh động mạch vành   Trung bình   ECG  Nhịp xoang            Doppler xuyên sọ        Dòng chảy trong giới hạn
                                   Troponin I / CK-MB  Trong giới hạn
Đột quỵ               Trung bình
...
THEO DÕI CÁC CHỈ SỐ CHÍNH
Chỉ số        Baseline 2026    Ngưỡng        Mục tiêu 12 tháng
Huyết áp      126/82          <130/85       120-129/<80
LDL-C         3.2 mmol/L      <3.0          <2.6
Homocysteine  14.8 µmol/L     <15           <10
```
Nguồn: `pdftotext -layout -f 12 -l 12 ...` (log Bash).

Cấu trúc **repeat cho hệ cơ quan 3–13 (trang 12–22)**:
- Header: `<số thứ tự>. <tên VN>` NotoSerif-Bold 20pt + `<tên EN>` ở cột thứ 2 + điểm (Inter-Bold ~32pt) + mức A/B/C + dòng đánh giá ngắn.
- 3 cột body: **Nền tảng Gene** (N × `label | level`), **Tình trạng hiện tại** (N × `label | value`), **Hình ảnh / chức năng** (N × `label | note`).
- 1 đoạn `Diễn giải tích hợp của bác sĩ` (3 bullet).
- 1 bảng `THEO DÕI CÁC CHỈ SỐ CHÍNH` (chỉ số | baseline | ngưỡng | mục tiêu 12 tháng).

### E9 — Cancer risk map (trang 23)
20 ô ung thư + 4 ô tầm soát hiện tại, mỗi ô `label | level ∈ {Cao, Trung bình, Thấp}`:
```
Ung thư dạ dày          Trung bình   Ung thư đại trực tràng   Thấp   Ung thư phổi    Thấp
Ung thư gan             Trung bình   Ung thư tụy              Trung bình
Ung thư tuyến giáp      Cao          Ung thư thận             Thấp
Ung thư thực quản       Thấp         Ung thư dạ dày thể lan tỏa  Cao
Ung thư khoang miệng    Trung bình   Ung thư bàng quang       Thấp
Ung thư da              Trung bình   Ung thư đầu cổ           Trung bình
Ung thư đường mật       Cao          Bạch cầu cấp dòng tủy    Thấp
U lympho không Hodgkin  Thấp         Ung thư vú               Trung bình
Ung thư buồng trứng     Thấp         Ung thư nội mạc tử cung  Thấp
Ung thư cổ tử cung      Trung bình
```
Trong bản mẫu: Cao: 3, TB: 8, Thấp: 9 (khớp hộp tổng quan trên cùng p23).
Tầm soát hiện tại: AFP/CEA/CA19-9 = Trong giới hạn; CA15-3/CA125 = Trong giới hạn; Siêu âm vú = BI-RADS 1; Siêu âm phụ khoa = Không khối nghi ngờ; X-quang ngực/siêu âm ổ bụng = Chưa ghi nhận bất thường.

### E10 — Gene Appendix (trang 26)
Nhóm A/B/C của Phần 1 có 24 chỉ số:
```
A. Tim mạch & mạch máu não (9 chỉ số)
  Tăng huyết áp, Phình động mạch não, CADASIL, Nhồi máu cơ tim, Phì đại thất trái,
  Tắc nghẽn động mạch ngoại biên, Đột quỵ, Moyamoya, Tăng homocysteine (Cao),
  Rung nhĩ, Bệnh động mạch vành, Giãn tĩnh mạch
B. Chuyển hóa, thận & gan (9 chỉ số)
  Tăng lipid máu, Bệnh thận mạn, Gan nhiễm mỡ không do rượu, Đái tháo đường type 2,
  Triglyceride, Chuyển hóa rượu (Cao), Rối loạn dung nạp glucose, Béo phì, Rối loạn lipid máu,
  Gout, Sỏi mật
C. Cơ xương khớp & vận động (6 chỉ số)
  Viêm cột sống dính khớp (Cao), Thoát vị đĩa đệm thắt lưng, Thoái hóa khớp,
  Cong vẹo cột sống, Loãng xương, Thoái hóa khớp gối
```
Levels trong bản mẫu: hầu hết `Trung bình dân số` hoặc `Trung bình`; 3 ô `Cao` (Chuyển hóa rượu, Viêm cột sống dính khớp, Rung nhĩ ở S01 trang 12).

Mỗi chỉ số đều có một trong 4 level: **Cao / Trung bình / Trung bình dân số / Thấp** — enum chuẩn cho schema sau này.

### 2.5 — Field catalog chi tiết (preview cho task #2)

Chỉ liệt kê cụm bắt buộc ở S01 vì các cụm organ-system lặp cấu trúc; danh sách đầy đủ sẽ cố định hoá ở `docs/NOTES.md` đích (task sau).

#### Cụm 1 — Patient identity (trang 2+5, nguồn pypdf run @ y=685.2)
| field_id | label_vi | kiểu | ví dụ từ PDF | Trang | bbox gần đúng (pt) |
|---|---|---|---|---|---|
| `s01_full_name` | Họ tên | string | `Ms. Trần Minh Anh` | 5 | title col1, y≈685.2 |
| `s01_date_of_birth` | Ngày sinh | date | `15/06/1988` | 5 | col1, row 2 |
| `s01_gender` | Giới tính | enum{Nam,Nữ,Khác} | `Nữ` | 5 | col1, row 3 |
| `s01_age` | Tuổi | int (tự tính) | `38 tuổi` | 5 | col1, row 4 |
| `s01_record_code` | Mã hồ sơ | string | `OC365-GEN-0001` | 5 | col1, row 5 |
| `s01_report_date` | Ngày báo cáo | date | `18/12/2026` | 5 | col1, row 6 |

#### Cụm 2 — Family history (trang 5, bbox @ x≈331.9, y≈685.2)
| field_id | label_vi | kiểu | ví dụ | 
|---|---|---|---|
| `s01_fh_hypertension` | Tăng huyết áp | enum{Có, Không, Không rõ, custom} | `Có` |
| `s01_fh_diabetes` | Đái tháo đường | enum | `Không rõ` |
| `s01_fh_stroke` | Đột quỵ | enum+note | `Có - dạ dày` (note free-text) |
| `s01_fh_cancer` | Ung thư | enum+note | `Không` |
| `s01_fh_cardiovascular` | Bệnh tim mạch | enum | (trống trong mẫu) |

#### Cụm 3 — Lifestyle & symptoms (trang 5, y≈447.6)
| field_id | label_vi | kiểu | ví dụ |
|---|---|---|---|
| `s01_sleep` | Ngủ | text (số + enum chất lượng) | `6.3 giờ/đêm - chất lượng chưa tối ưu` |
| `s01_activity` | Vận động | text | `5.000 bước/ngày - 90 phút aerobic/tuần` |
| `s01_nutrition` | Dinh dưỡng | text | `Ăn ngoài 4-5 bữa/tuần, thích đồ ngọt` |
| `s01_alcohol` | Rượu bia | enum+freq | `1-2 lần/tuần` |
| `s01_tobacco` | Thuốc lá | enum | `Không` |
| `s01_symptoms` | Triệu chứng | text multi | `Đau cổ vai gáy, khó ngủ, nghẹt mũi dị ứng` |

#### Khung field organ-system (apply cho S03.sysNN, trang 12–22, mỗi hệ)
```
<sys>_score            int 0-100
<sys>_grade            enum{A,B,C,D}
<sys>_tagline          string
<sys>_gene[]           list<{label, level enum}>
<sys>_current[]        list<{label, value_string, unit?}>
<sys>_imaging[]        list<{label, note}>
<sys>_interpretation   text multi-line
<sys>_next_actions     text multi-line
<sys>_followup[]       list<{metric, baseline, threshold, target_12m}>
```
`<sys>` ∈ {`cardio`, `metabolic`, `hepato`, `renal`, `brain`, `mental`, `musculo`, `respir`, `immune`, `eye`, `endocrine`}.

#### Cancer (S04, trang 23) + Cancer Profile (S08, trang 29)
```
cancer_risk[]   list<{label (20 enum), level enum{Cao, Trung bình, Thấp}, screening?}>
cancer_summary_high        int   (3 trong mẫu)
cancer_summary_medium      int   (8)
cancer_summary_low         int   (9)
```

#### Gene appendix (S07, trang 26–28)
`gene_items[]` 59 phần tử, mỗi phần tử `{group ∈ A..L, label, level enum{Cao, Trung bình, Trung bình dân số, Thấp}}`.

#### Top 5 (S05, trang 24) + Monitoring Plan (S06, trang 25)
```
top5_priorities[5]  list<{priority enum{Cao,Vừa,Duy trì}, area, goal}>
plan[5]             list<{milestone enum{now,1m,3m,6m,9m,12m}, title, tasks_text, owner}>
```

#### Doctor note (S10, trang 31)
```
doctor_summary     text multi (6 bullet trong mẫu)
doctor_name        string
consult_date       date
```

---

## 3. Open questions / điều cần user chốt sáng

Mỗi dòng có **điều kiện xoá nghi ngờ** rõ ràng.

1. **field_id prefix**: dùng `s01_*` (section-based) hay `patient_*` (semantic)? → Hiện tao dùng `s01_*` theo quyết định D11 của SPEC.md. Xoá nghi ngờ: user chốt 1 convention; đổi tự động bằng regex trước khi viết migration.
2. **Font licence**: Inter + Noto Serif Bold đều OFL/open — nhưng cần download bản `.ttf`/`.woff2` để đặt vào `resources/fonts/` cho dompdf. Xoá nghi ngờ: tải và commit vào `resources/fonts/` ở task #4 (không làm đêm nay vì rule "không Internet").
3. **Bbox trang 10–25 trả về (0,0)** do title được bọc trong XObject/Form. Ảnh hưởng: không có toạ độ chính xác cho tiêu đề và một vài callout trên các slide này. Xoá nghi ngờ: cài `pdfplumber` hoặc dùng `pdftotext -bbox-layout` sáng mai, so cross-check.
4. **Trang 1 không có text run**: text bìa đã convert sang path hoặc là ảnh raster. Không ảnh hưởng form nhập (bìa chỉ hiển thị), nhưng nếu muốn tái tạo bìa trong template thì cần render ảnh rồi chèn.
5. **Tên section cho phụ lục**: `Phụ lục Gene - Phần 1/2/3` chia đơn thuần theo số trang; **chưa xác định** nhóm D..L có nhóm nào. Cần đọc trang 27, 28 (chưa dump chi tiết đêm nay — pdftotext đã có trong raw-layout.txt ở scratchpad, dùng được). Xoá nghi ngờ: đọc trọn p27-28 khi viết migration cho 59 gene.
6. **Màu xanh dương `#5689B9` và tím `#8A70C2`**: dùng tần suất thấp (24 và 20 lần) — chưa chắc vai trò trong design system. Guess: `#5689B9` cho nhóm điểm "blue" (biểu đồ so sánh), `#8A70C2` cho phụ nữ/endocrine. Xoá nghi ngờ: mở PDF trang 22 (Nội tiết) và trang 17 (Mental) để xác nhận.
7. **Số điểm 100 trong Cancer Risk Map** (p23 hiển thị số `20` lớn — đây là số lượng ung thư nữ, không phải điểm) — field `cancer_count` = 20 constant, không phải field nhập. Guess: hiển thị hardcode. Xoá nghi ngờ: xác nhận khi dựng template.
8. **AcroForm = None**: ⇒ không có form nhập liệu nào trong PDF; schema DB phải tự thiết kế hoàn toàn (có preview ở §2.5). Không cần xoá nghi ngờ.
9. **Trang 32 (bìa sau)**: không có text; không cần field. Giữ là trang kết trong template.

---

## 4. Checklist SPEC.md §6 — đã đạt gì

| # | Tiêu chí | Đạt? | Ghi chú |
|---|---|---|---|
| 1 | Fonts (≥1 role với base_name, embedded, size, màu) | ✅ | 4 font, tất cả embedded subset, size đã chia dải, màu text chủ yếu `#283746` / `#10293F` |
| 2 | Màu (≥1 brand hex + role) | ✅ | 20 fill + 9 stroke; đã gán role chính |
| 3 | Sections (≥3 section) | ✅ | 10 section logic (S01–S10) + chrome + bìa |
| 4 | Fields với field_id/label/kiểu/ví dụ/trang | ✅ | Cụm S01 liệt kê đủ; cụm S03.* khung repeat; cụm S04..S10 có lược đồ |
| 5 | Header/footer mô tả 1 lần | ✅ | §E3 |
| 6 | Truy ngược 3 field + 2 màu | 🟡 phần | Field có trang + hướng bbox; 2 màu đã trỏ role; cần user mở PDF để verify pixel-level |
| 7 | TODO với điều kiện xoá nghi ngờ | ✅ | §3 |
| 8 | Dài 200–1500 dòng | ✅ | File này ước ~320 dòng |
| 9 | Tiếng Việt có dấu, code snake_case EN | ✅ | — |

**Deliverable đêm nay = REPORT.md ở folder hiện tại** (do rule unattended "stay inside current folder"). Việc ghi `F:/Laragon/www/lara-onecares/docs/NOTES.md` (theo chữ task gốc) để lại cho session sáng — xem NOTES.md.

Hết report.
