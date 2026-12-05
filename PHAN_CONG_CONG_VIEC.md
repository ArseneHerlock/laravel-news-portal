# Phân Công Công Việc Nhóm 2 — Đồ Án Web Tin Tức Đa Vai Trò (Huit News Portal)

> *"Để hoàn thành đồ án xây dựng hệ thống Cổng Tin Tức & Tạp Chí Đa Vai Trò (Huit News Portal), nhóm đã thống nhất phân chia công việc cụ thể theo từng phân hệ chức năng và giai đoạn thực hiện, đảm bảo rõ trách nhiệm, không chồng chéo và cân bằng khối lượng 25% cho mỗi thành viên."*

---

## 1. Bảng tổng hợp phân công công việc và tỷ lệ đóng góp (Dùng cho Bảng 5.1 trong Báo cáo)

| STT | Họ và Tên | MSSV | Vai trò | Nội dung công việc đảm nhận | Tỷ lệ (%) |
| :---: | :--- | :---: | :--- | :--- | :---: |
| **1** | **Trần Huỳnh Tuấn Anh** | `2001230023` | Nhóm trưởng / Kiến trúc CSDL, Xác thực & Triển khai | - **Thiết kế** mô hình cơ sở dữ liệu quan hệ, tạo dữ liệu mẫu tiếng Việt và cấu hình cơ sở dữ liệu đám mây TiDB Cloud (SSL/TLS).<br>- **Quản lý** quy trình đăng nhập, đăng ký, đăng xuất, điều hướng theo vai trò và công tắc chế độ tài khoản dùng thử.<br>- **Kiểm soát** phân quyền truy cập theo vai trò (RBAC) và khóa phiên truy cập với tài khoản vi phạm.<br>- **Tích hợp** đăng nhập nhanh bằng tài khoản Google (OAuth 2.0).<br>- **Xây dựng** Cổng thông tin Độc giả (bài viết đã lưu, hồ sơ, đổi mật khẩu, phiếu hỗ trợ, đơn xin làm Tác giả).<br>- **Đóng gói** môi trường vận hành Docker và **triển khai** hệ thống lên nền tảng đám mây Render. | 25% |
| **2** | **Phạm Văn Tuấn** | `2001230854` | Phát triển Cổng tin tức Công khai & Giao diện người dùng | - **Thiết kế** hệ thống giao diện công khai đáp ứng đa thiết bị (Responsive) và các thành phần giao diện dùng chung.<br>- **Xây dựng** Trang chủ 6 phân khu (Tin nóng, Tiêu điểm, Mới nhất, Đọc nhiều, Đề xuất cho bạn, Quảng cáo).<br>- **Phát triển** Kho tin tức (tìm kiếm từ khóa, lọc chuyên mục/thẻ, sắp xếp) và trang Đọc bài viết chi tiết (đếm lượt xem chống lặp phiên, bài liên quan).<br>- **Cài đặt** thuật toán xếp hạng bài viết tự động theo mô hình Reddit Hot và Wilson Score (độ tin cậy 95%).<br>- **Xây dựng** chức năng bình luận nhiều cấp, lưu bài viết, theo dõi Tác giả/Chuyên mục qua email và hủy theo dõi nhanh.<br>- **Phát triển** trang Hồ sơ Tác giả, Giới thiệu, Chính sách bảo mật, Góp ý/Liên hệ, đăng ký bản tin và nguồn cấp RSS 2.0.<br>- **Lập trình** tiện ích phía trình duyệt: giao diện Sáng/Tối, thanh tiến độ đọc, mục lục tự động và đọc bài bằng giọng nói tiếng Việt. | 25% |
| **3** | **Trịnh Hoàng Thái** | `2001230873` | Phát triển Không gian Tác giả, Soạn thảo & Thống kê | - **Xây dựng** phân hệ tổng hợp số liệu và Bảng điều khiển Tác giả với 4 thẻ chỉ số, bộ lọc theo năm, Top 5 bài viết và 4 biểu đồ thống kê trực quan.<br>- **Quản lý** danh sách bài viết cá nhân (thống kê theo trạng thái, tìm kiếm, lọc đa tiêu chí, thao tác hàng loạt và xóa bài).<br>- **Xây dựng** chức năng Tạo mới và Chỉnh sửa bài viết tích hợp trình soạn thảo đa phương tiện (TinyMCE), kéo-thả ảnh bìa và tải ảnh trực tiếp vào nội dung.<br>- **Chuẩn hóa** quy trình kiểm tra dữ liệu đầu vào, tự động sinh đường dẫn thân thiện SEO không trùng lặp và kiểm soát bài viết mới phải chờ duyệt.<br>- **Kiểm soát** quyền sở hữu bài viết giữa các Tác giả và lọc mã độc bảo mật nội dung (chống tấn công XSS).<br>- **Quản lý** phản hồi bình luận trên bài viết cá nhân, kho bài viết đã lưu, hồ sơ Tác giả, đổi mật khẩu và phiếu hỗ trợ Tác giả. | 25% |
| **4** | **Võ Anh Kiệt** | `2001230348` | Phát triển Quản trị CMS, Cloud Storage, Email & Kiểm thử | - **Quản lý** Bảng điều khiển Quản trị tổng hợp số liệu toàn hệ thống và hàng đợi bài viết chờ duyệt.<br>- **Quản lý** quy trình kiểm duyệt bài viết toàn trang: duyệt xuất bản, từ chối kèm lý do, gắn cờ Tiêu điểm/Tin nóng và xử lý hàng loạt.<br>- **Quản lý** Chuyên mục và Thẻ từ khóa (chặn xóa chuyên mục đang có bài viết), Bình luận toàn trang, Hộp thư góp ý và Phân quyền/Khóa người dùng.<br>- **Quản lý** Cấu hình tòa soạn và chỉnh sửa nội dung các trang tĩnh ngay trong giao diện quản trị.<br>- **Chuyển đổi** toàn bộ hạ tầng lưu trữ hình ảnh và tệp đính kèm lên dịch vụ đám mây Supabase Storage chuẩn S3.<br>- **Triển khai** hệ thống gửi Email qua Gmail SMTP (thư phản hồi liên hệ và thông báo bài mới tự động cho người theo dõi).<br>- **Xây dựng** trọn bộ quy trình Quên mật khẩu và Đặt lại mật khẩu qua email có thời hạn bảo mật.<br>- **Kiểm thử** toàn diện hệ thống bằng bộ kiểm thử tự động, **chuẩn hóa** mã nguồn và **rà soát** tài liệu báo cáo. | 25% |
| **Tổng** | | | | **Hoàn thiện đầy đủ 4 phân hệ chức năng, lưu trữ đám mây, email tự động, triển khai và kiểm thử** | **100%** |

