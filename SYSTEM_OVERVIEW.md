# Tài liệu Tổng quan Hệ thống — Huit News & Magazine Portal

Tài liệu này mô tả toàn bộ kiến trúc, công nghệ, mô hình dữ liệu, cơ chế phân quyền và hiện trạng các chức năng đã hoàn thiện của hệ thống báo điện tử **Huit — Cổng Tin Tức & Tạp Chí** (`Src/NewsWebsite`).

---

## 1. Giới thiệu chung

**Huit News Portal** là hệ thống báo điện tử & tạp chí đa vai trò được xây dựng trên nền tảng **Laravel 13**, kết nối cơ sở dữ liệu đám mây **TiDB Cloud (`NewsDB`)** qua TLS (có thể chạy fallback SQLite ở môi trường cục bộ). Hệ thống phân tách rõ ràng 4 không gian làm việc:

1. **Cổng tin tức công khai (Public News Portal):** Trang chủ biên tập, kho lưu trữ bài viết theo chuyên mục/thẻ/từ khóa, trang đọc bài chi tiết, trang hồ sơ tác giả, RSS Feed, giới thiệu, chính sách bảo mật và liên hệ tòa soạn.
2. **Cổng Độc giả (User Portal):** Quản lý hồ sơ cá nhân, "Rương bài đã lưu" (Bookmarks), danh sách theo dõi Tác giả / Chuyên mục qua email, phiếu hỗ trợ (Tickets) và đăng ký trở thành Tác giả.
3. **Không gian Tác giả (Author Studio):** Bảng điều khiển thống kê phân tích bằng biểu đồ, trình soạn thảo bài viết WYSIWYG (TinyMCE 6) có upload ảnh nội tuyến, quản lý bài viết theo trạng thái, quản lý bình luận bài viết của mình và phiếu hỗ trợ.
4. **Bảng điều khiển Quản trị (Admin Console):** Điều hành toàn hệ thống — duyệt/từ chối bài viết, gắn cờ nổi bật/tin nóng, quản lý chuyên mục & thẻ, kiểm duyệt bình luận, phân quyền & khóa/mở tài khoản, đọc hộp thư liên hệ và cấu hình CMS/trang tĩnh.

---

## 2. Công nghệ & Thư viện sử dụng

| Tầng hệ thống                | Công nghệ / Gói sử dụng        | Phiên bản / Chi tiết thực tế trong mã nguồn                                                                                                                     |
| :--------------------------- | :----------------------------- | :-------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Ngôn ngữ & Runtime**       | PHP                            | `^8.3` trong `composer.json` (Docker image `php:8.4-apache`)                                                                                                    |
| **Backend Framework**        | Laravel Framework              | `^13.17` (`laravel/framework`)                                                                                                                                  |
| **Xác thực mạng xã hội**     | Laravel Socialite              | `laravel/socialite` — hỗ trợ Google OAuth 2.0 (sẵn khung mở rộng Facebook)                                                                                      |
| **Cơ sở dữ liệu**            | TiDB Cloud (`NewsDB`) / SQLite | Tương thích MySQL qua TLS cổng `4000`, chứng chỉ CA `Cloude/TiDB CLoud/isrgrootx1.pem`                                                                          |
| **Giao diện (UI Framework)** | Blade Templates + Bootstrap    | Bootstrap `v5.1.3`, FontAwesome (`fontawesome-all.min.css`), CSS tùy biến `editorial.css`                                                                       |
| **Trình soạn thảo nội dung** | TinyMCE                        | `6.8.3` (CDN `jsdelivr`, skin `oxide` / `oxide-dark`, hỗ trợ upload ảnh & raw UTF-8)                                                                            |
| **Biểu đồ phân tích**        | Chart.js                       | `4.4.4` (CDN `jsdelivr` cho 4 biểu đồ trên Dashboard Tác giả)                                                                                                   |
| **Tương tác JS & Trợ năng**  | Vanilla JS (`huit-lite.js`)    | Dark/Light theme (`localStorage: huit_theme`), thanh tiến độ đọc, tự tạo Mục lục TOC, đọc bài bằng giọng nói Web Speech API (`speechSynthesis`, locale `vi-VN`) |
| **Gửi Email**                | Laravel Mail + Gmail SMTP      | `smtp.gmail.com:587` (`ContactFeedbackMail`, `NewArticlePublishedMail`)                                                                                         |
| **Tooling & Testing**        | PHPUnit, Pint, Vite            | PHPUnit `^12.5.12`, Laravel Pint `^1.27`, Vite `^8.0.0`, Tailwind CSS `^4.0.0` (trong `package.json`)                                                           |
| **Triển khai (Deploy)**      | Docker + Apache + Render       | `Dockerfile`, `docker/start.sh`, `render.yaml`                                                                                                                  |

