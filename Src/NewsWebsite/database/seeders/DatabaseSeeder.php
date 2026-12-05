<?php

namespace Database\Seeders;

use App\Models\Advertisement;
use App\Models\AuthorProfile;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\CustomPage;
use App\Models\Language;
use App\Models\Newsletter;
use App\Models\Post;
use App\Models\PostVote;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Tag;
use App\Models\User;
use App\Services\RankingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the Huit News & Magazine application database (Vietnamese).
     */
    public function run(): void
    {
        // 1. Vai trò (Roles)
        $adminRole = Role::updateOrCreate(
            ['id' => 1],
            ['name' => 'admin', 'display_name' => 'Quản trị viên', 'permissions' => ['*']]
        );
        $authorRole = Role::updateOrCreate(
            ['id' => 2],
            ['name' => 'author', 'display_name' => 'Tác giả / Biên tập viên', 'permissions' => ['posts.create', 'posts.edit', 'posts.delete', 'comments.view']]
        );
        $userRole = Role::updateOrCreate(
            ['id' => 3],
            ['name' => 'user', 'display_name' => 'Độc giả', 'permissions' => ['comments.create', 'bookmarks.manage']]
        );

        // 2. Ngôn ngữ (Languages - Tiếng Việt mặc định)
        Language::updateOrCreate(
            ['code' => 'en'],
            ['name' => 'Tiếng Anh', 'direction' => 'ltr', 'is_default' => false, 'status' => true]
        );
        Language::updateOrCreate(
            ['code' => 'ar'],
            ['name' => 'Tiếng Ả Rập', 'direction' => 'rtl', 'is_default' => false, 'status' => false]
        );
        $vi = Language::updateOrCreate(
            ['code' => 'vi'],
            ['name' => 'Tiếng Việt', 'direction' => 'ltr', 'is_default' => true, 'status' => true]
        );

        // 3. Tài khoản & Hồ sơ tác giả
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Nguyễn Minh Khôi (Tổng biên tập)',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'phone' => '+84 901 234 567',
                'avatar' => 'assets/img/avatar-admin.jpg',
                'bio' => 'Tổng biên tập & Kiến trúc sư hệ thống tại Huit. Phụ trách chất lượng nội dung, quy trình xuất bản mã nguồn mở và báo chí số.',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        AuthorProfile::updateOrCreate(
            ['user_id' => $admin->id],
            [
                'designation' => 'Tổng biên tập & Kiến trúc sư hệ thống',
                'about' => $admin->bio,
                'facebook' => 'https://www.facebook.com/',
                'twitter' => 'https://www.x.com/',
                'linkedin' => 'https://www.linkedin.com/',
                'instagram' => 'https://www.instagram.com/',
                'is_approved' => true,
            ]
        );

        $author = User::updateOrCreate(
            ['email' => 'author@gmail.com'],
            [
                'role_id' => $authorRole->id,
                'name' => 'Trần Thảo Linh',
                'username' => 'sarah-jenkins',
                'password' => Hash::make('password'),
                'phone' => '+84 908 765 432',
                'avatar' => 'assets/img/avatar-author.jpg',
                'bio' => 'Phóng viên cao cấp mảng Công nghệ & Mã nguồn mở, chuyên sâu về kỹ thuật web, cơ sở dữ liệu đám mây và an ninh mạng.',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        AuthorProfile::updateOrCreate(
            ['user_id' => $author->id],
            [
                'designation' => 'Phóng viên Công nghệ cao cấp',
                'about' => $author->bio,
                'facebook' => 'https://www.facebook.com/',
                'twitter' => 'https://www.x.com/',
                'linkedin' => 'https://www.linkedin.com/',
                'instagram' => 'https://www.instagram.com/',
                'is_approved' => true,
            ]
        );

        $author2 = User::updateOrCreate(
            ['username' => 'david-tran'],
            [
                'role_id' => $authorRole->id,
                'name' => 'Lê Hoàng Nam',
                'email' => 'david.tran@huit.dev',
                'password' => Hash::make('password'),
                'phone' => '+84 912 345 678',
                'avatar' => 'assets/img/avatar-author2.jpg',
                'bio' => 'Biên tập viên mảng Văn hóa số, Khoa học & Phân tích thị trường công nghệ với hơn 8 năm kinh nghiệm.',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        AuthorProfile::updateOrCreate(
            ['user_id' => $author2->id],
            [
                'designation' => 'Biên tập viên Khoa học & Thị trường',
                'about' => $author2->bio,
                'facebook' => 'https://www.facebook.com/',
                'twitter' => 'https://www.x.com/',
                'linkedin' => 'https://www.linkedin.com/',
                'instagram' => 'https://www.instagram.com/',
                'is_approved' => true,
            ]
        );

        $reader = User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'role_id' => $userRole->id,
                'name' => 'Phạm Minh Tuấn (Độc giả)',
                'username' => 'minh-tuan',
                'password' => Hash::make('password'),
                'phone' => '+84 987 654 321',
                'avatar' => 'assets/img/avatar-user.jpg',
                'bio' => 'Độc giả yêu thích công nghệ, phần mềm nguồn mở và các bài phân tích chuyên sâu.',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 4. Chuyên mục (Categories) chuẩn báo điện tử
        $categoriesData = [
            ['name' => 'Công nghệ', 'slug' => 'technology', 'order' => 1, 'description' => 'Kỹ thuật phần mềm, trí tuệ nhân tạo, hệ sinh thái nguồn mở và hạ tầng đám mây.'],
            ['name' => 'Kinh doanh', 'slug' => 'business', 'order' => 2, 'description' => 'Kinh tế số, khởi nghiệp công nghệ, thanh toán điện tử và chiến lược doanh nghiệp.'],
            ['name' => 'Khoa học', 'slug' => 'science', 'order' => 3, 'description' => 'Khám phá khoa học, năng lượng sạch, vật liệu mới và nghiên cứu liên ngành.'],
            ['name' => 'Giáo dục', 'slug' => 'education', 'order' => 4, 'description' => 'Đào tạo đại học, kỹ năng lập trình, chuyển đổi số trường học và học liệu mở.'],
            ['name' => 'An ninh mạng', 'slug' => 'cybersecurity', 'order' => 5, 'description' => 'Bảo mật thông tin, phòng chống tấn công mạng và an toàn dữ liệu cá nhân.'],
            ['name' => 'Đời sống số', 'slug' => 'digital-life', 'order' => 6, 'description' => 'Thiết bị cá nhân, làm việc từ xa, thói quen số và văn hóa internet hiện đại.'],
            ['name' => 'Phân tích', 'slug' => 'insights', 'order' => 7, 'description' => 'Phân tích kỹ thuật chuyên sâu, kiến trúc hệ thống và đánh giá hiệu năng.'],
            ['name' => 'Cộng đồng', 'slug' => 'community', 'order' => 8, 'description' => 'Cộng đồng lập trình viên, hội thảo nguồn mở và hợp tác phát triển.'],
            ['name' => 'Góc nhìn', 'slug' => 'opinion', 'order' => 9, 'description' => 'Quan điểm biên tập, bài bình luận chuyên môn và kinh nghiệm thực chiến.'],
            ['name' => 'Xu hướng', 'slug' => 'trending', 'order' => 10, 'description' => 'Các chuyển động công nghệ đáng chú ý và chủ đề thu hút bạn đọc.'],
            ['name' => 'Tiêu điểm', 'slug' => 'featured', 'order' => 11, 'description' => 'Những tuyến bài chuyên đề và phóng sự nổi bật từ ban biên tập.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'language_id' => $vi->id,
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'order' => $cat['order'],
                    'show_on_menu' => true,
                    'show_on_home' => true,
                    'status' => true,
                    'meta_title' => $cat['name'].' | Tạp chí Huit',
                    'meta_description' => $cat['description'],
                ]
            );
        }

        // 5. Thẻ (Tags)
        $tagsData = [
            'open-source' => 'Mã nguồn mở',
            'laravel' => 'Laravel',
            'cloud-database' => 'CSDL Đám mây',
            'cybersecurity' => 'An ninh mạng',
            'web-accessibility' => 'Trải nghiệm Web',
            'artificial-intelligence' => 'Trí tuệ nhân tạo',
            'ui-ux-design' => 'Thiết kế UI/UX',
            'devops' => 'DevOps',
            'fintech' => 'Công nghệ tài chính',
            'science' => 'Khoa học',
        ];
        $tags = [];
        foreach ($tagsData as $slug => $tagName) {
            $tags[$slug] = Tag::updateOrCreate(
                ['slug' => $slug],
                ['language_id' => $vi->id, 'name' => $tagName]
            );
        }

        // 6. Bài viết (9 bài mẫu với ảnh thật đã kiểm chứng)
        $postsData = [
            [
                'title' => 'Hướng dẫn từng bước xây dựng giao diện web hiện đại và thân thiện người dùng',
                'slug' => 'a-step-by-step-guide-to-building-accessible-carousels',
                'category' => 'technology',
                'user_id' => $author->id,
                'image' => 'assets/img/post-1-web-ui.jpg',
                'views_count' => 1420,
                'is_featured' => true,
                'is_breaking' => true,
                'is_slider' => true,
                'is_recommended' => true,
                'status' => 'published',
                'published_at' => now()->subDays(1),
                'tags' => ['web-accessibility', 'ui-ux-design', 'open-source'],
                'summary' => 'Tìm hiểu cách thiết kế các thành phần giao diện tuân thủ chuẩn WAI-ARIA, phản hồi nhanh, hỗ trợ bàn phím và hiển thị mượt mà trên mọi thiết bị.',
                'content' => '<h2>Vì sao khả năng tiếp cận (Accessibility) quan trọng trong báo điện tử</h2><p>Các cổng thông tin hiện đại phục vụ hàng triệu độc giả trên nhiều thiết bị và công cụ hỗ trợ khác nhau. Việc thiết kế thanh điều hướng, bố cục bài viết và thành phần tương tác chuẩn mực giúp mọi người đọc tiếp cận tin tức thuận tiện nhất.</p><h3>1. Cấu trúc HTML ngữ nghĩa</h3><p>Luôn ưu tiên các thẻ chuẩn như <code>&lt;article&gt;</code>, <code>&lt;nav&gt;</code> và <code>&lt;section&gt;</code>. Phân cấp tiêu đề rõ ràng từ <code>h1</code> đến <code>h3</code> giúp tự động tạo mục lục chính xác và hỗ trợ trình đọc màn hình.</p><blockquote><p>"Khả năng tiếp cận không phải phần làm thêm ở phút cuối — đó là nền tảng của kỹ thuật phần mềm chất lượng cao."</p></blockquote><h3>2. Điều hướng bằng bàn phím và tương phản</h3><p>Các nút bấm và form nhập liệu cần hiển thị viền focus rõ ràng và đảm bảo độ tương phản tốt cả ở chế độ sáng lẫn tối.</p>',
            ],
            [
                'title' => 'Mở rộng cơ sở dữ liệu SQL phân tán với TiDB Cloud và Laravel 13 cho làm việc nhóm',
                'slug' => 'scaling-distributed-sql-with-tidb-cloud-and-laravel',
                'category' => 'insights',
                'user_id' => $admin->id,
                'image' => 'assets/img/post-2-cloud-server.jpg',
                'views_count' => 980,
                'is_featured' => true,
                'is_breaking' => true,
                'is_slider' => true,
                'is_recommended' => true,
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'tags' => ['laravel', 'cloud-database', 'devops'],
                'summary' => 'Cách cơ sở dữ liệu đám mây tương thích MySQL giúp các nhóm kỹ thuật làm việc đồng bộ trên cùng dữ liệu thời gian thực qua kết nối TLS an toàn.',
                'content' => '<h2>Hợp tác phát triển trên một nguồn dữ liệu thống nhất</h2><p>Khi nhiều thành viên cùng phát triển các phân hệ Xác thực, Trang tin công khai, Góc Tác giả và Quản trị, việc lệch dữ liệu cục bộ thường gây mất thời gian kiểm thử.</p><h3>Bảo mật TLS &amp; Chứng chỉ CA</h3><p>Kết nối Laravel tới TiDB Cloud qua cổng 4000 với chứng chỉ SSL/TLS giúp mã hóa toàn bộ lưu lượng truy vấn mà vẫn giữ nguyên sự tiện lợi của Eloquent ORM.</p><h3>Đánh chỉ mục cho luồng tin tức tải cao</h3><p>Chỉ mục kết hợp trên <code>(status, language_id, published_at)</code> giúp truy vấn trang chủ phản hồi chỉ trong vài mili-giây.</p>',
            ],
            [
                'title' => 'Xây dựng chiến lược an ninh mạng vững chắc cho tòa soạn số hiện đại',
                'slug' => 'the-building-your-security-strategy',
                'category' => 'trending',
                'user_id' => $author->id,
                'image' => 'assets/img/post-3-cybersecurity.jpg',
                'views_count' => 865,
                'is_featured' => true,
                'is_breaking' => false,
                'is_slider' => true,
                'is_recommended' => true,
                'status' => 'published',
                'published_at' => now()->subDays(3),
                'tags' => ['cybersecurity', 'open-source', 'devops'],
                'summary' => 'Từ kiểm soát phân quyền RBAC, bảo vệ CSRF, lọc XSS nội dung bài viết đến quản lý bí mật trong kho mã nguồn Git.',
                'content' => '<h2>Nguyên tắc Zero-Trust cho hệ thống xuất bản</h2><p>Nền tảng báo chí kết nối đồng thời độc giả công khai, cộng tác viên bên ngoài và quản trị viên. Do đó phân quyền chặt chẽ qua middleware và làm sạch HTML đầu vào là lớp phòng vệ bắt buộc.</p><h3>Bảo vệ thông tin nhạy cảm trên Git</h3><p>Không bao giờ đưa mật khẩu cơ sở dữ liệu hay khóa <code>APP_KEY</code> lên Git; luôn quản lý qua biến môi trường <code>.env</code> và danh sách loại trừ <code>.gitignore</code>.</p>',
            ],
            [
                'title' => 'Các mô hình AI mã nguồn mở đang thay đổi quy trình kiểm chứng tin tức thời gian thực',
                'slug' => 'open-source-ai-models-transforming-editorial-fact-checking',
                'category' => 'featured',
                'user_id' => $author2->id,
                'image' => 'assets/img/post-4-ai-tech.jpg',
                'views_count' => 1210,
                'is_featured' => true,
                'is_breaking' => true,
                'is_slider' => false,
                'is_recommended' => true,
                'status' => 'published',
                'published_at' => now()->subDays(4),
                'tags' => ['artificial-intelligence', 'open-source', 'science'],
                'summary' => 'Nhiều tòa soạn đang ứng dụng các mô hình ngôn ngữ mở để hỗ trợ phóng viên đối chiếu nguồn tin, tóm tắt dữ liệu và kiểm tra sai sót.',
                'content' => '<h2>Báo chí lấy con người làm trung tâm</h2><p>Trí tuệ nhân tạo có thể đối chiếu trích dẫn và tóm tắt tài liệu kỹ thuật chỉ trong vài giây, nhưng phán đoán nghề nghiệp và đạo đức báo chí vẫn luôn thuộc về biên tập viên.</p>',
            ],
            [
                'title' => 'Nguyên tắc kích thước vùng chạm và kiểu chữ cho tạp chí điện tử dễ đọc',
                'slug' => 'target-sizes-cheatsheet-for-digital-magazines',
                'category' => 'technology',
                'user_id' => $author->id,
                'image' => 'assets/img/post-5-ux-design.jpg',
                'views_count' => 640,
                'is_featured' => false,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => true,
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'tags' => ['ui-ux-design', 'web-accessibility'],
                'summary' => 'Hướng dẫn thực tế về khoảng cách dòng, độ rộng cột chữ 65–75 ký tự và độ tương phản tối ưu cho trải nghiệm đọc bài dài.',
                'content' => '<h2>Tối ưu sự thoải mái khi đọc bài chuyên sâu</h2><p>Kết hợp font tiêu đề serif giàu tính báo chí với font nội dung sans-serif rõ nét giúp giảm mỏi mắt rõ rệt trên cả màn hình máy tính lẫn điện thoại.</p>',
            ],
            [
                'title' => 'Cách cộng đồng lập trình viên toàn cầu duy trì hạ tầng mã nguồn mở cốt lõi',
                'slug' => 'how-global-developer-communities-sustain-open-source',
                'category' => 'community',
                'user_id' => $author2->id,
                'image' => 'assets/img/post-6-community.jpg',
                'views_count' => 530,
                'is_featured' => false,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => true,
                'status' => 'published',
                'published_at' => now()->subDays(6),
                'tags' => ['open-source', 'devops', 'laravel'],
                'summary' => 'Phía sau mọi ứng dụng web hiện đại là nền tảng của các thư viện cộng đồng, quy trình phản biện minh bạch và tiêu chuẩn chia sẻ tri thức.',
                'content' => '<h2>Sức mạnh của kỹ thuật cộng tác</h2><p>Từ Linux, MySQL đến Laravel và Bootstrap, hệ sinh thái nguồn mở phát triển bền vững nhờ đóng góp sửa lỗi, tài liệu hướng dẫn và kiểm tra bảo mật từ cộng đồng.</p>',
            ],
            [
                'title' => 'Vì sao kiến trúc gọn sạch vượt trội hơn sự phức tạp hóa trong dự án phần mềm',
                'slug' => 'why-clean-architecture-beats-over-engineering',
                'category' => 'opinion',
                'user_id' => $admin->id,
                'image' => 'assets/img/post-7-architecture.jpg',
                'views_count' => 790,
                'is_featured' => false,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => false,
                'status' => 'published',
                'published_at' => now()->subDays(7),
                'tags' => ['laravel', 'open-source'],
                'summary' => 'Tập trung vào tách lớp MVC rõ ràng, bảng dữ liệu chuẩn hóa và luồng nghiệp vụ mạch lạc mang lại giá trị thực tế cao hơn nhiều so với kiến trúc rườm rà.',
                'content' => '<h2>Thiết kế phần mềm thực dụng</h2><p>Một ứng dụng có cấu trúc controller gọn gàng, FormRequest riêng biệt, Policy phân quyền rõ ràng và giao diện thống nhất luôn dễ kiểm thử và bảo trì dài lâu.</p>',
            ],
            [
                'title' => 'Chuẩn giao diện web mới 2027: CSS Grid Subgrid và View Transitions tự nhiên',
                'slug' => 'upcoming-web-standards-native-css-and-view-transitions',
                'category' => 'technology',
                'user_id' => $author->id,
                'image' => 'assets/img/post-8-frontend.jpg',
                'views_count' => 45,
                'is_featured' => false,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => false,
                'status' => 'pending',
                'published_at' => null,
                'tags' => ['ui-ux-design', 'open-source'],
                'summary' => 'Bài viết đang chờ biên tập viên kiểm duyệt về cách các chuẩn trình duyệt mới giúp giảm phụ thuộc vào thư viện JavaScript nặng nề.',
                'content' => '<h2>Bài viết đang chờ duyệt xuất bản</h2><p>Bài viết này do tác giả gửi từ Góc Tác giả và đang nằm ở trạng thái <strong>chờ duyệt</strong> để Quản trị viên xem xét.</p>',
            ],
            [
                'title' => 'Bản nháp: Đánh giá hiệu năng tìm kiếm toàn văn trong cơ sở dữ liệu quan hệ',
                'slug' => 'draft-benchmarking-full-text-search-strategies',
                'category' => 'insights',
                'user_id' => $author->id,
                'image' => 'assets/img/post-9-database.jpg',
                'views_count' => 0,
                'is_featured' => false,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => false,
                'status' => 'draft',
                'published_at' => null,
                'tags' => ['cloud-database', 'laravel'],
                'summary' => 'Ghi chú thử nghiệm so sánh tốc độ truy vấn SQL LIKE, chỉ mục FULLTEXT và các công cụ tìm kiếm chuyên dụng.',
                'content' => '<p>Các số liệu đo hiệu năng đang được hoàn thiện...</p>',
            ],
            [
                'title' => 'Làn sóng thanh toán số và ngân hàng mở tại các doanh nghiệp bán lẻ Việt Nam',
                'slug' => 'open-banking-and-digital-payment-wave-in-retail',
                'category' => 'business',
                'user_id' => $author2->id,
                'image' => 'assets/img/post-2-cloud-server.jpg',
                'views_count' => 760,
                'is_featured' => true,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => true,
                'status' => 'published',
                'published_at' => now()->subHours(18),
                'tags' => ['fintech', 'cloud-database'],
                'summary' => 'Kết nối API ngân hàng mở và mã QR chuẩn hóa đang giúp doanh nghiệp vừa và nhỏ rút ngắn quy trình đối soát dòng tiền.',
                'content' => '<h2>Chuyển dịch dòng tiền không tiền mặt</h2><p>Nhiều chuỗi bán lẻ và cửa hàng dịch vụ đã tích hợp webhook xác nhận giao dịch tức thì vào hệ thống quản trị, giảm đáng kể sai sót nhập liệu thủ công.</p><h3>Bài toán tối ưu chi phí hạ tầng</h3><p>Việc sử dụng nền tảng thanh toán chuẩn hóa giúp cửa hàng nhỏ dễ dàng mở rộng kênh bán trực tuyến lẫn tại quầy.</p>',
            ],
            [
                'title' => 'Startup phần mềm B2B hướng tới mô hình doanh thu bền vững thay vì đốt tiền mở rộng',
                'slug' => 'b2b-software-startups-focus-on-sustainable-unit-economics',
                'category' => 'business',
                'user_id' => $admin->id,
                'image' => 'assets/img/post-7-architecture.jpg',
                'views_count' => 540,
                'is_featured' => false,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => false,
                'status' => 'published',
                'published_at' => now()->subDays(2)->subHours(5),
                'tags' => ['fintech', 'devops'],
                'summary' => 'Các công ty công nghệ trẻ tập trung cải thiện tỷ lệ giữ chân khách hàng và tối ưu chi phí vận hành đám mây.',
                'content' => '<h2>Ưu tiên lợi nhuận thực chất</h2><p>Thay vì chạy theo số lượng người dùng bằng khuyến mãi ngắn hạn, nhiều đội ngũ tập trung giải quyết bài toán quy trình cốt lõi cho doanh nghiệp sản xuất và thương mại.</p>',
            ],
            [
                'title' => 'Công nghệ pin thể rắn và bước tiến lưu trữ năng lượng cho xe điện thế hệ mới',
                'slug' => 'solid-state-battery-breakthroughs-in-clean-energy-storage',
                'category' => 'science',
                'user_id' => $author2->id,
                'image' => 'assets/img/post-4-ai-tech.jpg',
                'views_count' => 890,
                'is_featured' => true,
                'is_breaking' => true,
                'is_slider' => false,
                'is_recommended' => true,
                'status' => 'published',
                'published_at' => now()->subHours(12),
                'tags' => ['science', 'artificial-intelligence'],
                'summary' => 'Vật liệu điện phân rắn hứa hẹn nâng mật độ năng lượng, rút ngắn thời gian sạc và tăng độ an toàn nhiệt.',
                'content' => '<h2>Bước ngoặt vật liệu năng lượng</h2><p>Các phòng thí nghiệm trên thế giới đang thử nghiệm quy trình sản xuất điện cực ổn định ở nhiệt độ thường, giúp pin ít chai hơn sau hàng nghìn chu kỳ sạc.</p><blockquote><p>"Lưu trữ năng lượng hiệu suất cao là mắt xích then chốt để khai thác hiệu quả điện mặt trời và điện gió."</p></blockquote>',
            ],
            [
                'title' => 'Ứng dụng mô phỏng dữ liệu lớn trong dự báo thời tiết cực đoan khu vực Đông Nam Á',
                'slug' => 'high-resolution-climate-modeling-in-southeast-asia',
                'category' => 'science',
                'user_id' => $author->id,
                'image' => 'assets/img/post-9-database.jpg',
                'views_count' => 615,
                'is_featured' => false,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => false,
                'status' => 'published',
                'published_at' => now()->subDays(3)->subHours(4),
                'tags' => ['science', 'cloud-database'],
                'summary' => 'Kết hợp cảm biến khí tượng mặt đất và mô hình tính toán phân tán giúp cảnh báo sớm mưa lớn cục bộ chính xác hơn.',
                'content' => '<h2>Dự báo chi tiết tới cấp quận huyện</h2><p>Lưới mô phỏng độ phân giải cao cho phép cơ quan khí tượng cập nhật bản đồ mưa theo từng giờ với độ trễ thấp hơn trước đây nhiều lần.</p>',
            ],
            [
                'title' => 'Đưa thực hành Git và làm việc nhóm mô phỏng dự án thật vào giảng đường đại học',
                'slug' => 'bringing-real-world-git-workflows-to-university-classrooms',
                'category' => 'education',
                'user_id' => $author->id,
                'image' => 'assets/img/post-6-community.jpg',
                'views_count' => 940,
                'is_featured' => true,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => true,
                'status' => 'published',
                'published_at' => now()->subHours(9),
                'tags' => ['open-source', 'laravel'],
                'summary' => 'Sinh viên ngành công nghệ được rèn luyện kỹ năng review code, kiểm thử tự động và cộng tác trên cơ sở dữ liệu chung ngay từ học kỳ đồ án.',
                'content' => '<h2>Thu hẹp khoảng cách giữa trường học và doanh nghiệp</h2><p>Khi mỗi đồ án được vận hành theo quy trình Pull Request, viết test tự động và quản lý môi trường tách biệt, sinh viên nhanh chóng làm chủ kỹ năng kỹ sư thực thụ.</p>',
            ],
            [
                'title' => 'Học liệu mở tương tác: Xu hướng tự học kỹ thuật phần mềm có kiểm chứng thực hành',
                'slug' => 'interactive-open-courseware-for-software-engineering',
                'category' => 'education',
                'user_id' => $author2->id,
                'image' => 'assets/img/post-8-frontend.jpg',
                'views_count' => 480,
                'is_featured' => false,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => false,
                'status' => 'published',
                'published_at' => now()->subDays(4)->subHours(2),
                'tags' => ['open-source', 'web-accessibility'],
                'summary' => 'Kho bài tập mở kèm môi trường chạy thử trực tiếp giúp người học tự kiểm tra kiến thức thay vì chỉ xem video thụ động.',
                'content' => '<h2>Học qua thực hành phản hồi tức thì</h2><p>Các nền tảng giáo dục số kết hợp tài liệu mở và bộ test chấm tự động giúp người học phát hiện lỗ hổng tư duy ngay lập tức.</p>',
            ],
            [
                'title' => 'Phòng chống tấn công giả mạo xác thực (Phishing) nhắm vào tài khoản quản trị nội bộ',
                'slug' => 'defending-against-targeted-phishing-on-editorial-accounts',
                'category' => 'cybersecurity',
                'user_id' => $admin->id,
                'image' => 'assets/img/post-3-cybersecurity.jpg',
                'views_count' => 1050,
                'is_featured' => true,
                'is_breaking' => true,
                'is_slider' => false,
                'is_recommended' => true,
                'status' => 'published',
                'published_at' => now()->subHours(6),
                'tags' => ['cybersecurity', 'devops'],
                'summary' => 'Khuyến nghị thực tế về giới hạn tần suất đăng nhập, kiểm tra định danh tên miền và bảo vệ phiên làm việc trên cổng tin tức.',
                'content' => '<h2>Bảo vệ tuyến đầu của hệ thống xuất bản</h2><p>Tài khoản biên tập viên và quản trị là mục tiêu hàng đầu của các chiến dịch đánh cắp mật khẩu. Bên cạnh đào tạo nhận diện liên kết giả, hệ thống cần giới hạn số lần thử sai và tách quyền truy cập rõ ràng.</p>',
            ],
            [
                'title' => 'Kiểm soát lỗ hổng XSS và làm sạch mã HTML khi cho phép cộng tác viên viết bài trực tuyến',
                'slug' => 'preventing-xss-with-html-sanitization-in-cms-editors',
                'category' => 'cybersecurity',
                'user_id' => $author->id,
                'image' => 'assets/img/post-1-web-ui.jpg',
                'views_count' => 720,
                'is_featured' => false,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => false,
                'status' => 'published',
                'published_at' => now()->subDays(2)->subHours(9),
                'tags' => ['cybersecurity', 'laravel'],
                'summary' => 'Vì sao bộ lọc chỉ ở phía trình duyệt là chưa đủ và cách xây dựng whitelist thẻ HTML an toàn phía server PHP.',
                'content' => '<h2>Phòng thủ theo chiều sâu (Defense in Depth)</h2><p>Ngay cả khi sử dụng trình soạn thảo WYSIWYG hiện đại như TinyMCE, máy chủ vẫn bắt buộc chạy bộ lọc DOM whitelist để loại bỏ mọi thẻ script và thuộc tính sự kiện độc hại trước khi lưu vào database.</p>',
            ],
            [
                'title' => 'Thiết lập không gian làm việc từ xa gọn nhẹ giúp giữ nhịp độ tập trung cả tuần',
                'slug' => 'minimal-remote-workspace-habits-for-deep-focus',
                'category' => 'digital-life',
                'user_id' => $author2->id,
                'image' => 'assets/img/post-5-ux-design.jpg',
                'views_count' => 690,
                'is_featured' => false,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => true,
                'status' => 'published',
                'published_at' => now()->subHours(15),
                'tags' => ['ui-ux-design', 'web-accessibility'],
                'summary' => 'Tắt thông báo không cần thiết, phân chia khung giờ xử lý email và dùng chế độ nền tối buổi đêm giúp giảm căng thẳng thị giác.',
                'content' => '<h2>Quản lý sự chú ý trong kỷ nguyên đa màn hình</h2><p>Thói quen kiểm tra tin nhắn liên tục làm gián đoạn luồng suy nghĩ sâu. Chia nhỏ thời gian làm việc thành từng khối 45 phút giúp hoàn thành bài viết nhanh và chính xác hơn.</p>',
            ],
            [
                'title' => 'Văn hóa đọc tin tức chọn lọc: Làm sao tránh quá tải thông tin mỗi sáng',
                'slug' => 'mindful-news-reading-avoiding-information-overload',
                'category' => 'digital-life',
                'user_id' => $author->id,
                'image' => 'assets/img/post-6-community.jpg',
                'views_count' => 580,
                'is_featured' => false,
                'is_breaking' => false,
                'is_slider' => false,
                'is_recommended' => false,
                'status' => 'published',
                'published_at' => now()->subDays(5)->subHours(3),
                'tags' => ['web-accessibility', 'science'],
                'summary' => 'Thay vì lướt hàng trăm tiêu đề giật gân, độc giả hiện đại ưu tiên lưu các bài phân tích chuyên sâu để đọc kỹ vào cuối ngày.',
                'content' => '<h2>Đọc chậm để hiểu sâu</h2><p>Tính năng lưu bài đọc sau và theo dõi chuyên mục yêu thích giúp mỗi người tự thiết kế một bản tin sáng chất lượng cho riêng mình.</p>',
            ],
        ];

        foreach ($postsData as $p) {
            $post = Post::updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'language_id' => $vi->id,
                    'user_id' => $p['user_id'],
                    'category_id' => $categories[$p['category']]->id,
                    'post_type' => 'article',
                    'title' => $p['title'],
                    'summary' => $p['summary'],
                    'content' => $p['content'],
                    'image' => $p['image'],
                    'views_count' => $p['views_count'],
                    'is_featured' => $p['is_featured'],
                    'is_breaking' => $p['is_breaking'],
                    'is_slider' => $p['is_slider'],
                    'is_recommended' => $p['is_recommended'],
                    'status' => $p['status'],
                    'approved_at' => $p['published_at'],
                    'lifetime_minutes' => $p['published_at'] ? (int) $p['published_at']->diffInMinutes(now()) : 0,
                    'published_at' => $p['published_at'],
                    'meta_title' => $p['title'],
                    'meta_description' => $p['summary'],
                    'meta_keywords' => implode(', ', $p['tags']),
                ]
            );

            $tagIds = collect($p['tags'])->map(fn ($t) => $tags[$t]->id)->all();
            $post->tags()->sync($tagIds);
        }

        // 7. Bình luận & Bài viết đã lưu mẫu
        $firstPost = Post::where('slug', 'a-step-by-step-guide-to-building-accessible-carousels')->first();
        $secondPost = Post::where('slug', 'scaling-distributed-sql-with-tidb-cloud-and-laravel')->first();

        if ($firstPost) {
            $parentComment = Comment::updateOrCreate(
                ['post_id' => $firstPost->id, 'user_id' => $reader->id, 'parent_id' => null],
                [
                    'comment' => 'Bài viết rất chi tiết! Phần cấu trúc thẻ ngữ nghĩa và tối ưu khả năng đọc rất hữu ích cho đồ án môn học.',
                    'status' => 'approved',
                ]
            );

            Comment::updateOrCreate(
                ['post_id' => $firstPost->id, 'user_id' => $author->id, 'parent_id' => $parentComment->id],
                [
                    'comment' => 'Cảm ơn Minh Tuấn! Rất vui vì các ví dụ trong bài hữu ích cho nhóm bạn.',
                    'status' => 'approved',
                ]
            );

            Bookmark::updateOrCreate(['user_id' => $reader->id, 'post_id' => $firstPost->id]);

            foreach ([$reader, $author, $admin] as $voter) {
                PostVote::updateOrCreate(
                    ['user_id' => $voter->id, 'post_id' => $firstPost->id],
                    ['vote' => PostVote::UPVOTE]
                );
            }
        }

        if ($secondPost) {
            Bookmark::updateOrCreate(['user_id' => $reader->id, 'post_id' => $secondPost->id]);

            foreach ([$reader, $admin] as $voter) {
                PostVote::updateOrCreate(
                    ['user_id' => $voter->id, 'post_id' => $secondPost->id],
                    ['vote' => PostVote::UPVOTE]
                );
            }
            PostVote::updateOrCreate(
                ['user_id' => $author->id, 'post_id' => $secondPost->id],
                ['vote' => PostVote::DOWNVOTE]
            );
        }

        // 8. Bản tin, Liên hệ, Trang tĩnh, Banner & Cấu hình hệ thống
        Newsletter::updateOrCreate(
            ['email' => 'subscriber@huit.dev'],
            ['token' => 'demo-token-123', 'status' => true]
        );

        ContactMessage::updateOrCreate(
            ['email' => 'partner@university.edu.vn', 'subject' => 'Trao đổi về dự án Cổng Tin Tức Mã Nguồn Mở'],
            [
                'name' => 'TS. Nguyễn Văn A',
                'message' => 'Đánh giá cao kiến trúc MVC và cách tích hợp cơ sở dữ liệu TiDB Cloud của hệ thống Huit.',
                'is_read' => false,
            ]
        );

        CustomPage::updateOrCreate(
            ['slug' => 'about'],
            [
                'language_id' => $vi->id,
                'title' => 'Kết nối Độc giả, Tác giả và Ban biên tập trên một nền tảng thống nhất',
                'content' => '<p><strong>Hệ thống Báo Điện Tử Huit</strong> là nền tảng xuất bản đa vai trò được xây dựng trên <strong>PHP / Laravel 13</strong>, <strong>TiDB Cloud (MySQL)</strong> và <strong>Bootstrap 5.3</strong>.</p><p>Kiến trúc hệ thống tách biệt rõ không gian Độc giả, Tác giả và Quản trị viên trên cùng cơ sở dữ liệu thời gian thực, đảm bảo quy trình kiểm duyệt nội dung chặt chẽ và trải nghiệm đọc tin mượt mà trên mọi thiết bị.</p>',
                'status' => true,
                'meta_title' => 'Giới thiệu Tòa soạn & Đội ngũ Biên tập | Huit',
                'meta_description' => 'Thông tin giới thiệu tòa soạn điện tử Huit và đội ngũ biên tập.',
            ]
        );

        CustomPage::updateOrCreate(
            ['slug' => 'privacy-policy'],
            [
                'language_id' => $vi->id,
                'title' => 'Chính sách bảo mật & Điều khoản sử dụng',
                'content' => '<p><strong>Cập nhật lần cuối:</strong> Tháng 12/2026 • Giấy phép MIT</p>'
                    .'<p>Chào mừng bạn đến với Cổng thông tin Tin tức &amp; Tạp chí Huit. Chúng tôi tôn trọng quyền riêng tư và cam kết bảo vệ dữ liệu cá nhân của độc giả, tác giả và biên tập viên.</p>'
                    .'<h4>1. Thông tin chúng tôi thu thập</h4>'
                    .'<p>Chúng tôi thu thập thông tin tài khoản cơ bản (họ tên, tên người dùng, email và tiểu sử tùy chọn) khi bạn đăng ký Độc giả, Tác giả hoặc khi gửi bình luận, biểu mẫu liên hệ.</p>'
                    .'<h4>2. Mục đích sử dụng thông tin</h4>'
                    .'<ul><li>Cung cấp quyền truy cập theo vai trò vào Khu vực Độc giả, Góc Tác giả và Trang Quản trị.</li><li>Hiển thị tên tác giả cho các bài viết và bình luận đã xuất bản.</li><li>Gửi bản tin đã đăng ký và phản hồi các yêu cầu hỗ trợ.</li></ul>'
                    .'<h4>3. Giấy phép Mã nguồn mở</h4>'
                    .'<p>Hệ thống Báo Điện Tử Huit được phát triển bằng các công nghệ nguồn mở gồm PHP, Laravel Framework (MIT), TiDB / MySQL, Bootstrap 5 (MIT) và Font Awesome.</p>',
                'status' => true,
                'meta_title' => 'Chính sách bảo mật & Điều khoản | Huit',
                'meta_description' => 'Chính sách bảo mật và điều khoản sử dụng của hệ thống báo điện tử Huit.',
            ]
        );

        Advertisement::updateOrCreate(
            ['slot_key' => 'home_middle_banner'],
            [
                'title' => 'Diễn đàn Xuất bản & Phần mềm Nguồn mở 2026',
                'banner_image' => 'assets/img/ad-banner.jpg',
                'redirect_url' => '/blogs',
                'status' => true,
            ]
        );

        $defaultSettings = config('huit.defaults.settings', [
            'site_name' => 'Huit — Cổng Tin Tức & Tạp Chí',
            'site_tagline' => 'Tin tức Công nghệ, Phần mềm Nguồn mở & Phân tích Chuyên sâu',
            'contact_email' => 'toasoan@huit-news.vn',
            'contact_phone' => '+84 (028) 3899-2026',
            'contact_address' => 'Phòng Lab Mã nguồn mở, TP. Hồ Chí Minh, Việt Nam',
            'footer_description' => 'Huit là nền tảng xuất bản báo điện tử đa vai trò xây dựng bằng Laravel, TiDB Cloud và Bootstrap 5.',
            'footer_copyright' => 'Huit News — Báo Điện Tử Đa Vai Trò (Giấy phép MIT).',
            'newsletter_kicker' => 'Điểm tin sáng',
            'newsletter_title' => 'Bản tin Huit hằng ngày',
            'newsletter_desc' => 'Nhận các bài phân tích công nghệ và tin tức nổi bật qua email.',
            'about_image' => 'assets/img/newsroom.jpg',
            'contact_image' => 'assets/img/contact-desk.jpg',
        ]);

        foreach ($defaultSettings as $key => $val) {
            Setting::updateOrCreate(['key' => $key], ['value' => $val]);
        }

        app(RankingService::class)->refreshAllScores();
    }
}