---

## 2. Bảng phân công nhiệm vụ chi tiết theo từng thành viên

### Thành viên 1: Trần Huỳnh Tuấn Anh (`2001230023`) — Kiến trúc CSDL, Xác thực, Cổng Độc giả & Triển khai (25%)

1. **Thiết kế** mô hình cơ sở dữ liệu quan hệ hoàn chỉnh cho toàn hệ thống tin tức (người dùng, vai trò, hồ sơ tác giả, bài viết, chuyên mục, thẻ, bình luận, lưu bài, theo dõi, phiếu hỗ trợ, quảng cáo và cấu hình) và **xây dựng** bộ dữ liệu mẫu tiếng Việt phục vụ trình diễn và kiểm thử.
2. **Cấu hình** kết nối cơ sở dữ liệu đám mây TiDB Cloud có bảo mật SSL/TLS cho môi trường vận hành và cơ chế chạy cơ sở dữ liệu cục bộ SQLite khi phát triển.
3. **Quản lý** quy trình đăng ký, đăng nhập và đăng xuất cho 3 nhóm tài khoản (Độc giả, Tác giả, Quản trị viên), kèm điều hướng tự động vào đúng khu vực làm việc theo vai trò.
4. **Kiểm soát** phân quyền truy cập theo vai trò (RBAC), chặn mọi truy cập trái phép vào khu vực Tác giả và Quản trị, đồng thời tự động ngắt phiên đăng nhập khi tài khoản bị khóa.
5. **Xây dựng** cơ chế bật/tắt thanh chuyển đổi nhanh tài khoản dùng thử theo cấu hình môi trường, tự động khóa hoàn toàn tính năng này khi đưa hệ thống ra vận hành thực tế.
6. **Tích hợp** chức năng đăng nhập bằng tài khoản Google (OAuth 2.0), tự động khởi tạo tài khoản mới hoặc liên kết vào tài khoản sẵn có theo địa chỉ email.
7. **Xây dựng** phân hệ Cổng thông tin Độc giả gồm 3 khu vực: quản lý danh sách bài viết đã lưu, quản lý phiếu hỗ trợ (tự sinh mã theo dõi riêng) và cập nhật thông tin cá nhân/ảnh đại diện/mật khẩu.
8. **Thiết kế** quy trình nộp đơn đăng ký trở thành Tác giả trực tiếp từ tài khoản Độc giả và theo dõi trạng thái xét duyệt hồ sơ.
9. **Đóng gói** môi trường chạy PHP 8.4 và máy chủ Web bằng Docker, viết kịch bản khởi động tự động nhận diện tên miền máy chủ và **cấu hình** triển khai lên nền tảng đám mây Render.