---

## 3. Kiến trúc mã nguồn

```text
PHP-Project/
├── Dockerfile                          # Build container PHP 8.4 + Apache + Composer + chứng chỉ TiDB SSL
├── render.yaml                         # Cấu hình Web Service trên Render (plan free)
├── docker/start.sh                     # Script boot container: port, storage:link, cache config/route/view
├── Cloude/TiDB CLoud/isrgrootx1.pem    # Chứng chỉ CA kết nối TLS tới TiDB Cloud
└── Src/NewsWebsite/
    ├── app/
    │   ├── Enums/                      # UserRole, PostStatus
    │   ├── Http/
    │   │   ├── Controllers/            # 9 controllers xử lý Public, Auth, OAuth, Follow, User, Author, Admin
    │   │   ├── Middleware/             # RoleMiddleware (alias: 'role')
    │   │   └── Requests/               # SavePostRequest (validate & chuẩn hóa dữ liệu bài viết)
    │   ├── Mail/                       # ContactFeedbackMail, NewArticlePublishedMail
    │   ├── Models/                     # 19 Eloquent Models
    │   ├── Policies/                   # PostPolicy (quyền xem, sửa, xóa bài viết)
    │   ├── Providers/                  # AppServiceProvider (https prod, Bootstrap pagination, View Composer menu/settings)
    │   ├── Services/                   # RankingService, NotificationDispatchService, SiteSettingsService
    │   └── Support/                    # HtmlSanitizer (chống XSS), SlugGenerator (sinh slug tiếng Việt duy nhất)
    ├── config/
    │   ├── huit.php                    # Giới hạn hiển thị, tham số thuật toán ranking, cấu hình mặc định & demo
    │   ├── filesystems.php             # Disk local, public, s3
    │   └── services.php                # Cấu hình Google / Facebook OAuth
    ├── database/
    │   ├── migrations/                 # 7 file migration (hệ thống + 18+ bảng nghiệp vụ)
    │   └── seeders/DatabaseSeeder.php  # Dữ liệu mẫu: 3 vai trò, 3 ngôn ngữ, 11 chuyên mục, 10 thẻ, bài viết tiếng Việt
    ├── public/assets/                  # Bootstrap 5.1.3, FontAwesome, editorial.css, huit-lite.js, ảnh mặc định
    ├── resources/views/
    │   ├── auth/                       # user-login, portal-login, register
    │   ├── components/                 # google-auth-button, follow-form, mc-icon
    │   ├── emails/                     # contact-feedback, new-article
    │   ├── layouts/                    # public.blade.php, portal.blade.php
    │   ├── portal/                     # user/, author/, admin/
    │   └── public/                     # index, blogs, blog-details, author, about, contact, privacy-policy, rss, partials/sidebar
    ├── routes/web.php                  # Toàn bộ định tuyến web
    └── tests/Feature/HuitNewsPortalTest.php
```

### Luồng kiến trúc tổng quát

```mermaid
flowchart TD
    Client["Trình duyệt (Độc giả / Tác giả / Quản trị)"] --> Routes["routes/web.php + Throttle + RoleMiddleware"]
    Routes --> PublicCtrl["PublicNewsController / SubscriptionController"]
    Routes --> AuthCtrl["AuthController / SocialAuthController (Google OAuth)"]
    Routes --> PortalCtrl["UserPortal / AuthorPortal / AuthorWorkspace / AdminPortal"]

    PortalCtrl --> Policy["PostPolicy + SavePostRequest + HtmlSanitizer"]
    PublicCtrl --> Services["RankingService / SiteSettingsService"]
    PortalCtrl --> Services
    PortalCtrl --> MailSvc["NotificationDispatchService"]
    MailSvc --> SMTP["Gmail SMTP (ContactFeedbackMail / NewArticlePublishedMail)"]

    PublicCtrl --> DB["TiDB Cloud (NewsDB) / SQLite"]
    AuthCtrl --> DB
    PortalCtrl --> DB
```

---

## 4. Hệ thống Cơ sở dữ liệu (Database Schema)

Toàn bộ lược đồ được quản lý qua Laravel Migrations trong `Src/NewsWebsite/database/migrations/`:

