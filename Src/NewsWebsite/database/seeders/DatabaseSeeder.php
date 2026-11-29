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
use App\Models\Role;
use App\Models\Setting;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::updateOrCreate(['id' => 1], ['name' => 'admin', 'display_name' => 'Quản trị viên', 'permissions' => ['*']]);
        $authorRole = Role::updateOrCreate(['id' => 2], ['name' => 'author', 'display_name' => 'Tác giả / Biên tập viên', 'permissions' => ['posts.create', 'posts.edit', 'posts.delete', 'comments.view']]);
        $userRole = Role::updateOrCreate(['id' => 3], ['name' => 'user', 'display_name' => 'Độc giả', 'permissions' => ['comments.create', 'bookmarks.manage']]);

        $vi = Language::updateOrCreate(['code' => 'vi'], ['name' => 'Tiếng Việt', 'direction' => 'ltr', 'is_default' => true, 'status' => true]);
        Language::updateOrCreate(['code' => 'en'], ['name' => 'English', 'direction' => 'ltr', 'is_default' => false, 'status' => true]);

        $admin = User::updateOrCreate(['email' => 'admin@gmail.com'], [
            'role_id' => $adminRole->id, 'name' => 'Nguyễn Văn Quản Trị', 'username' => 'admin',
            'password' => Hash::make('password'), 'phone' => '0901234567', 'avatar' => 'assets/img/avatar-admin.svg',
            'bio' => 'Tổng biên tập hệ thống Zaira News Portal.', 'status' => 'active', 'email_verified_at' => now(),
        ]);
        AuthorProfile::updateOrCreate(['user_id' => $admin->id], [
            'designation' => 'Tổng Biên Tập', 'about' => $admin->bio, 'is_approved' => true,
        ]);

        $author = User::updateOrCreate(['email' => 'author@gmail.com'], [
            'role_id' => $authorRole->id, 'name' => 'Trần Thị Tác Giả', 'username' => 'tran-thi-tac-gia',
            'password' => Hash::make('password'), 'phone' => '0987654321', 'avatar' => 'assets/img/avatar-author.svg',
            'bio' => 'Phóng viên chuyên mảng Công nghệ, AI và Chuyển đổi số.', 'status' => 'active', 'email_verified_at' => now(),
        ]);
        AuthorProfile::updateOrCreate(['user_id' => $author->id], [
            'designation' => 'Phóng viên Công nghệ', 'about' => $author->bio, 'is_approved' => true,
        ]);

        $author2 = User::updateOrCreate(['email' => 'david.tran@zaira.dev'], [
            'role_id' => $authorRole->id, 'name' => 'Lê Hoàng Nam', 'username' => 'le-hoang-nam',
            'password' => Hash::make('password'), 'phone' => '0912345678', 'avatar' => 'assets/img/avatar-author2.svg',
            'bio' => 'Biên tập viên mảng Kinh tế và Đời sống.', 'status' => 'active', 'email_verified_at' => now(),
        ]);
        AuthorProfile::updateOrCreate(['user_id' => $author2->id], [
            'designation' => 'Biên tập viên Kinh tế', 'about' => $author2->bio, 'is_approved' => true,
        ]);

        $reader = User::updateOrCreate(['email' => 'user@gmail.com'], [
            'role_id' => $userRole->id, 'name' => 'Phạm Minh Tuấn', 'username' => 'pham-minh-tuan',
            'password' => Hash::make('password'), 'phone' => '0933445566', 'avatar' => 'assets/img/avatar-user.svg',
            'bio' => 'Độc giả đam mê công nghệ và các bài viết chuyên sâu.', 'status' => 'active', 'email_verified_at' => now(),
        ]);

        $categoriesData = [
            ['name' => 'Công nghệ', 'slug' => 'cong-nghe', 'order' => 1, 'description' => 'Tin tức phần mềm, AI, mã nguồn mở và hạ tầng đám mây.'],
            ['name' => 'Thời sự', 'slug' => 'thoi-su', 'order' => 2, 'description' => 'Cập nhật tin tức nóng hổi trong nước và quốc tế.'],
            ['name' => 'Kinh doanh', 'slug' => 'kinh-doanh', 'order' => 3, 'description' => 'Thị trường chứng khoán, khởi nghiệp và tài chính.'],
            ['name' => 'Đời sống', 'slug' => 'doi-song', 'order' => 4, 'description' => 'Sức khỏe, văn hóa và các câu chuyện thường nhật.'],
            ['name' => 'Góc nhìn', 'slug' => 'goc-nhin', 'order' => 5, 'description' => 'Bài viết bình luận, phân tích chuyên sâu từ chuyên gia.'],
            ['name' => 'Giải trí', 'slug' => 'giai-tri', 'order' => 6, 'description' => 'Âm nhạc, điện ảnh, thời trang và đời sống nghệ sĩ.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], [
                'language_id' => $vi->id, 'name' => $cat['name'], 'description' => $cat['description'],
                'order' => $cat['order'], 'show_on_menu' => true, 'show_on_home' => true, 'status' => true,
                'meta_title' => $cat['name'] . ' | Zaira News', 'meta_description' => $cat['description'],
            ]);
        }

        $tagsData = [
            'tri-tue-nhan-tao' => 'TriTueNhanTao', 
            'laravel' => 'Laravel', 
            'cloud' => 'DienToanDamMay',
            'an-ninh-mang' => 'AnNinhMang', 
            'ma-nguon-mo' => 'MaNguonMo', 
            'thiet-ke-web' => 'ThietKeWeb',
            'khoi-nghiep' => 'KhoiNghiep', 
            'devops' => 'DevOps', 
            'fintech' => 'FinTech', 
            'khoa-hoc' => 'KhoaHoc',
        ];
        $tags = [];
        foreach ($tagsData as $slug => $tagName) {
            $tags[$slug] = Tag::updateOrCreate(['slug' => $slug], ['language_id' => $vi->id, 'name' => $tagName]);
        }

        $postsData = [
            [
                'title' => 'Hướng dẫn xây dựng giao diện Web chuẩn Accessibility với ARIA',
                'slug' => 'huong-dan-xay-dung-giao-dien-web-chuan-accessibility', 'category' => 'cong-nghe',
                'user_id' => $author->id, 'image' => 'assets/img/post-tech-1.svg', 'views_count' => 1420,
                'is_featured' => true, 'is_breaking' => true, 'is_slider' => true, 'is_recommended' => true,
                'status' => 'published', 'published_at' => now()->subDays(1), 'tags' => ['thiet-ke-web', 'ma-nguon-mo'],
                'summary' => 'Tìm hiểu cách kiến trúc các thành phần tương tác tuân thủ tiêu chuẩn WAI-ARIA, đảm bảo tốc độ và thân thiện với bàn phím trên mọi thiết bị.',
                'content' => '<h2>Tại sao Accessibility lại quan trọng?</h2><p>Các cổng thông tin hiện đại phục vụ hàng triệu độc giả với đa dạng thiết bị và công nghệ hỗ trợ. Việc thiết kế giao diện dễ tiếp cận giúp mọi người đều có thể đọc tin tức không rào cản.</p><h3>1. Cấu trúc HTML Ngữ nghĩa</h3><p>Luôn bắt đầu với các thẻ như <code>&lt;article&gt;</code>, <code>&lt;nav&gt;</code>, và <code>&lt;section&gt;</code>. Trình đọc màn hình dựa vào thứ tự thẻ heading để điều hướng.</p><blockquote><p>"Accessibility không phải là tính năng phụ, mà là nền tảng của kỹ thuật phần mềm chất lượng cao."</p></blockquote>',
            ],
            [
                'title' => 'TiDB Cloud và Laravel: Giải pháp mở rộng cơ sở dữ liệu cho doanh nghiệp',
                'slug' => 'tidb-cloud-va-laravel-giai-phap-mo-rong-csdl', 'category' => 'kinh-doanh',
                'user_id' => $admin->id, 'image' => 'assets/img/post-cloud-2.svg', 'views_count' => 980,
                'is_featured' => true, 'is_breaking' => true, 'is_slider' => true, 'is_recommended' => true,
                'status' => 'published', 'published_at' => now()->subDays(2), 'tags' => ['laravel', 'cloud', 'devops'],
                'summary' => 'Cách các cơ sở dữ liệu đám mây tương thích MySQL giúp đội ngũ kỹ thuật cộng tác trên cùng một lược đồ đồng bộ theo thời gian thực.',
                'content' => '<h2>Kỹ thuật Cơ sở dữ liệu Cộng tác</h2><p>Khi nhiều lập trình viên cùng làm việc trên các module khác nhau, việc lệch cấu trúc DB cục bộ là một nút thắt lớn.</p><h3>Bảo mật TLS & Connection Pooling</h3><p>Kết nối Laravel với TiDB Cloud qua TLS giúp mã hóa dữ liệu trên đường truyền mà vẫn giữ nguyên tương thích với Eloquent ORM.</p>',
            ],
            [
                'title' => 'Chiến lược An ninh mạng cho Tòa soạn số trong kỷ nguyên mới',
                'slug' => 'chien-luoc-an-ninh-mang-cho-toa-soan-so', 'category' => 'thoi-su',
                'user_id' => $author->id, 'image' => 'assets/img/post-security-3.svg', 'views_count' => 865,
                'is_featured' => true, 'is_breaking' => false, 'is_slider' => true, 'is_recommended' => true,
                'status' => 'published', 'published_at' => now()->subDays(3), 'tags' => ['an-ninh-mang', 'ma-nguon-mo'],
                'summary' => 'Từ phân quyền dựa trên vai trò (RBAC) đến bảo vệ CSRF, đây là cách các nền tảng xuất bản hiện đại đảm bảo an toàn.',
                'content' => '<h2>Nguyên tắc Zero-Trust cho Tòa soạn</h2><p>Hệ thống xuất bản kết nối độc giả, cộng tác viên và quản trị viên. Việc áp dụng middleware phân quyền chặt chẽ là lá chắn thiết yếu.</p><h3>Bảo vệ thông tin trong Git</h3><p>Tuyệt đối không commit mật khẩu cơ sở dữ liệu hay API key lên Git. Sử dụng biến môi trường (.env) và quy tắc .gitignore nghiêm ngặt.</p>',
            ],
            [
                'title' => 'Trí tuệ nhân tạo mã nguồn mở đang thay đổi ngành xuất bản báo chí',
                'slug' => 'tri-tue-nhan-tao-ma-nguon-mo-thay-doi-bao-chi', 'category' => 'goc-nhin',
                'user_id' => $author2->id, 'image' => 'assets/img/post-ai-4.svg', 'views_count' => 1210,
                'is_featured' => true, 'is_breaking' => true, 'is_slider' => false, 'is_recommended' => true,
                'status' => 'published', 'published_at' => now()->subDays(4), 'tags' => ['tri-tue-nhan-tao', 'ma-nguon-mo', 'khoa-hoc'],
                'summary' => 'Các tòa soạn đang áp dụng mô hình ngôn ngữ mã nguồn mở để hỗ trợ nhà báo xác minh nguồn tin, tóm tắt tự động và dịch đa ngôn ngữ.',
                'content' => '<h2>Báo chí với sự hỗ trợ của AI</h2><p>Dù AI có thể đối chiếu tài liệu trong vài giây, nhưng đánh giá của con người là không thể thay thế. Sự kết hợp này tạo ra tiêu chuẩn mới về độ chính xác.</p>',
            ],
            [
                'title' => 'Bí quyết thiết kế Typography cho Tạp chí số dễ đọc',
                'slug' => 'bi-quyet-thiet-ke-typography-cho-tap-chi-so', 'category' => 'doi-song',
                'user_id' => $author->id, 'image' => 'assets/img/post-ux-5.svg', 'views_count' => 640,
                'is_featured' => false, 'is_breaking' => false, 'is_slider' => false, 'is_recommended' => true,
                'status' => 'published', 'published_at' => now()->subDays(5), 'tags' => ['thiet-ke-web'],
                'summary' => 'Hướng dẫn thực tế về kích thước vùng chạm (tối thiểu 44x44px), chiều cao dòng và độ tương phản cho chế độ tối.',
                'content' => '<h2>Tối ưu hóa trải nghiệm đọc bài dài</h2><p>Việc cân bằng giữa font chữ tiêu đề và nội dung với chiều rộng 65–75 ký tự giúp giảm mỏi mắt trên cả desktop và mobile.</p>',
            ],
            [
                'title' => 'Cộng đồng mã nguồn mở toàn cầu duy trì hạ tầng số như thế nào?',
                'slug' => 'cong-dong-ma-nguon-mo-duy-tri-ha-tang-so', 'category' => 'goc-nhin',
                'user_id' => $author2->id, 'image' => 'assets/img/post-community-6.svg', 'views_count' => 530,
                'is_featured' => false, 'is_breaking' => false, 'is_slider' => false, 'is_recommended' => true,
                'status' => 'published', 'published_at' => now()->subDays(6), 'tags' => ['ma-nguon-mo', 'devops'],
                'summary' => 'Đằng sau mỗi ứng dụng web hiện đại là một nền tảng các gói phần mềm cộng đồng, quản trị minh bạch và các tiêu chuẩn chung.',
                'content' => '<h2>Sức mạnh của Kỹ thuật Cộng tác</h2><p>Từ Linux, MySQL đến Laravel, hệ sinh thái mã nguồn mở phát triển mạnh mẽ khi các lập trình viên cùng đóng góp sửa lỗi và tài liệu.</p>',
            ],
            [
                'title' => 'Kiến trúc sạch (Clean Architecture) và sự cân bằng trong dự án Đại học',
                'slug' => 'kien-truc-sach-va-su-can-bang-trong-do-an', 'category' => 'goc-nhin',
                'user_id' => $admin->id, 'image' => 'assets/img/post-opinion-7.svg', 'views_count' => 790,
                'is_featured' => false, 'is_breaking' => false, 'is_slider' => false, 'is_recommended' => false,
                'status' => 'published', 'published_at' => now()->subDays(7), 'tags' => ['laravel', 'khoi-nghiep'],
                'summary' => 'Tập trung vào sự tách biệt rõ ràng của MVC, các bảng quan hệ được lập chỉ mục tốt sẽ mang lại giá trị cao hơn là sự phức tạp không cần thiết.',
                'content' => '<h2>Thiết kế Phần mềm Thực dụng</h2><p>Một khối monolith được cấu trúc tốt với các controller gọn gàng và Eloquent relationships sẽ dễ dàng kiểm thử và bảo trì hơn là việc vội vã chuyển sang microservices.</p>',
            ],
            [
                'title' => 'Các tiêu chuẩn Web mới 2027: CSS Grid Subgrid & View Transitions',
                'slug' => 'cac-tieu-chuan-web-moi-2027', 'category' => 'cong-nghe',
                'user_id' => $author->id, 'image' => 'assets/img/post-tech-1.svg', 'views_count' => 45,
                'is_featured' => false, 'is_breaking' => false, 'is_slider' => false, 'is_recommended' => false,
                'status' => 'pending', 'published_at' => null, 'tags' => ['thiet-ke-web', 'ma-nguon-mo'],
                'summary' => 'Bài viết đang chờ duyệt khám phá cách các API trình duyệt gốc giúp loại bỏ sự phụ thuộc vào JavaScript.',
                'content' => '<h2>Chờ phê duyệt từ Ban biên tập</h2><p>Bài viết này được gửi bởi Trần Thị Tác Giả và đang nằm trong hàng chờ kiểm duyệt.</p>',
            ],
            [
                'title' => 'Bản nháp: Phân tích xu hướng thị trường FinTech tại Đông Nam Á',
                'slug' => 'ban-nhap-phan-tich-xu-huong-fintech', 'category' => 'kinh-doanh',
                'user_id' => $author2->id, 'image' => 'assets/img/post-cloud-2.svg', 'views_count' => 0,
                'is_featured' => false, 'is_breaking' => false, 'is_slider' => false, 'is_recommended' => false,
                'status' => 'draft', 'published_at' => null, 'tags' => ['fintech', 'khoi-nghiep'],
                'summary' => 'Các ghi chú và bảng số liệu đang trong quá trình hoàn thiện...',
                'content' => '<p>Nội dung đang được cập nhật...</p>',
            ],
        ];

        foreach ($postsData as $p) {
            $post = Post::updateOrCreate(['slug' => $p['slug']], [
                'language_id' => $vi->id, 'user_id' => $p['user_id'], 'category_id' => $categories[$p['category']]->id,
                'post_type' => 'article', 'title' => $p['title'], 'summary' => $p['summary'], 'content' => $p['content'],
                'image' => $p['image'], 'views_count' => $p['views_count'], 'is_featured' => $p['is_featured'],
                'is_breaking' => $p['is_breaking'], 'is_slider' => $p['is_slider'], 'is_recommended' => $p['is_recommended'],
                'status' => $p['status'], 'published_at' => $p['published_at'], 'meta_title' => $p['title'],
                'meta_description' => $p['summary'], 'meta_keywords' => implode(', ', $p['tags']),
            ]);

            $tagIds = collect($p['tags'])->map(fn ($t) => $tags[$t]->id)->all();
            $post->tags()->sync($tagIds);
        }

        $firstPost = Post::where('slug', 'huong-dan-xay-dung-giao-dien-web-chuan-accessibility')->first();
        $secondPost = Post::where('slug', 'tidb-cloud-va-laravel-giai-phap-mo-rong-csdl')->first();

        if ($firstPost) {
            $parentComment = Comment::updateOrCreate(['post_id' => $firstPost->id, 'user_id' => $reader->id, 'parent_id' => null], [
                'comment' => 'Bài viết rất hữu ích! Việc thêm điều hướng bàn phím và nhãn ARIA đã tạo ra sự khác biệt lớn trong dự án của tôi.',
                'status' => 'approved',
            ]);
            Comment::updateOrCreate(['post_id' => $firstPost->id, 'user_id' => $author->id, 'parent_id' => $parentComment->id], [
                'comment' => 'Cảm ơn bạn Minh Tuấn! Rất vui vì các mẫu thiết kế này hữu ích cho nhóm của bạn.',
                'status' => 'approved',
            ]);
            Bookmark::updateOrCreate(['user_id' => $reader->id, 'post_id' => $firstPost->id]);
        }

        if ($secondPost) {
            Bookmark::updateOrCreate(['user_id' => $reader->id, 'post_id' => $secondPost->id]);
        }

        Newsletter::updateOrCreate(['email' => 'docgia@zaira.dev'], ['token' => 'demo-token-123', 'status' => true]);

        ContactMessage::updateOrCreate(['email' => 'doitac@university.edu.vn', 'subject' => 'Hỏi về dự án môn học'], [
            'name' => 'TS. Nguyễn Văn A', 'message' => 'Chúc mừng nhóm đã hoàn thành xuất sắc kiến trúc Zaira News Portal và tích hợp TiDB Cloud.', 'is_read' => false,
        ]);

        CustomPage::updateOrCreate(['slug' => 'privacy-policy'], [
            'language_id' => $vi->id, 'title' => 'Chính sách Bảo mật & Điều khoản',
            'content' => '<p><strong>Cập nhật lần cuối:</strong> Tháng 11 năm 2026</p><p>Chào mừng bạn đến với Zaira News & Magazine Portal. Chúng tôi tôn trọng quyền riêng tư của bạn và cam kết bảo vệ dữ liệu cá nhân của bạn.</p>',
            'status' => true, 'meta_title' => 'Bảo mật & Điều khoản | Zaira News', 'meta_description' => 'Chính sách bảo mật và điều khoản sử dụng hệ thống Zaira.',
        ]);

        Advertisement::updateOrCreate(['slot_key' => 'home_middle_banner'], [
            'title' => 'Hội nghị Xuất bản Mã nguồn mở Zaira 2026', 'banner_image' => 'assets/img/ad-banner.svg',
            'redirect_url' => '/blogs', 'status' => true,
        ]);

        $defaultSettings = [
            'site_name' => 'Zaira — Cổng thông tin & Tạp chí',
            'site_tagline' => 'Báo chí hiện đại, Công nghệ & Góc nhìn Đa chiều',
            'contact_email' => 'toasoan@zaira-news.org',
            'contact_phone' => '+84 (028) 3899-2026',
            'contact_address' => 'Phòng thí nghiệm Phần mềm Mã nguồn mở, TP. Hồ Chí Minh',
            'footer_description' => 'Zaira là nền tảng xuất bản tin tức đa vai trò được xây dựng bằng Laravel, TiDB Cloud và Bootstrap 5 cho đồ án môn Lập trình Mã nguồn mở.',
        ];

        foreach ($defaultSettings as $key => $val) {
            Setting::updateOrCreate(['key' => $key], ['value' => $val]);
        }
    }
}