---

### Thành viên 2: Phạm Văn Tuấn (`2001230854`) — Cổng Tin tức Công khai, Xếp hạng, Theo dõi & Giao diện (25%)

1. **Thiết kế** giao diện cổng tin tức công khai đồng bộ, hiện đại, tương thích đa kích thước màn hình (Responsive) cùng các khối giao diện tái sử dụng xuyên suốt website.
2. **Xây dựng** Trang chủ báo điện tử với 6 phân khu rõ ràng: dải Tin nóng, khối Tin tiêu điểm, Tin mới nhất, Tin đọc nhiều nhất, Đề xuất cho bạn và khu vực Banner quảng cáo.
3. **Phát triển** trang Kho tin tức cho phép tìm kiếm theo từ khóa (tiêu đề, tóm tắt, nội dung), lọc theo chuyên mục, lọc theo thẻ từ khóa và sắp xếp theo Mới nhất, Nóng nhất hoặc Chất lượng nhất.
4. **Xây dựng** trang Đọc bài viết chi tiết: cơ chế đếm lượt xem chống tăng ảo trong cùng phiên truy cập, đồng bộ thời gian lưu hành của bài viết, hiển thị bài liên quan và nút chuyển bài trước/sau.
5. **Cài đặt** thuật toán xếp hạng bài viết tự động theo mô hình Reddit Hot Score (tổng hợp lượt xem, lượt lưu và bình luận theo độ suy giảm thời gian) và Wilson Score Lower Bound (độ tin cậy 95%), kết hợp suy luận chuyên mục ưa thích để đề xuất bài viết cho độc giả.
6. **Phát triển** các trang công khai mở rộng: Hồ sơ Tác giả, Giới thiệu tòa soạn, Chính sách bảo mật, Gửi góp ý/Liên hệ, hộp đăng ký bản tin cuối trang và nguồn cấp dữ liệu XML chuẩn RSS 2.0.
7. **Xây dựng** chức năng tương tác bạn đọc: đăng bình luận và trả lời bình luận nhiều cấp, lưu hoặc bỏ lưu bài viết, theo dõi Tác giả hoặc Chuyên mục qua email và hủy theo dõi nhanh bằng một lần nhấp.
8. **Lập trình** các tiện ích nâng cao trải nghiệm đọc trên trình duyệt: chuyển đổi chế độ Sáng/Tối (Dark Mode), thanh tiến độ cuộn trang, tự động trích xuất mục lục bài viết và đọc bài viết bằng giọng nói tiếng Việt.

---

### Thành viên 3: Trịnh Hoàng Thái (`2001230873`) — Không gian Tác giả, Soạn thảo, Thống kê & An toàn Nội dung (25%)