### Nhóm 1: Định danh, Phân quyền & Liên kết OAuth

- **`roles`**: `id`, `name` (`admin`, `author`, `user`), `display_name`, `permissions` (JSON/longText).
- **`users`**: `id`, `role_id`, `name`, `username` (unique), `email` (unique), `password` (**nullable** để hỗ trợ tài khoản chỉ dùng OAuth), `phone`, `avatar`, `bio`, `status` (`active`, `pending`, `banned`), `email_verified_at`.
- **`social_accounts`**: `user_id`, `provider` (`google`, `facebook`), `provider_id`, `provider_email`, `provider_avatar`, `token`, `refresh_token` (ràng buộc unique theo `provider + provider_id`, chuẩn mở rộng đa nhà cung cấp không làm phình bảng `users`).
- **`author_profiles`**: Hồ sơ mở rộng 1:1 với `users` (`designation`, `about`, `facebook`, `twitter`, `linkedin`, `instagram`, `is_approved`).
- **`sessions` & `password_reset_tokens`**: Lưu phiên đăng nhập và token đặt lại mật khẩu.

### Nhóm 2: Nội dung báo chí & Phân loại

- **`languages`**: Đa ngôn ngữ & hỗ trợ hướng đọc `ltr` / `rtl` (`vi` mặc định, `en`, `ar`).
- **`categories`**: Danh mục phân cấp (`parent_id`), thứ tự hiển thị (`order`), cờ `show_on_menu`, `show_on_home`, `status`, SEO metadata.
- **`tags`** & **`post_tag`**: Gắn nhiều thẻ chủ đề cho mỗi bài viết.
- **`posts`**:
  - Nội dung: `post_type` (`article`, `video`, `audio`), `title`, `slug`, `summary`, `content`, `image`, `video_type`, `video_url`.
  - Quy trình & Vòng đời: `status` (`draft`, `pending`, `published`, `rejected`), `approved_at`, `notified_at`, `lifetime_minutes` (lưu bền vững trong DB), `rejection_reason`, `published_at`.
  - Cờ hiển thị & Chỉ số xếp hạng: `views_count`, `hot_score` (indexed), `quality_score` (indexed), `is_featured`, `is_breaking`, `is_slider`, `is_recommended`.
  - SEO: `meta_title`, `meta_description`, `meta_keywords`.
  - Index tối ưu feed trang chủ: `idx_posts_feed (status, language_id, published_at)`.
- **`media`**: Quản lý metadata tệp tải lên (`user_id`, `file_name`, `file_path`, `file_size`, `file_type`, `mime_type`, `alt_text`).

### Nhóm 3: Tương tác độc giả & Thông báo

- **`comments`**: Bình luận phân cấp (`parent_id` hỗ trợ trả lời lồng nhau) với trạng thái `approved`, `pending`, `rejected`.
- **`bookmarks`**: Lưu bài viết yêu thích (unique theo `user_id + post_id`).
- **`subscriptions`**: Theo dõi đa hình (`followable_type` trỏ `User` hoặc `Category`, `followable_id`, `email`, `user_id`, `unsubscribe_token`, `is_active`) phục vụ gửi email tự động khi có bài mới.
- **`newsletters`**: Danh sách đăng ký nhận bản tin tại footer (`email`, `token`, `status`).
- **`contact_messages`**: Góp ý gửi từ trang `/contact` (`user_id` nullable nếu đang đăng nhập, `name`, `email`, `subject`, `message`, `is_read`).

### Nhóm 4: Hỗ trợ & Quản trị CMS

- **`tickets`** & **`ticket_replies`**: Hệ thống phiếu hỗ trợ giữa Độc giả/Tác giả với ban quản trị (`ticket_code`, `priority`, `status`, `file_attachment`).
- **`custom_pages`**: Nội dung trang tĩnh quản trị qua TinyMCE (`about`, `privacy-policy`).
- **`advertisements`**: Quản lý banner quảng cáo theo `slot_key`.
- **`settings`**: Cấu hình dạng Key–Value (`site_name`, `site_tagline`, `contact_email`, `contact_phone`, `contact_address`, `footer_description`, `newsletter_*`...).

---

## 5. Hệ thống Phân quyền & Bảo mật (RBAC)

### 5.1. Ma trận phân quyền theo 4 nhóm đối tượng

