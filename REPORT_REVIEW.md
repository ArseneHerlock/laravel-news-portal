# Báo cáo Đánh giá & Rà soát Tài liệu Word (`Docs/`)

Tài liệu này rà soát chi tiết 2 tệp Word trong thư mục `Docs/` so với mã nguồn thực tế hiện tại trên nhánh `feat/render-deploy` (`Src/NewsWebsite`):
1. [BaoCao_LTMNM_HuitNewsPortal.docx](file:///f:/University/Nam_04/PHP/PHP-Project/Docs/BaoCao_LTMNM_HuitNewsPortal.docx) (Báo cáo đồ án chính — 255 đoạn, 6 bảng, 17 ảnh)
2. [Hướng Dẫn Connect Database.docx](file:///f:/University/Nam_04/PHP/PHP-Project/Docs/Hướng%20Dẫn%20Connect%20Database.docx) (Tài liệu hướng dẫn kết nối TiDB Cloud)

---

## 1. Đánh giá tổng quan

### Điểm làm tốt trong `BaoCao_LTMNM_HuitNewsPortal.docx`
- **Bố cục chuẩn đồ án học thuật:** Đầy đủ phần mở đầu (Trang bìa, Bìa lót, Lời cam kết, Lời cảm ơn, Nhận xét GVHD, Mục lục, Danh mục viết tắt/Hình/Bảng, Lời mở đầu), 6 chương nội dung logic và Tài liệu tham khảo chuẩn IEEE.
- **Bám sát thực tế kỹ thuật:** Nêu đúng kiến trúc Laravel 13, TiDB Cloud TLS, Google OAuth 2.0, TinyMCE 6, Chart.js, Web Speech API (`vi-VN`), Docker/Render và chụp hình minh họa đầy đủ cho cả 4 vai trò (Guest, Độc giả, Tác giả, Quản trị).
- **Phân tích hạn chế & hướng phát triển thực tế:** Chỉ ra đúng các vấn đề như `QUEUE_CONNECTION=sync`, thiếu nén WebP/thumbnails, tìm kiếm `LIKE`, thiếu 2FA/Audit Log và Real-time WebSockets.

### Kết luận chung
**Chưa nên nộp ngay bản hiện tại.** Báo cáo đang mắc **nhiều lỗi mất điểm nghiêm trọng** do mới sửa bổ sung một phần ở Chương 4 (Supabase S3, Quên mật khẩu) nhưng **chưa đồng bộ lại Chương 1–3, Chương 5–6, Mục lục và chưa có công thức toán học** cho phần xếp hạng.

---

## 2. Các lỗi NGHIÊM TRỌNG cần sửa ngay (Ưu tiên cao nhất)

### 2.1. Còn nguyên Placeholder & ghi chú nháp của AI trong văn bản
| Vị trí trong Word | Nội dung đang bị lỗi | Cách sửa chuẩn |
| :--- | :--- | :--- |
| **Bảng 5.1 (cột Họ và Tên)** | Vẫn ghi `[Thành viên 1 — Nhóm trưởng / Full-stack]`, `[Thành viên 2 — Frontend & Public Portal]`, `[Thành viên 3 — Author Studio & Editor]`, `[Thành viên 4 — Admin CMS & QA Testing]`. | Đưa đúng **Họ và Tên** vào cột `Họ và Tên`, giữ nguyên **chỉ mã số sinh viên** ở cột `MSSV`. |
| **Bảng 5.1 (cột MSSV)** | Đang gộp cả MSSV + Họ tên (`2001230023 – Trần Huỳnh Tuấn Anh`...). | Tách riêng `2001230023` ở cột MSSV và `Trần Huỳnh Tuấn Anh` ở cột Họ và Tên. |
| **Đoạn dẫn trước Bảng 5.1** | Còn sót câu nhắc: `"(...nhóm có thể điều chỉnh lại họ tên, MSSV và phần trăm thực tế nếu cần)"`. | **Xóa ngay** phần ngoặc đơn này. |
| **Chương 6 (Link Website Demo)** | Vẫn để `[Điền link sau khi deploy]`. | Điền URL Render thực tế (ví dụ `https://laravel-news-portal.onrender.com`). |
| **Bảng 5.1 (Tên nhánh & README)** | Nói `"bám sát tài liệu phân công trong README.md"` và ghi các nhánh `feat/auth-user`, `feat/public-news`, `feat/author-studio`, `feat/admin-cms` — thực tế **không có** trong Git và `README.md` cũ vẫn ghi tên `Zaira`. | Ghi đúng mô hình làm việc theo nhánh thực tế (`main`, `feat/render-deploy`, `feat/huit-complete-platform`, `feat/s3-storage-forgot-password`, `chore/refactor-polish-and-tests`). |

### 2.2. Mâu thuẫn nội dung giữa các chương (do cập nhật không đồng bộ)
1. **Lưu trữ ảnh (Local vs Supabase S3):**
   - **Chương 2 (mục 2.1)** và **Bảng 3.1 (dòng CSDL & Lưu trữ)** vẫn khẳng định hệ thống dùng **Local Storage (`disk public`, `storage/app/public/uploads/...`)**.
   - Trong khi **Chương 4 (mục 4.2 & 4.3)** lại viết đã chuyển sang **đám mây Supabase Storage chuẩn S3 (`FILESYSTEM_DISK=s3`)**.
   - **Cần sửa:** Cập nhật lại mục 2.1 và Bảng 3.1 thành **Supabase Storage S3 (`league/flysystem-aws-s3-v3`, `App\Support\MediaStorage`, fallback `public` disk ở local)**.
2. **Thiếu mô tả chức năng Quên mật khẩu & Refactor mới ở Chương 1–3:**
   - **Bảng 3.1 (dòng Bảo mật & Email)** chỉ nhắc `ContactFeedbackMail` và `NewArticlePublishedMail`, thiếu `ResetPasswordMail` và `ForgotPasswordController`.
   - Phần **Tầng dịch vụ / Điều khiển (mục 1.3)** chưa cập nhật `ForgotPasswordController`, `AuthorAnalyticsService` và các partials Dashboard.
3. **Số liệu thống kê mã nguồn bị cũ so với repo hiện tại:**

| Thông số | Báo cáo đang ghi | Thực tế trong mã nguồn (`Src/NewsWebsite`) |
| :--- | :---: | :---: |
| Số lượng **Controllers** (mục 1.3 & 4.1) | 9 Controllers | **10 Controllers** *(thêm `ForgotPasswordController`)* |
| Số lượng **Services** (mục 1.3) | 3 Services | **4 Services** *(thêm `AuthorAnalyticsService`)* |
| Số lượng **Migrations** (mục 2.2) | 7 tệp | **8 tệp** *(thêm `2026_12_03_150501_create_password_reset_tokens_table_safe.php`)* |
| Số **Feature Tests** (`HuitNewsPortalTest`) | 11 feature tests | **13 feature tests** *(tổng **15 tests / 316 assertions** khi chạy `php artisan test`)* |
| Nhánh hoàn thiện (Chương 6) | `feat/huit-complete-platform` | **`feat/render-deploy`** *(đã merge toàn bộ tới commit `8d51225`)* |

4. **Bảng 2.1 và con số "20 bảng nghiệp vụ":**
   - Báo cáo lặp đi lặp lại `"20 bảng nghiệp vụ"`, nhưng Bảng 2.1 chỉ có **17 dòng** vì gộp 3 cặp (`tags & post_tag`, `tickets & ticket_replies`, `advertisements & settings`), khiến tổng đúng 20 bảng nhưng cột đầu đề là `Nhóm / Tên bảng` lại **không hề thể hiện 4 nhóm chức năng** như câu dẫn phía trên.
   - Đồng thời, Bảng 2.1 **thiếu mô tả bảng `password_reset_tokens`** (đã có migration riêng cho chức năng Quên mật khẩu).

---

## 3. Nhận xét về Danh mục, Mục lục, Bảng biểu & Định dạng Word

### 3.1. Trang bìa & Lời mở đầu
- **Học vị giảng viên (Bìa ngoài & Bìa lót):** Đang viết `Ts. Trần Văn Hùng` → chuẩn quy cách hành chính/học thuật tiếng Việt phải viết hoa cả 2 chữ là **`TS. Trần Văn Hùng`**.
- **Tiêu đề trường ở Bìa:** `BỘ CÔNG THƯƠNG TRƯỜNG ĐẠI HỌC CÔNG THƯƠNG TP.HCM` đang nằm liền 1 đoạn → nên tách xuống dòng rõ ràng (`BỘ CÔNG THƯƠNG` / `TRƯỜNG ĐẠI HỌC CÔNG THƯƠNG TP. HỒ CHÍ MINH`).
- **Đồng bộ Bìa ngoài – Bìa lót:** Bìa ngoài ghi `NHÓM THỰC HIỆN: 2`, bìa lót ghi `Sinh viên thực hiện:` (nên giữ `NHÓM THỰC HIỆN: 2` hoặc ghi rõ cả hai).
- **Lời cảm ơn:** Chỉ ghi chung chung *"Giảng viên hướng dẫn học phần Lập trình mã nguồn mở"*, nên nêu đích danh **`TS. Trần Văn Hùng`**.
- **Mốc thời gian:** Đang ghi `tháng 12 năm 2026` ở cả Bìa và Lời cam kết — cần rà soát lại đúng học kỳ/năm nộp thực tế nếu có nhầm năm.

### 3.2. Mục lục, Footer & Đánh số trang
- **Nhảy số trang La Mã ở Mục lục:**
  - `LỜI CAM KẾT` (`i`) → `LỜI CẢM ƠN` (`ii`) → `NHẬN XÉT CỦA GIẢNG VIÊN HƯỚNG DẪN` (`iii`) → nhảy thẳng sang `DANH MỤC KÝ HIỆU VÀ TỪ VIẾT TẮT` (**`vi`**), bị mất `iv`, `v` (hoặc trang Mục lục chiếm 2 trang không đồng bộ). Cần bấm **Update Field → Update entire table** sau khi chỉnh xong toàn bộ file.
- **Footer bị lỗi số trang tĩnh:** Khi đọc XML các `footer4.xml`, `footer5.xml`, `footer7.xml`, `footer8.xml`, `footer9.xml`, tất cả đều đang hiện số **`1`**! Nhiều khả năng các Section Break bị ngắt *Link to Previous* hoặc gõ số `1` cứng thay vì `Page Field` liên tục.
- **Dính chữ trong Mục lục:** Các dòng trong Mục lục bị dính số với chữ (`CHƯƠNG 1.GIỚI THIỆU PROJECT`, `1.1.TÊN ĐỀ TÀI...`, `LỜI CAM KẾTi`, `LỜI MỞ ĐẦU1`). Cần chỉnh Tab Stop giữa số chương và tên mục, cũng như Tab phải + leader chấm (`......`) trước số trang.

### 3.3. Danh mục Ký hiệu & Từ viết tắt (Table 1)
- **Lỗi lặp chữ tiêu đề cột 1:** Đang ghi **`Từ viết tắt / Từ viết tắt`** → sửa lại thành **`Từ viết tắt`**.
- **Thiếu nhiều thuật ngữ viết tắt xuất hiện trong báo cáo:** Nên bổ sung thêm **`S3`** (Simple Storage Service), **`CDN`** (Content Delivery Network), **`KPI`** (Key Performance Indicator), **`2FA / TOTP`**, **`SQL`**, **`URL`**, **`JSON`**, **`XML`**, **`LTR / RTL`**, **`UI / UX`**, **`QA`**, **`PSR-12`**.
- Cân nhắc sắp xếp danh sách **theo thứ tự bảng chữ cái A → Z** (hiện `API` → `CMS` → `CRUD` → `CSDL` đang xếp theo A–Z khá tốt, chỉ cần rà thêm từ mới).

### 3.4. Danh mục Hình & Danh mục Bảng
- **Danh mục Hình (`Hình 2.1`, `Hình 4.1`–`4.14`):** Chương 1 (*Kiến trúc tổng quan*) và Chương 3 (*Công nghệ*) hiện chưa có sơ đồ kiến trúc/luồng xử lý. Nên bổ sung **Hình 1.1: Sơ đồ kiến trúc phân tầng MVC + Services & kết nối dịch vụ ngoài** và (nếu có) **Hình 4.x: Giao diện Quên mật khẩu / Email thông báo** để báo cáo chặt chẽ hơn.
- **Danh mục Bảng:** Đang có `Bảng 2.1`, `3.1`, `4.1`, `5.1`, `6.1`. Nếu Bảng 1 là Danh mục viết tắt thì ổn, nhưng ở Bảng 2.1 nên **tách thành 20 dòng rõ ràng hoặc thêm cột `Nhóm chức năng`** để tương xứng với câu mô tả "chia thành 4 nhóm chức năng rõ ràng".

---

## 4. Kiểm tra Công thức & Chuẩn hóa Công thức Toán học

### Hiện trạng trong báo cáo
- **CHƯA ĐẠT:** Mặc dù Chương 1 (mục 1.1), Chương 4 (mục 4.1.1 & 4.1.3) và Tài liệu tham khảo `[4]`, `[5]` đều nhấn mạnh 2 thuật toán **Reddit Hot Score** và **Wilson Score Lower Bound**, nhưng toàn bộ file Word **chưa trình bày bất kỳ công thức toán học nào**, không có giải thích ký hiệu biến, không đánh số công thức và không có Danh mục công thức.

### Bộ công thức chuẩn hóa khớp 100% với `RankingService.php` để chèn vào báo cáo
Nhóm nên chèn 2 công thức chuẩn dưới đây vào **Chương 3** hoặc đầu **Chương 4** (dùng *Insert → Equation* trong Word, đánh số `(3.1)`, `(3.2)` hoặc `(4.1)`, `(4.2)`):

1. **Điểm tương tác tổng hợp và Reddit Hot Score:**
   $$E = \max\!\big(1,\; w_v V + w_b B + w_c C\big)$$
   $$S_{\text{hot}} = \log_{10}(E) + \frac{\operatorname{sgn}(E) \cdot (t_{\text{pub}} - t_0)}{D}$$
   *Trong đó (theo `config/huit.php` & `RankingService.php`):*
   - $V$: số lượt xem (`views_count`); $B$: số lượt lưu (`bookmarks`); $C$: số bình luận đã duyệt (`comments` với `status = 'approved'`).
   - Trọng số mặc định: $w_v = 1$, $w_b = 15$, $w_c = 10$.
   - $t_{\text{pub}}$: dấu thời gian Unix (giây) tại thời điểm xuất bản bài viết (`published_at`).
   - $t_0 = 1134028003$: mốc thời gian chuẩn của Reddit (08/12/2005 UTC); $D = 45000\text{ s}$ (12,5 giờ cho mỗi bậc $\log_{10}$).

2. **Chỉ số tin cậy Wilson Score Lower Bound (khoảng tin cậy $95\%$, $z = 1.96$):**
   $$P = 3B + 2C, \qquad n = \max(V,\, P), \qquad \hat{p} = \min\!\left(1,\, \frac{P}{n}\right)$$
   $$S_{\text{wilson}} = \begin{cases} 0, & \text{nếu } n \le 0 \text{ hoặc } P \le 0 \\[6pt] \dfrac{\hat{p} + \dfrac{z^2}{2n} - z\sqrt{\dfrac{\hat{p}(1 - \hat{p}) + \dfrac{z^2}{4n}}{n}}}{1 + \dfrac{z^2}{n}}, & \text{nếu } n > 0 \text{ và } P > 0 \end{cases}$$
   *Ý nghĩa chuẩn hóa:* Kết quả được làm tròn 7 chữ số thập phân (hiển thị trên Dashboard Tác giả dưới dạng `%` bằng $\text{round}(S_{\text{wilson}} \times 100,\, 1)$), giúp các bài viết có lượng tương tác ít (ví dụ 1/1) không đứng trên các bài có độ tin cậy cao với hàng trăm lượt đọc.

---

## 5. Cách dùng từ, Chính tả & Độ chính xác kỹ thuật

- **Lỗi định dạng & chính tả nhỏ:**
  - Mục **2.1 (P134)**: `"-Lưu trữ phiên làm việc (Session)..."` bị thừa dấu gạch `-` ở đầu dòng và mất bullet giống các mục xung quanh.
  - Mục **4.2 (P216)**: thiếu dấu chấm `.` cuối câu (`...mở rộng quy mô lớn`).
  - Tên chương 1 **`CHƯƠNG 1. GIỚI THIỆU PROJECT`**: lẫn tiếng Anh không cần thiết trong tiêu đề chương học thuật tiếng Việt; nên đổi thành **`CHƯƠNG 1. TỔNG QUAN ĐỀ TÀI`** (hoặc **`GIỚI THIỆU DỰ ÁN`**).
  - Một số danh từ viết hoa chưa đều giữa các đoạn (lúc viết `tác giả/chuyên mục`, lúc `Tác giả/Chuyên mục`).
- **Cách diễn đạt dễ bị giảng viên hỏi vặn ở Bảng 3.1:**
  - Dòng `Vite ^8.0.0` và `Tailwind CSS ^4.0.0 (package.json)`: cần chú thích rõ đây là các gói build mặc định trong `package.json` của Laravel 13, còn giao diện thực tế đang render bằng **Bootstrap 5.1.3 + `editorial.css`** (tránh bị hiểu nhầm là dự án chạy song song cả Bootstrap lẫn Tailwind).
  - Trong Bảng 3.1 ghi `FontAwesome` chưa ghi rõ phiên bản, còn `Bootstrap` ghi `5.1.3` — hoàn toàn khớp `bootstrap.min.css`, nhưng lưu ý ở `layouts/public.blade.php` & `portal.blade.php` nạp JS bundle từ CDN **`bootstrap@5.3.3`** (nên ghi rõ CSS `5.1.3` + JS bundle `5.3.3` hoặc đồng bộ cùng 1 phiên bản).

---

## 6. Đánh giá tệp `Docs/Hướng Dẫn Connect Database.docx`

Tệp thứ 2 ([Hướng Dẫn Connect Database.docx](file:///f:/University/Nam_04/PHP/PHP-Project/Docs/Hướng%20Dẫn%20Connect%20Database.docx)) hiện chỉ dài 17 đoạn ghi chú thô và **có 2 vấn đề lớn**:
1. **Rủi ro bảo mật nghiêm trọng:** Tệp Word này đang ghi trực tiếp **Username (`3AnYdBThXPvmUxi.root`) và Password plaintext của TiDB Cloud** và đã nằm trong Git! Nếu nộp/public kho GitHub cho giảng viên hoặc cộng đồng xem, **toàn bộ CSDL `NewsDB` bị lộ mật khẩu gốc**.
   - **Khuyến nghị:** Xóa mật khẩu thật khỏi file Word (thay bằng `<liên hệ nhóm trưởng>`), hoặc loại file chứa password khỏi Git và đổi mật khẩu TiDB Cloud mới sau khi hoàn tất môn học.
2. **Nội dung chưa hoàn chỉnh:** Còn dính text copy từ trình duyệt (`PingCAP announces Public Preview of TiDB Cloud`, `MySQL :: Download MySQL Workbench`), đồng thời **thiếu hoàn toàn hướng dẫn chọn chứng chỉ SSL CA (`isrgrootx1.pem`)** khi kết nối bằng MySQL Workbench và Laravel `.env`.

---

## 7. Checklist cần chỉnh trước khi nộp đồ án

- [ ] Điền đúng tên từng thành viên vào cột **Họ và Tên**, chỉ để MSSV ở cột **MSSV** trong **Bảng 5.1**; xóa câu ghi chú trong ngoặc đơn.
- [ ] Điền link Render thật vào Chương 6 (`Link Website Demo`), cập nhật tên nhánh chính thức thành `feat/render-deploy` (hoặc `main` sau khi merge).
- [ ] Đồng bộ **Chương 2 & Bảng 3.1** theo **Supabase S3 (`FILESYSTEM_DISK=s3`)**, bổ sung **`ForgotPasswordController`**, **`ResetPasswordMail`**, **`AuthorAnalyticsService`**, **`password_reset_tokens`**, sửa số lượng **10 Controllers / 4 Services / 8 Migrations / 13 feature tests (15 PHPUnit tests)**.
- [ ] Chèn **2 công thức toán học chuẩn hóa** (`Reddit Hot Score` & `Wilson Score`) vào Chương 3 hoặc Chương 4 bằng Word Equation và đánh số công thức.
- [ ] Sửa tiêu đề cột lặp ở **Bảng Danh mục viết tắt**, bổ sung các từ viết tắt `S3`, `CDN`, `KPI`, `2FA`, `SQL`, `URL`, `JSON`, `XML`, `QA`.
- [ ] Sửa lỗi `Ts.` → `TS.`, tách dòng tên trường ở trang bìa, thêm tên GVHD vào Lời cảm ơn, sửa bullet `-Lưu trữ` (mục 2.1), đổi `CHƯƠNG 1. GIỚI THIỆU PROJECT` → `CHƯƠNG 1. TỔNG QUAN ĐỀ TÀI`.
- [ ] Kiểm tra lại **Page Number trong Footer** (hiện toàn bộ đang hiện số `1`), sửa Tab Stop và bấm **Update Entire Table** cho Mục lục, Danh mục Hình, Danh mục Bảng.
- [ ] Xóa mật khẩu TiDB Cloud plaintext khỏi [Hướng Dẫn Connect Database.docx](file:///f:/University/Nam_04/PHP/PHP-Project/Docs/Hướng%20Dẫn%20Connect%20Database.docx) (nếu vẫn giữ file này trong repo GitHub).