1. **Xây dựng** bộ tổng hợp số liệu hiệu suất cho Tác giả: tính toán 10 chỉ số trọng yếu (tổng lượt xem, lượt xem trong tháng, trung bình mỗi bài, lượt lưu, bình luận, số bài viết), chuỗi thống kê 12 tháng/nhiều năm và xếp hạng Top 5 bài viết nổi bật.
2. **Thiết kế** Bảng điều khiển Tác giả trực quan với 4 thẻ KPI, bộ lọc theo năm, bảng Top 5 bài viết, danh sách bình luận mới nhất và 4 biểu đồ tương tác (xu hướng lượt xem & bài viết theo tháng, cơ cấu chuyên mục, lượt lưu & bình luận, tăng trưởng qua các năm).
3. **Quản lý** danh sách bài viết cá nhân của Tác giả: thống kê số lượng theo từng trạng thái (đã xuất bản, chờ duyệt, bản nháp, bị từ chối), bộ lọc đa tiêu chí, tìm kiếm, thao tác hàng loạt và xóa bài viết.
4. **Xây dựng** màn hình Tạo mới và Chỉnh sửa bài viết tích hợp trình soạn thảo đa phương tiện TinyMCE 6 (tự động đồng bộ giao diện Sáng/Tối), xem trước ảnh bìa kéo-thả và tải ảnh trực tiếp vào nội dung bài viết.
5. **Chuẩn hóa** quy trình kiểm tra hợp lệ dữ liệu khi gửi bài (độ dài nội dung, dung lượng ảnh tối đa 4MB, liên kết video, chuyên mục, thẻ), tự động tạo đường dẫn thân thiện SEO (tiếng Việt không dấu, không trùng lặp) và ép bài viết mới của Tác giả phải qua khâu chờ duyệt trước khi xuất bản.
6. **Kiểm soát** quyền sở hữu bài viết (ngăn chặn Tác giả xem, sửa hoặc xóa bài của người khác) và lọc sạch mã độc HTML/JavaScript chống tấn công XSS nhưng vẫn bảo toàn định dạng hình ảnh, chú thích và bảng biểu.
7. **Quản lý** phản hồi độc giả trên các bài viết của chính Tác giả: xem danh sách và chi tiết bình luận, duyệt hiển thị hoặc ẩn bình luận, phản hồi trực tiếp và xóa bình luận vi phạm.
8. **Quản lý** các tiện ích cá nhân trong Không gian Tác giả: kho bài viết đã lưu, hồ sơ Tác giả và liên kết mạng xã hội, đổi mật khẩu và xử lý phiếu hỗ trợ (tạo mới, phản hồi kèm tệp đính kèm, đóng và xóa phiếu).

---

### Thành viên 4: Võ Anh Kiệt (`2001230348`) — Quản trị Tổng biên tập, Lưu trữ Đám mây, Email & Kiểm thử (25%)