| Chức năng / Khu vực                                                |   Khách (Guest)   |  Độc giả (`user`)   |            Tác giả (`author`)            |  Quản trị viên (`admin`)  |
| :----------------------------------------------------------------- | :---------------: | :-----------------: | :--------------------------------------: | :-----------------------: |
| Đọc tin, tìm kiếm, lọc chuyên mục/thẻ, RSS                         |        ✅         |         ✅          |                    ✅                    |            ✅             |
| Theo dõi Tác giả / Chuyên mục qua email                            | ✅ _(nhập email)_ |   ✅ _(1-click)_    |              ✅ _(1-click)_              |      ✅ _(1-click)_       |
| Gửi liên hệ tòa soạn (`/contact`)                                  |        ✅         | ✅ _(tự điền user)_ |                    ✅                    |            ✅             |
| Đăng nhập thường & Đăng nhập Google OAuth                          |        ✅         |         ✅          |                    ✅                    |            ✅             |
| Bình luận bài viết & Lưu bài (Bookmark)                            |        ❌         |         ✅          |                    ✅                    |            ✅             |
| Đổi mật khẩu, sửa hồ sơ, gửi Ticket, xin làm Tác giả               |        ❌         |   ✅ (`/user/*`)    |                    ✅                    |            ✅             |
| Dashboard phân tích 4 biểu đồ Chart.js                             |        ❌         |         ❌          |         ✅ (`/author/dashboard`)         |            ✅             |
| Tạo/sửa/xóa bài viết của **chính mình** & upload ảnh TinyMCE       |        ❌         |         ❌          | ✅ _(bài mới chỉ vào `pending`/`draft`)_ |            ✅             |
| Tự xuất bản bài trực tiếp (`published`), gắn `featured`/`breaking` |        ❌         |         ❌          |                    ❌                    |            ✅             |
| Sửa/xóa/duyệt bài viết của **tác giả khác**                        |        ❌         |         ❌          |                    ❌                    |    ✅ (`/admin/posts`)    |
| Quản lý bình luận trên bài của **chính mình**                      |        ❌         |         ❌          |                    ✅                    |            ✅             |
| Quản lý toàn bộ Chuyên mục, Thẻ, Bình luận hệ thống                |        ❌         |         ❌          |                    ❌                    |  ✅ (`/admin/dashboard`)  |
| Phân quyền Role & Khóa/Mở (`banned`) tài khoản User                |        ❌         |         ❌          |                    ❌                    | ✅ _(không tự khóa mình)_ |
| Đọc hộp thư Liên hệ, sửa Cài đặt CMS & Trang tĩnh                  |        ❌         |         ❌          |                    ❌                    |            ✅             |

### 5.2. Cơ chế thực thi bảo mật trong code

- **Route Middleware (`RoleMiddleware`):**
  - Chặn người dùng chưa đăng nhập, tự động **đăng xuất & hủy session** ngay nếu tài khoản có `status === 'banned'`.
  - Đường dẫn `/author/*` yêu cầu `role:author,admin`; đường dẫn `/admin/*` yêu cầu `role:admin`.
- **Resource Authorization (`PostPolicy`):**
  - `view`: Chỉ cho phép công khai bài có `status === 'published'`; bài `draft` / `pending` / `rejected` chỉ chính tác giả sở hữu hoặc `admin` mới xem được (người khác nhận `404`).
  - `update` / `delete`: Chỉ chính chủ bài viết (`$post->user_id === $user->id`) hoặc `admin`.
- **Chống leo thang trạng thái xuất bản:** Trong `AuthorPortalController::persistPost()`, nếu người gửi không phải `admin` mà gửi trạng thái `published` cho bài mới/chờ duyệt, hệ thống tự ép về `pending` để chờ tổng biên tập duyệt.
- **Chống XSS (`App\Support\HtmlSanitizer`):** HTML từ TinyMCE đi qua bộ lọc `DOMDocument` — chỉ giữ các thẻ định dạng bài báo hợp lệ (bao gồm `<figure>`, `<figcaption>`, `<img>`, `<table>`, `<code>`), loại bỏ hoàn toàn `<script>`, `<iframe>`, `<style>`, `<form>`, `<svg>` cùng thuộc tính sự kiện nguy hiểm.
- **Rate Limiting (`throttle:*`):** Áp dụng giới hạn tần suất trên đăng nhập (`10/phút`), đăng ký (`5/phút`), OAuth (`15/phút`), liên hệ & newsletter (`5/phút`), bình luận (`10/phút`), theo dõi (`20/phút`), upload ảnh (`20/phút`), bookmark (`30/phút`).
- **Thanh Demo Switch (`AuthController::isDemoEnabled()`):** Tự động **ẩn và trả 404** khi `APP_ENV` không phải `local`/`testing` và `APP_DEBUG=false`.

---

## 6. Các phân hệ & Tính năng đã hoàn thiện

### 6.1. Giao diện công khai & Trải nghiệm đọc (`PublicNewsController`)

- **Trang chủ & Kho tin (`/`, `/blogs`):** Phân tách thanh menu điều hướng trang chính (`Tất cả tin`, `Tòa soạn`, `Liên hệ`) ở Masthead và thanh chuyên mục ở dải menu riêng; hỗ trợ tìm kiếm từ khóa, lọc theo chuyên mục/thẻ, sắp xếp theo **Mới nhất**, **Nóng nhất (`?sort=hot`)**, **Chất lượng nhất (`?sort=best`)**.
- **Chi tiết bài viết (`/blog/{slug}`):**
  - Tự động sinh **Mục lục (TOC)** từ các tiêu đề `h2`, `h3`.
  - Thanh tiến độ cuộn trang, nút **Nghe bài viết** tiếng Việt (Web Speech API), nút **Lưu bài**, nút **Theo dõi Tác giả** và **Theo dõi Chuyên mục**.
  - Hiển thị thời gian tồn tại bài viết (`lifetime_minutes` được tính từ `approved_at` và đồng bộ xuống CSDL).
  - Tăng lượt xem chống lặp trong phiên (`session('viewed_posts')`) và cập nhật lại điểm xếp hạng bài viết.
  - Bình luận phân cấp (trả lời lồng nhau).
- **RSS Feed (`/rss.xml`):** Xuất nguồn cấp dữ liệu XML chuẩn RSS cho 20 bài viết mới nhất.
- **Chế độ Sáng / Tối:** Nút chuyển đổi giao diện Light/Dark đồng bộ cả trang công khai, portal quản trị và skin của TinyMCE 6.

### 6.2. Thuật toán xếp hạng bài viết (`App\Services\RankingService`)

Hệ thống tính toán và lưu trữ 2 chỉ số trên bảng `posts`:

1. **Reddit Hot Score (`hot_score`):**
   - Tín hiệu tương tác: `views × 1 + bookmarks × 15 + approved_comments × 10`.
   - Tính theo logarit cơ số 10 kết hợp suy giảm theo thời gian (`reddit_decay_seconds = 45000`, mốc `1134028003`).
   - Phục vụ mục _Tin nóng_, `/blogs?sort=hot` và xếp hạng độ nóng theo thời gian.
2. **Wilson Score Lower Bound (`quality_score`):**
   - Tính cận dưới khoảng tin cậy **95%** (`z = 1.96`) nhằm tránh tình trạng bài có rất ít lượt xem nhưng tỷ lệ tương tác ảo cao đứng đầu bảng.
   - Phục vụ mục _Đề xuất cho bạn_ (ưu tiên thêm chuyên mục người dùng hay đọc/lưu), _Bài viết liên quan_ và `/blogs?sort=best`.

### 6.3. Xác thực Google OAuth & Thông báo Email

- **Google OAuth (`SocialAuthController`):**
  - Luồng `/auth/google/redirect` → `/auth/google/callback`.
  - Nếu email đã tồn tại trong `users`, tự động liên kết vào `social_accounts` mà giữ nguyên vai trò và mật khẩu cũ; nếu là người dùng mới, tự tạo tài khoản Độc giả (`password = null`, `email_verified_at = now()`).
- **Phản hồi Tòa soạn 2 kênh (`/contact`):**
  - Lưu vào bảng `contact_messages` để Admin xem trong Web Console, đồng thời gọi `NotificationDispatchService::sendContactFeedback()` gửi email trực tiếp về địa chỉ `contact_email` cấu hình trong hệ thống.
- **Theo dõi Tác giả / Chuyên mục (`SubscriptionController` + `NotificationDispatchService`):**
  - Độc giả bấm theo dõi Tác giả hoặc Chuyên mục ở trang bài viết/chuyên mục/hồ sơ tác giả.
  - Ngay khi bài viết được **xuất bản lần đầu** (cả khi Admin tạo xuất bản ngay hoặc duyệt bài `pending` → `published`, đánh dấu bằng `notified_at` để không gửi trùng), hệ thống gửi email `NewArticlePublishedMail` kèm nút hủy theo dõi 1-click (`/unsubscribe/{token}`).