1. **Quản lý** Bảng điều khiển Quản trị và Tổng biên tập: tổng hợp toàn cảnh số liệu vận hành, hàng đợi bài viết chờ duyệt và phân tách khu vực quản trị thành 5 phân hệ chức năng riêng biệt.
2. **Quản lý** quy trình kiểm duyệt toàn bộ bài viết trên hệ thống: duyệt xuất bản (ghi nhận thời điểm duyệt và cập nhật điểm xếp hạng), từ chối kèm lý do cụ thể gửi tác giả, gắn cờ Tin tiêu điểm/Tin nóng và xử lý hàng loạt nhiều bài viết.
3. **Quản lý** Chuyên mục và Thẻ từ khóa (tích hợp cơ chế khóa an toàn chặn xóa chuyên mục khi vẫn còn bài viết trực thuộc) và tự động làm mới bộ nhớ đệm thực đơn điều hướng khi có thay đổi.
4. **Quản lý** Bình luận toàn trang, Hộp thư góp ý từ độc giả (xem và đánh dấu đã xử lý) và Phân quyền/Trạng thái người dùng (nâng cấp quyền Tác giả kèm tự phê duyệt hồ sơ, khóa/mở tài khoản và chặn Quản trị viên tự hạ quyền hoặc tự khóa chính mình).
5. **Quản lý** Cấu hình tòa soạn (tên trang, mô tả, thông tin liên hệ, chân trang) và chỉnh sửa nội dung các trang tĩnh (Giới thiệu, Chính sách bảo mật) bằng trình soạn thảo trực quan.
6. **Chuyển đổi** toàn bộ hạ tầng lưu trữ tệp tải lên (ảnh bìa, ảnh chèn trong bài viết, ảnh đại diện, tệp đính kèm phiếu hỗ trợ) từ máy chủ cục bộ lên dịch vụ đám mây Supabase Storage chuẩn S3, tự động dọn dẹp tệp cũ khi thay mới hoặc xóa bài và giữ cơ chế dự phòng cục bộ khi phát triển.
7. **Triển khai** dịch vụ gửi Email giao dịch qua Gmail SMTP: gửi thư góp ý từ trang Liên hệ kèm địa chỉ hồi đáp của độc giả và tự động phát email thông báo bài viết mới tới toàn bộ người theo dõi Tác giả/Chuyên mục (có cơ chế chống gửi trùng lặp).
8. **Xây dựng** trọn bộ quy trình Quên mật khẩu và Đặt lại mật khẩu qua liên kết xác thực email có thời hạn hiệu lực 60 phút, kết hợp giới hạn tần suất yêu cầu để chống lạm dụng.
9. **Kiểm thử** toàn diện hệ thống bằng bộ kiểm thử tự động (15 kịch bản kiểm thử các luồng nghiệp vụ chính và phân quyền), **chuẩn hóa** định dạng mã nguồn theo chuẩn chung và **tổng hợp** rà soát báo cáo đồ án.

---

## 3. Bảng phân công hoàn thiện báo cáo, kiểm thử và thuyết trình

| STT | Họ và Tên | MSSV | Chương báo cáo phụ trách viết | Công việc kiểm thử & thuyết trình đảm nhận |
| :---: | :--- | :---: | :--- | :--- |
| **1** | **Trần Huỳnh Tuấn Anh** | `2001230023` | Tổng quan đề tài, Kiến trúc CSDL, Thiết kế hệ thống (ERD, RBAC) & Triển khai | - **Biên soạn** nội dung thiết kế CSDL, luồng xác thực, Google OAuth và quy trình đóng gói Docker/Render.<br>- **Kiểm thử** luồng đăng nhập, phân quyền trên môi trường mạng thực tế và **điều phối** buổi thuyết trình. |
| **2** | **Phạm Văn Tuấn** | `2001230854` | Phân hệ Tin tức Công khai, Giao diện & Thuật toán xếp hạng | - **Biên soạn** phần mô tả giao diện công khai, thuật toán Reddit Hot/Wilson Score và tiện ích bạn đọc.<br>- **Kiểm thử** hiển thị đa màn hình (Desktop/Mobile), Dark Mode và **trình bày** phần cổng tin tức công khai. |
| **3** | **Trịnh Hoàng Thái** | `2001230873` | Phân hệ Không gian Tác giả, Biểu đồ & Bảo mật nội dung | - **Biên soạn** phần quy trình xuất bản bài viết, trình soạn thảo TinyMCE, thống kê biểu đồ và lọc XSS.<br>- **Kiểm thử** luồng tạo/sửa bài viết, upload ảnh và **trình bày** phần phân hệ Tác giả. |
| **4** | **Võ Anh Kiệt** | `2001230348` | Phân hệ Quản trị Tổng biên tập, Lưu trữ Cloud, Email, Kiểm thử & Kết luận | - **Biên soạn** phần Quản trị CMS, lưu trữ Supabase S3, gửi Email SMTP, Quên mật khẩu và Kết luận.<br>- **Kiểm thử** tổng hợp toàn hệ thống (Functional & Security Testing), **hoàn thiện** định dạng báo cáo Word và **thiết kế** slide thuyết trình. |