### 6.4. Không gian Tác giả & Soạn thảo (`AuthorPortalController`, `AuthorWorkspaceController`)

- **Dashboard phân tích (`author/dashboard`):**
  - 4 thẻ KPI: Tổng lượt xem, Lượt yêu thích & Lưu, Bình luận từ độc giả, Bài đăng theo năm (có bộ lọc `?year=...`).
  - 4 biểu đồ **Chart.js**: Lượt xem & Bài đăng theo 12 tháng, Cơ cấu lượt xem theo chuyên mục (Doughnut), Tương tác Lưu & Bình luận theo tháng, Xu hướng tăng trưởng qua các năm.
  - Bảng Top 5 bài viết kèm huy hiệu điểm **Hot** và **Wilson (%)**, danh sách phản hồi mới nhất.
- **Trình soạn thảo TinyMCE 6 (`author/create-post`):**
  - Tự động sinh slug tiếng Việt không dấu, kéo-thả ảnh bìa xem trước, upload ảnh trực tiếp trong nội dung qua `POST /author/media/upload`, lưu & tạo mới hoặc gửi duyệt.

### 6.5. Kiểm thử tự động (`PHPUnit`)

Bộ test nằm tại `Src/NewsWebsite/tests/Feature/HuitNewsPortalTest.php` gồm **11 feature tests** (cùng 2 test mặc định thành 13 test case) bao phủ:

- Hiển thị trang chủ, lọc/tìm kiếm `/blogs`, chi tiết bài viết, hồ sơ tác giả.
- Đăng ký, đăng nhập, phân quyền RBAC giữa User / Author / Admin.
- Quy trình gửi bài của Author → Admin duyệt/từ chối.
- Bình luận, Bookmark, Contact Form, Newsletter.
- Quản trị Chuyên mục, Thẻ, Bình luận, phân quyền User & chặn tự khóa Admin.
- Bảo mật XSS (`HtmlSanitizer`), upload ảnh nội tuyến TinyMCE, thuật toán Reddit Hot & Wilson Score.
- Google OAuth (`social_accounts`), email góp ý tòa soạn, theo dõi Tác giả/Chuyên mục & hủy theo dõi.

---

## 7. Hạ tầng Production & Các tính năng mở rộng đã hoàn thiện

1. **Lưu trữ tệp đa phương tiện trên Cloud (Supabase Storage — S3 Compatible):**
   - Tích hợp driver `league/flysystem-aws-s3-v3` và lớp chuẩn hóa `App\Support\MediaStorage` (`FILESYSTEM_DISK=s3`) kết nối tới bucket công khai `news-media` trên Supabase Storage.
   - Toàn bộ ảnh bìa bài viết (`uploads/posts`), ảnh chèn nội tuyến TinyMCE (`uploads/posts/content`), ảnh đại diện (`uploads/avatars`) và tệp đính kèm phiếu hỗ trợ (`uploads/tickets`) được lưu trữ bền vững trực tiếp trên Cloud (vẫn giữ cơ chế fallback `public` disk ở môi trường local), khắc phục hoàn toàn rủi ro mất dữ liệu đĩa cục bộ khi container Render Free khởi động lại.
2. **Khôi phục mật khẩu qua Email (`ForgotPasswordController` & `ResetPasswordMail`):**
   - Bổ sung đầy đủ quy trình `/forgot-password` → gửi email HTML tiếng Việt qua Gmail SMTP kèm mã token bảo mật (lưu dạng hash trong bảng `password_reset_tokens`, giới hạn tần suất `throttle:5,1`, hết hạn sau 60 phút) → `/reset-password/{token}` cập nhật mật khẩu mới cho cả Độc giả, Tác giả và Quản trị viên.
3. **Cấu hình & Lưu ý triển khai Production trên Render (`render.yaml`):**
   - File `.env` được loại khỏi Git; các biến môi trường chuẩn và nhóm cấu hình `FILESYSTEM_DISK=s3` của Supabase Storage đã được khai báo sẵn trong `render.yaml`.
   - Khi triển khai thực tế trên Render Dashboard, cần điền đầy đủ các biến bí mật (`sync: false`: `APP_KEY`, `DB_PASSWORD`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, bộ `MAIL_*` và `GOOGLE_*`), thêm URL callback thực tế của Render (`https://<domain-render>/auth/google/callback`) vào **Authorized redirect URIs** trên Google Cloud Console, đồng thời cập nhật `contact_email` trong Admin CMS sang email tòa soạn thực tế.
