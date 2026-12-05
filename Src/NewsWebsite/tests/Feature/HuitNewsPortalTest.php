<?php

namespace Tests\Feature;

use App\Mail\ContactFeedbackMail;
use App\Mail\NewArticlePublishedMail;
use App\Mail\ResetPasswordMail;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Newsletter;
use App\Models\Post;
use App\Models\PostVote;
use App\Models\Subscription;
use App\Models\Tag;
use App\Models\Ticket;
use App\Models\User;
use App\Services\RankingService;
use App\Support\MediaStorage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class HuitNewsPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_homepage_blog_archive_search_and_detail_pages_work(): void
    {
        // Homepage
        $home = $this->get(route('home'));
        $home->assertStatus(200)
            ->assertSee('Tin nóng')
            ->assertSee('Tin mới nhất')
            ->assertDontSee('themedox.com');

        // Blog listing & Category filtering
        $blogs = $this->get(route('blogs.index', ['category' => 'technology']));
        $blogs->assertStatus(200)
            ->assertSee('Công nghệ');

        // Separate site links (Tất cả tin, Tòa soạn, Liên hệ) from category hotbar & verify populated categories
        $homeHtml = $home->getContent();
        $this->assertMatchesRegularExpression('/<nav class="news-cat-bar".*?<\/nav>/s', $homeHtml);
        $catNavMatch = [];
        preg_match('/<nav class="news-cat-bar".*?<\/nav>/s', $homeHtml, $catNavMatch);
        $this->assertStringNotContainsString('Tất cả tin', $catNavMatch[0]);
        $this->assertStringNotContainsString('Tòa soạn', $catNavMatch[0]);
        $this->assertStringNotContainsString('Liên hệ', $catNavMatch[0]);
        $this->assertStringContainsString('Kinh doanh', $catNavMatch[0]);

        foreach (['business', 'science', 'education', 'cybersecurity', 'digital-life'] as $newCatSlug) {
            $cat = Category::where('slug', $newCatSlug)->first();
            $this->assertNotNull($cat, "Missing category {$newCatSlug}");
            $this->assertGreaterThanOrEqual(2, Post::published()->where('category_id', $cat->id)->count());
        }

        // Search
        $search = $this->get(route('blogs.index', ['search' => 'giao diện web hiện đại']));
        $search->assertStatus(200)
            ->assertSee('Hướng dẫn từng bước xây dựng giao diện web hiện đại');

        // Article detail increments views_count
        $post = Post::where('slug', 'a-step-by-step-guide-to-building-accessible-carousels')->firstOrFail();
        $initialViews = $post->views_count;

        $detail = $this->get(route('blogs.show', $post->slug));
        $detail->assertStatus(200)
            ->assertSee($post->title)
            ->assertSee('Đã duyệt');

        $this->assertEquals($initialViews + 1, $post->fresh()->views_count);

        // Refreshing the same post in the same session does not inflate views_count
        $this->get(route('blogs.show', $post->slug))->assertStatus(200);
        $this->assertEquals($initialViews + 1, $post->fresh()->views_count);

        // Removed unused language switcher route
        $this->get('/language/switch/en')->assertStatus(404);

        // Public Author profile, About, Contact, Privacy, and RSS feed
        $this->get(route('blogs.author', 'sarah-jenkins'))->assertStatus(200)->assertSee('Trần Thảo Linh');
        $this->get(route('pages.about'))->assertStatus(200)->assertSee('Đội ngũ Biên tập của chúng tôi');
        $this->get(route('pages.contact'))->assertStatus(200)->assertSee('Gửi tin nhắn cho chúng tôi');
        $this->get(route('pages.privacy'))->assertStatus(200)->assertSee('Chính sách bảo mật');
        $this->get(route('rss.feed'))->assertStatus(200)->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    public function test_authentication_registration_and_role_based_access_control(): void
    {
        // Login pages render cleanly without hardcoded is-invalid or external form actions
        $this->get(route('login'))->assertStatus(200)->assertDontSee('themedox.com');
        $this->get(route('author.login'))->assertStatus(200)->assertDontSee('themedox.com');
        $this->get(route('admin.login'))->assertStatus(200)->assertDontSee('themedox.com');

        // Registration creates user with unique username and logs in
        $registerResponse = $this->post(route('register.submit'), [
            'name' => 'Tran Quoc Tuan',
            'email' => 'tuan.test@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $registerResponse->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticated();

        $reader = User::where('email', 'tuan.test@example.com')->firstOrFail();
        $this->assertEquals('tran-quoc-tuan', $reader->username);

        // Reader cannot access Author Studio or Admin Console
        $this->actingAs($reader)->get(route('author.dashboard'))->assertRedirect(route('user.dashboard'));
        $this->actingAs($reader)->get(route('admin.dashboard'))->assertRedirect(route('user.dashboard'));

        // Author can access Author Studio Analytics Dashboard but NOT Admin Console
        $author = User::where('email', 'author@gmail.com')->firstOrFail();
        $this->actingAs($author)->get(route('author.dashboard'))
            ->assertStatus(200)
            ->assertSee('Tổng lượt xem')
            ->assertSee('Lượt yêu thích &amp; Lưu', false)
            ->assertSee('Thống kê tăng trưởng hằng năm')
            ->assertSee('Top bài viết nổi bật nhất')
            ->assertDontSee('Đang chờ duyệt')
            ->assertDontSee('Total Sale')
            ->assertDontSee('backend::translate');

        $this->actingAs($author)->get(route('admin.dashboard'))->assertRedirect(route('author.dashboard'));

        // Admin can access Admin Console
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Hàng đợi Kiểm duyệt Bài viết')
            ->assertDontSee('Total Sale')
            ->assertDontSee('backend::translate');
    }

    public function test_author_post_submission_and_admin_editorial_moderation_workflow(): void
    {
        $author = User::where('email', 'author@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $category = Category::firstOrFail();
        $tag = Tag::firstOrFail();

        // 1. Author submits a new article -> even if 'published' is sent, non-admin is enforced as 'pending'
        $storeResponse = $this->actingAs($author)->post(route('author.posts.store'), [
            'title' => 'Open Source Security Best Practices 2026',
            'language_id' => 1,
            'category_id' => $category->id,
            'summary' => 'A comprehensive guide to securing open-source web applications.',
            'content' => '<h2>Introduction</h2><p>Full article body content for testing.</p>',
            'status' => 'published',
            'tags' => [$tag->id],
        ]);

        $storeResponse->assertRedirect(route('author.posts'));

        $post = Post::where('title', 'Open Source Security Best Practices 2026')->firstOrFail();
        $this->assertEquals('pending', $post->status);
        $this->assertTrue($post->tags->contains($tag->id));

        // Unpublished pending post is hidden from public guest readers (404)
        Auth::logout();
        $this->get(route('blogs.show', $post->slug))->assertStatus(404);

        // 2. Admin rejects the post with an Editorial Review Note
        $this->actingAs($admin)->patch(route('admin.posts.moderate', $post), [
            'status' => 'rejected',
            'rejection_reason' => 'Please add benchmark references in section 2.',
        ])->assertRedirect();

        $this->assertEquals('rejected', $post->fresh()->status);
        $this->assertEquals('Please add benchmark references in section 2.', $post->fresh()->rejection_reason);

        // 3. Admin approves and publishes the post
        $this->actingAs($admin)->patch(route('admin.posts.moderate', $post), [
            'status' => 'published',
        ])->assertRedirect();

        $this->assertEquals('published', $post->fresh()->status);
        $this->assertNotNull($post->fresh()->published_at);

        // Now public guest readers can read the published article
        Auth::logout();
        $this->get(route('blogs.show', $post->slug))->assertStatus(200)->assertSee('Open Source Security Best Practices 2026');
    }

    public function test_reader_comments_bookmarks_contact_and_newsletter_workflows(): void
    {
        $reader = User::where('email', 'user@gmail.com')->firstOrFail();
        $post = Post::published()->firstOrFail();

        // Reader posts a comment
        $this->actingAs($reader)->post(route('blogs.comments.store', $post), [
            'comment' => 'Great open-source implementation with Laravel 13!',
        ])->assertRedirect();

        $this->assertTrue(Comment::where('post_id', $post->id)->where('user_id', $reader->id)->where('comment', 'Great open-source implementation with Laravel 13!')->exists());

        // Reader toggles bookmark
        Bookmark::where('user_id', $reader->id)->where('post_id', $post->id)->delete();
        $this->actingAs($reader)->post(route('blogs.bookmark.toggle', $post))->assertRedirect();
        $this->assertTrue(Bookmark::where('user_id', $reader->id)->where('post_id', $post->id)->exists());

        // Contact form submission
        $this->post(route('pages.contact.submit'), [
            'name' => 'Le Van B',
            'email' => 'levanb@example.com',
            'subject' => 'Feedback on Huit UI',
            'message' => 'The new responsive layout and dark mode work great.',
        ])->assertRedirect();
        $this->assertTrue(ContactMessage::where('email', 'levanb@example.com')->exists());

        // Newsletter subscription
        $this->post(route('newsletter.subscribe'), [
            'email' => 'newreader@example.com',
        ])->assertRedirect();
        $this->assertTrue(Newsletter::where('email', 'newreader@example.com')->exists());
    }

    public function test_admin_category_tag_comment_and_user_management_workflows(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $reader = User::where('email', 'user@gmail.com')->firstOrFail();

        // Admin creates a new category
        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Open Source Hardware',
            'language_id' => 1,
            'order' => 9,
            'show_on_menu' => 1,
        ])->assertRedirect();
        $this->assertTrue(Category::where('slug', 'open-source-hardware')->exists());

        // Admin creates a new tag
        $this->actingAs($admin)->post(route('admin.tags.store'), [
            'name' => 'RISC-V',
        ])->assertRedirect();
        $this->assertTrue(Tag::where('slug', 'risc-v')->exists());

        // Admin updates user status (active -> banned)
        $this->actingAs($admin)->patch(route('admin.users.role', $reader), [
            'role_id' => 3,
            'status' => 'banned',
        ])->assertRedirect();
        $this->assertEquals('banned', $reader->fresh()->status);

        // Banned user cannot log in even with valid password
        Auth::logout();
        $this->post(route('login.submit'), [
            'email' => $reader->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Admin re-activates user and promotes to Author (role_id = 2)
        $this->actingAs($admin)->patch(route('admin.users.role', $reader), [
            'role_id' => 2,
            'status' => 'active',
        ])->assertRedirect();
        $this->assertEquals('active', $reader->fresh()->status);
        $this->assertEquals(2, $reader->fresh()->role_id);

        // Admin updates CMS settings and static pages (with XSS sanitization)
        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'site_name' => 'Huit Enterprise News',
            'site_tagline' => 'Tin tức chuẩn doanh nghiệp',
            'contact_email' => 'contact@huit.edu.vn',
            'contact_phone' => '028 9999 8888',
            'contact_address' => '140 Lê Trọng Tấn, TP.HCM',
            'footer_description' => 'Cổng tin tức doanh nghiệp.',
            'footer_copyright' => 'Huit News Corp.',
            'newsletter_kicker' => 'Bản tin tuần',
            'newsletter_title' => 'Đăng ký nhận bản tin mới',
            'newsletter_desc' => 'Cập nhật mỗi sáng.',
            'about_title' => 'Về Tòa soạn Huit',
            'about_content' => '<p>Nội dung động từ CSDL.</p><script>alert(1)</script>',
            'privacy_title' => 'Điều khoản Huit',
            'privacy_content' => '<p>Chính sách động từ CSDL.</p>',
        ])->assertRedirect();

        $this->get(route('pages.about'))
            ->assertStatus(200)
            ->assertSee('Về Tòa soạn Huit')
            ->assertSee('Nội dung động từ CSDL.')
            ->assertDontSee('<script>alert(1)</script>');

        $this->get(route('pages.privacy'))
            ->assertStatus(200)
            ->assertSee('Điều khoản Huit')
            ->assertSee('Chính sách động từ CSDL.');
    }

    public function test_security_hardening_and_editorial_edge_cases(): void
    {
        // 1. Registering with register_as_author stays Reader (role_id=3) awaiting Admin approval
        $this->post(route('register.submit'), [
            'name' => 'Pending Writer',
            'email' => 'writer.pending@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'register_as_author' => '1',
        ])->assertRedirect(route('user.dashboard'));

        $pendingWriter = User::where('email', 'writer.pending@example.com')->firstOrFail();
        $this->assertEquals(3, $pendingWriter->role_id);
        $this->assertFalse((bool) $pendingWriter->authorProfile?->is_approved);

        // 2. Demo switcher is disabled (404) when not local/testing and APP_DEBUG=false
        $originalEnv = app()->environment();
        config(['app.debug' => false]);
        app()->detectEnvironment(fn () => 'production');
        try {
            $this->get(route('demo.switch', 'admin'))->assertStatus(404);
        } finally {
            app()->detectEnvironment(fn () => $originalEnv);
            config(['app.debug' => true]);
        }

        // 3. Author post content is sanitized against XSS scripts & event handlers
        $author = User::where('email', 'author@gmail.com')->firstOrFail();
        $category = Category::firstOrFail();
        $this->actingAs($author)->post(route('author.posts.store'), [
            'title' => 'Safe Editorial Article',
            'language_id' => 1,
            'category_id' => $category->id,
            'content' => '<h2>Heading</h2><p onclick="alert(1)">Hello</p><script>alert("xss")</script><a href="javascript:alert(1)">Bad</a>',
            'status' => 'draft',
        ])->assertRedirect(route('author.posts'));

        $draftPost = Post::where('title', 'Safe Editorial Article')->firstOrFail();
        $this->assertStringNotContainsString('<script', $draftPost->content);
        $this->assertStringNotContainsString('onclick', $draftPost->content);
        $this->assertStringNotContainsString('javascript:', $draftPost->content);
        $this->assertStringContainsString('<h2>Heading</h2>', $draftPost->content);

        // 4. Author can update and delete own draft; unpublished post cannot receive comments
        $this->actingAs($author)->post(route('blogs.comments.store', $draftPost), [
            'comment' => 'Should not be allowed on draft.',
        ])->assertStatus(404);

        $this->actingAs($author)->put(route('author.posts.update', $draftPost), [
            'title' => 'Safe Editorial Article Updated',
            'language_id' => 1,
            'category_id' => $category->id,
            'content' => '<p>Updated safe content.</p>',
            'status' => 'pending',
        ])->assertRedirect(route('author.posts'));
        $this->assertEquals('Safe Editorial Article Updated', $draftPost->fresh()->title);

        // 5. Cross-post comment parent_id is rejected
        $publishedPosts = Post::published()->take(2)->get();
        $firstPost = $publishedPosts[0];
        $secondPost = $publishedPosts[1];
        $foreignComment = Comment::create([
            'post_id' => $secondPost->id,
            'user_id' => $pendingWriter->id,
            'comment' => 'Comment on second post',
            'status' => 'approved',
        ]);

        $this->actingAs($pendingWriter)->post(route('blogs.comments.store', $firstPost), [
            'comment' => 'Replying across posts',
            'parent_id' => $foreignComment->id,
        ])->assertSessionHasErrors('parent_id');

        // 6. User can create support ticket and see it on Reader Hub
        $this->actingAs($pendingWriter)->post(route('user.tickets.store'), [
            'subject' => 'Need help with profile',
            'priority' => 'high',
            'message' => 'Please review my author request.',
        ])->assertRedirect();

        $this->actingAs($pendingWriter)->get(route('user.dashboard'))
            ->assertStatus(200)
            ->assertSee('Need help with profile');

        // 7. Author can delete own post
        $this->actingAs($author)->delete(route('author.posts.destroy', $draftPost))->assertRedirect();
        $this->assertDatabaseMissing('posts', ['id' => $draftPost->id]);
    }

    public function test_author_studio_full_workspace_pages_work(): void
    {
        $author = User::where('email', 'author@gmail.com')->firstOrFail();
        $otherAuthor = User::where('username', 'david-tran')->firstOrFail();
        $reader = User::where('email', 'user@gmail.com')->firstOrFail();

        // 1. Saved Articles, Profile, Change Password, Comments, Tickets render cleanly
        $this->actingAs($author)->get(route('author.saved'))->assertStatus(200)->assertSee('Bài viết đã lưu');
        $this->actingAs($author)->get(route('author.profile'))->assertStatus(200)->assertSee('Liên kết Mạng xã hội');
        $this->actingAs($author)->get(route('author.password'))->assertStatus(200)->assertSee('Cập nhật mật khẩu');
        $this->actingAs($author)->get(route('author.comments'))->assertStatus(200)->assertSee('Bình luận trên bài viết của tôi');
        $this->actingAs($author)->get(route('author.tickets'))->assertStatus(200)->assertSee('Tạo phiếu hỗ trợ');

        // 2. Author updates own profile & social links
        $this->actingAs($author)->put(route('author.profile.update'), [
            'name' => $author->name,
            'username' => $author->username,
            'designation' => 'Biên tập viên Bảo mật',
            'bio' => 'Tiểu sử cập nhật từ Góc Tác giả.',
            'facebook' => 'https://facebook.com/huitnews',
        ])->assertRedirect();
        $this->assertEquals('Biên tập viên Bảo mật', $author->fresh()->authorProfile->designation);
        $this->assertEquals('https://facebook.com/huitnews', $author->fresh()->authorProfile->facebook);

        // 3. Author views & replies to a comment on own post, and cannot touch another author's comment (403)
        $ownPost = Post::where('user_id', $author->id)->firstOrFail();
        $ownComment = Comment::create([
            'post_id' => $ownPost->id,
            'user_id' => $reader->id,
            'comment' => 'Rất hữu ích cho lập trình viên!',
            'status' => 'pending',
        ]);

        $this->actingAs($author)->get(route('author.comments.show', $ownComment))
            ->assertStatus(200)
            ->assertSee('Rất hữu ích cho lập trình viên!');

        $this->actingAs($author)->post(route('author.comments.reply', $ownComment), [
            'comment' => 'Cảm ơn bạn đã ủng hộ bài viết!',
        ])->assertRedirect();
        $this->assertEquals('approved', $ownComment->fresh()->status);
        $this->assertTrue(Comment::where('parent_id', $ownComment->id)->where('user_id', $author->id)->exists());

        $foreignPost = Post::where('user_id', $otherAuthor->id)->first();
        if ($foreignPost) {
            $foreignComment = Comment::create([
                'post_id' => $foreignPost->id,
                'user_id' => $reader->id,
                'comment' => 'Foreign post comment',
                'status' => 'approved',
            ]);
            $this->actingAs($author)->get(route('author.comments.show', $foreignComment))->assertStatus(403);
        }

        // 4. Author creates ticket, replies, and closes it
        $this->actingAs($author)->get(route('author.tickets.create'))->assertStatus(200);
        $this->actingAs($author)->post(route('author.tickets.store'), [
            'subject' => 'Cần hỗ trợ chỉnh sửa chuyên mục',
            'priority' => 'medium',
            'message' => 'Nhờ ban biên tập kiểm tra lại chuyên mục bài viết.',
        ])->assertRedirect();

        $ticket = Ticket::where('user_id', $author->id)->where('subject', 'Cần hỗ trợ chỉnh sửa chuyên mục')->firstOrFail();
        $this->actingAs($author)->get(route('author.tickets.show', $ticket))
            ->assertStatus(200)
            ->assertSee('Nhờ ban biên tập kiểm tra lại chuyên mục bài viết.');

        $this->actingAs($author)->post(route('author.tickets.reply', $ticket), [
            'message' => 'Bổ sung mã bài viết #12.',
        ])->assertRedirect();
        $this->assertEquals(2, $ticket->replies()->count());

        $this->actingAs($author)->patch(route('author.tickets.close', $ticket))->assertRedirect();
        $this->assertEquals('closed', $ticket->fresh()->status);

        // 5. Bulk posts status change
        $this->actingAs($author)->post(route('author.posts.bulk'), [
            'action' => 'draft',
            'ids' => [$ownPost->id],
        ])->assertRedirect();
        $this->assertEquals('draft', $ownPost->fresh()->status);
    }

    public function test_all_role_boundaries_post_lifecycle_password_and_admin_guards(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $author = User::where('email', 'author@gmail.com')->firstOrFail();
        $otherAuthor = User::where('username', 'david-tran')->firstOrFail();
        $reader = User::where('email', 'user@gmail.com')->firstOrFail();
        $category = Category::firstOrFail();

        // 1. Reader blocked from all new Author workspace & Admin endpoints
        foreach (['author.comments', 'author.saved', 'author.profile', 'author.password', 'author.tickets', 'admin.posts'] as $routeName) {
            $this->actingAs($reader)->get(route($routeName))->assertRedirect(route('user.dashboard'));
        }

        // 2. Author blocked from Admin endpoints & foreign author posts/tickets
        $this->actingAs($author)->put(route('admin.settings.update'), [])->assertRedirect(route('author.dashboard'));
        $foreignPost = Post::where('user_id', $otherAuthor->id)->firstOrFail();
        $this->actingAs($author)->get(route('author.posts.edit', $foreignPost))->assertStatus(403);
        $this->actingAs($author)->delete(route('author.posts.destroy', $foreignPost))->assertStatus(403);

        // Bulk action ignores foreign post IDs cleanly
        $foreignOrigStatus = $foreignPost->status;
        $this->actingAs($author)->post(route('author.posts.bulk'), [
            'action' => 'draft',
            'ids' => [$foreignPost->id],
        ])->assertRedirect();
        $this->assertEquals($foreignOrigStatus, $foreignPost->fresh()->status);

        // 3. Author save_new redirect & video post detection & published status preservation on typo-edit
        $this->actingAs($author)->post(route('author.posts.store'), [
            'title' => 'Video Deep Dive 2026',
            'language_id' => 1,
            'category_id' => $category->id,
            'content' => '<p>Video analysis content.</p>',
            'status' => 'draft',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'submit_action' => 'save_new',
        ])->assertRedirect(route('author.posts.create'));

        $videoPost = Post::where('title', 'Video Deep Dive 2026')->firstOrFail();
        $this->assertEquals('video', $videoPost->post_type);
        $this->assertEquals('embed', $videoPost->video_type);

        $publishedOwn = Post::where('user_id', $author->id)->published()->firstOrFail();
        $this->actingAs($author)->put(route('author.posts.update', $publishedOwn), [
            'title' => $publishedOwn->title.' (Đã sửa)',
            'language_id' => $publishedOwn->language_id,
            'category_id' => $publishedOwn->category_id,
            'content' => $publishedOwn->content,
            'status' => 'published',
        ])->assertRedirect(route('author.posts'));
        $this->assertEquals('published', $publishedOwn->fresh()->status);

        // Author posts category filter
        $this->actingAs($author)->get(route('author.posts', ['category_id' => $category->id]))->assertStatus(200);

        // 4. Author password change validation & login with new password
        $this->actingAs($author)->put(route('author.password.update'), [
            'current_password' => 'wrong-password',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($author)->put(route('author.password.update'), [
            'current_password' => 'password',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect();

        Auth::logout();
        $this->post(route('login.submit'), [
            'email' => $author->email,
            'password' => 'newpass123',
        ])->assertRedirect(route('author.dashboard'));

        // 5. Ticket ownership isolation
        $authorTicket = Ticket::create([
            'user_id' => $author->id,
            'ticket_code' => 'TCK-OWN01',
            'subject' => 'Author only ticket',
            'priority' => 'low',
            'status' => 'open',
        ]);
        $this->actingAs($otherAuthor)->get(route('author.tickets.show', $authorTicket))->assertStatus(403);
        $this->actingAs($otherAuthor)->delete(route('author.tickets.destroy', $authorTicket))->assertStatus(403);

        // 6. Admin self-demotion guard & non-empty category deletion guard
        $this->actingAs($admin)->patch(route('admin.users.role', $admin), [
            'role_id' => 3,
            'status' => 'banned',
        ])->assertRedirect();
        $this->assertEquals(1, $admin->fresh()->role_id);
        $this->assertEquals('active', $admin->fresh()->status);

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))->assertRedirect();
        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        $emptyCat = Category::create([
            'language_id' => 1,
            'name' => 'Temp Empty Category',
            'slug' => 'temp-empty-category',
            'status' => true,
        ]);
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $emptyCat))->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $emptyCat->id]);
    }

    public function test_ckeditor_inline_image_upload_and_figure_sanitization(): void
    {
        /** @var FilesystemAdapter $publicDisk */
        $publicDisk = Storage::fake('public');

        $reader = User::where('email', 'user@gmail.com')->firstOrFail();
        $author = User::where('email', 'author@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $category = Category::firstOrFail();

        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fakeFile = UploadedFile::fake()->createWithContent('inline-photo.png', $tinyPng);

        // Readers cannot upload inline editor images
        $this->actingAs($reader)
            ->post(route('author.media.upload'), ['upload' => $fakeFile])
            ->assertRedirect(route('user.dashboard'));

        // Authors can upload inline images and get a root-relative storage URL
        $response = $this->actingAs($author)
            ->postJson(route('author.media.upload'), ['upload' => $fakeFile]);

        $response->assertStatus(200)
            ->assertJsonStructure(['url']);

        $uploadedUrl = $response->json('url');
        $this->assertStringStartsWith('/storage/uploads/posts/content/', $uploadedUrl);
        $publicDisk->assertExists(ltrim(str_replace('/storage/', '', $uploadedUrl), '/'));
        $this->assertDatabaseHas('media', [
            'user_id' => $author->id,
            'file_name' => 'inline-photo.png',
        ]);

        // Sanitizer keeps <figure> + <figcaption> from CKEditor while stripping <script>
        $htmlContent = '<h2>Mở đầu</h2><figure class="image"><img src="'.$uploadedUrl.'" alt="Minh họa"><figcaption>Ảnh minh họa bài báo</figcaption></figure><script>alert("xss")</script>';
        $this->actingAs($admin)->post(route('author.posts.store'), [
            'title' => 'CKEditor 5 Inline Figure Test',
            'language_id' => 1,
            'category_id' => $category->id,
            'content' => $htmlContent,
            'status' => 'published',
        ])->assertRedirect();

        $post = Post::where('title', 'CKEditor 5 Inline Figure Test')->firstOrFail();
        $this->assertStringContainsString('<figure class="image">', $post->content);
        $this->assertStringContainsString('<figcaption>Ảnh minh họa bài báo</figcaption>', $post->content);
        $this->assertStringNotContainsString('<script>', $post->content);

        $this->get(route('blogs.show', $post->slug))
            ->assertStatus(200)
            ->assertSee('Ảnh minh họa bài báo');
    }

    public function test_reddit_hot_and_wilson_score_ranking_algorithms(): void
    {
        $ranking = app(RankingService::class);
        $baseTime = now()->subHours(25);

        // 1. Reddit Hot (original s = u - d): newer post (25h later) with 20 net votes beats older post with 100 net votes, zero votes = 0, negative net votes < 0
        $oldScore100 = $ranking->redditHotScore(100, $baseTime);
        $newScore20 = $ranking->redditHotScore(20, $baseTime->copy()->addHours(25));
        $this->assertGreaterThan($oldScore100, $newScore20);
        $this->assertSame(0.0, $ranking->redditHotScore(0, $baseTime));
        $this->assertLessThan(0.0, $ranking->redditHotScore(-5, $baseTime));

        // 2. Wilson Score (original u out of u + d): 1/1 (100% tiny sample) must rank LOWER than 90/100 (90% high-volume sample)
        $smallSample = $ranking->wilsonScore(1, 1);
        $provenSample = $ranking->wilsonScore(90, 100);
        $this->assertGreaterThan($smallSample, $provenSample);
        $this->assertSame(0.0, $ranking->wilsonScore(0, 5));
        $this->assertSame(0.0, $ranking->wilsonScore(0, 0));

        // 3. Real-time Upvote / Downvote toggling and score recalculation from post_votes
        $post = Post::published()->whereDoesntHave('votes')->firstOrFail();
        $this->assertSame(0.0, (float) $post->hot_score);
        $this->assertSame(0.0, (float) $post->quality_score);

        // Guest cannot vote -> redirected to login
        $this->post(route('blogs.vote.toggle', $post), ['vote' => PostVote::UPVOTE])
            ->assertRedirect(route('login'));

        $reader = User::where('email', 'user@gmail.com')->firstOrFail();

        // Upvote increases u, hot_score, and quality_score
        $this->actingAs($reader)->post(route('blogs.vote.toggle', $post), [
            'vote' => PostVote::UPVOTE,
        ])->assertRedirect();

        $post->refresh();
        $upvotedHot = $post->hot_score;
        $upvotedWilson = $post->quality_score;
        $this->assertSame(1, $post->upvotes()->count());
        $this->assertSame(0, $post->downvotes()->count());
        $this->assertGreaterThan(0, $upvotedHot);
        $this->assertGreaterThan(0, $upvotedWilson);

        // Switching to Downvote replaces Upvote -> net s becomes -1 (hot_score < 0, quality_score = 0)
        $this->actingAs($reader)->post(route('blogs.vote.toggle', $post), [
            'vote' => PostVote::DOWNVOTE,
        ])->assertRedirect();

        $post->refresh();
        $this->assertSame(0, $post->upvotes()->count());
        $this->assertSame(1, $post->downvotes()->count());
        $this->assertLessThan(0, $post->hot_score);
        $this->assertSame(0.0, (float) $post->quality_score);

        // Clicking Downvote again toggles off the vote cleanly
        $this->actingAs($reader)->post(route('blogs.vote.toggle', $post), [
            'vote' => PostVote::DOWNVOTE,
        ])->assertRedirect();

        $post->refresh();
        $this->assertSame(0, $post->votes()->count());
        $this->assertSame(0.0, (float) $post->hot_score);
        $this->assertSame(0.0, (float) $post->quality_score);

        // Re-apply an upvote and verify blog-details renders real vote buttons & counts
        $this->actingAs($reader)->post(route('blogs.vote.toggle', $post), [
            'vote' => PostVote::UPVOTE,
        ])->assertRedirect();
        $this->actingAs($reader)->get(route('blogs.show', $post->slug))
            ->assertStatus(200)
            ->assertSee('Upvote (1)')
            ->assertSee('Downvote (0)');

        // 4. Homepage personalized/Wilson section & /blogs algorithmic sorts return 200
        $this->actingAs($reader)->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Đề xuất dành cho bạn')
            ->assertDontSee('• phút');

        $this->get(route('blogs.index', ['sort' => 'hot']))
            ->assertStatus(200)
            ->assertSee('Thịnh hành');

        $this->get(route('blogs.index', ['sort' => 'best']))
            ->assertStatus(200)
            ->assertSee('Chất lượng nhất');

        // 5. Persisted approved_at & lifetime_minutes in database from Admin approval
        $author = User::where('email', 'author@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($author)->post(route('author.posts.store'), [
            'title' => 'Lifetime Tracking Post',
            'language_id' => 1,
            'category_id' => $category->id,
            'content' => '<p>Testing persisted DB lifetime column.</p>',
            'status' => 'pending',
        ])->assertRedirect();

        $pending = Post::where('title', 'Lifetime Tracking Post')->firstOrFail();
        $this->assertNull($pending->approved_at);
        $this->assertEquals(0, $pending->lifetime_minutes);

        $this->actingAs($admin)->patch(route('admin.posts.moderate', $pending), [
            'status' => 'published',
        ])->assertRedirect();

        $pending->refresh();
        $this->assertNotNull($pending->approved_at);

        // Simulate 125 minutes elapsed since Admin approval and sync persisted DB column
        $pending->forceFill(['approved_at' => now()->subMinutes(125)])->saveQuietly();
        Post::syncApprovedLifetimes();

        $pending->refresh();
        $this->assertGreaterThanOrEqual(125, $pending->lifetime_minutes);
        $this->assertEquals('2 giờ', $pending->lifetime_text);
    }

    public function test_google_oauth_social_accounts_contact_email_and_follow_notifications(): void
    {
        Mail::fake();

        // 1. Friendly guard when Google OAuth keys are not yet configured
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);
        $this->get(route('social.redirect', 'google'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        // 2. First-time Google OAuth login creates passwordless User + SocialAccount row
        $googleUser = new class
        {
            public string $token = 'fake-access-token';

            public ?string $refreshToken = null;

            public function getId(): string
            {
                return 'google-sub-999';
            }

            public function getEmail(): string
            {
                return 'oauth.reader@gmail.com';
            }

            public function getName(): string
            {
                return 'Google Reader';
            }

            public function getNickname(): ?string
            {
                return null;
            }

            public function getAvatar(): ?string
            {
                return 'https://lh3.googleusercontent.com/a/demo-avatar';
            }
        };

        /** @var MockInterface&Provider $providerMock */
        $providerMock = Mockery::mock(Provider::class);
        $providerMock->shouldReceive('redirectUrl')->andReturnSelf();
        $providerMock->shouldReceive('user')->andReturn($googleUser);
        Socialite::shouldReceive('driver')->with('google')->andReturn($providerMock);

        $this->get(route('social.callback', 'google'))->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticated();

        $oauthUser = User::where('email', 'oauth.reader@gmail.com')->firstOrFail();
        $this->assertNull($oauthUser->getRawOriginal('password'));
        $this->assertDatabaseHas('social_accounts', [
            'user_id' => $oauthUser->id,
            'provider' => 'google',
            'provider_id' => 'google-sub-999',
        ]);

        // 3. Feedback on /contact links user_id AND emails newsroom with replyTo
        $this->actingAs($oauthUser)->post(route('pages.contact.submit'), [
            'name' => $oauthUser->name,
            'email' => $oauthUser->email,
            'subject' => 'Góp ý từ độc giả Google',
            'message' => 'Trang báo tải rất nhanh và dễ theo dõi.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'user_id' => $oauthUser->id,
            'email' => 'oauth.reader@gmail.com',
            'subject' => 'Góp ý từ độc giả Google',
        ]);
        Mail::assertSent(ContactFeedbackMail::class, function ($mail) {
            return $mail->hasReplyTo('oauth.reader@gmail.com');
        });

        // 4. Follow BOTH Author & Category -> single deduplicated email on first Admin approval
        $author = User::where('email', 'author@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $category = Category::where('slug', 'technology')->firstOrFail();

        $this->actingAs($oauthUser)->post(route('subscriptions.author.toggle', $author))->assertRedirect();
        $this->actingAs($oauthUser)->post(route('subscriptions.category.toggle', $category))->assertRedirect();
        $this->actingAs($oauthUser)->get(route('user.dashboard'))
            ->assertStatus(200)
            ->assertSee($author->name)
            ->assertSee($category->name);

        // Author submits pending post -> no email sent yet
        $this->actingAs($author)->post(route('author.posts.store'), [
            'title' => 'New Alert Story 2026',
            'language_id' => 1,
            'category_id' => $category->id,
            'content' => '<p>Important breaking news story.</p>',
            'status' => 'pending',
        ])->assertRedirect();
        Mail::assertNotSent(NewArticlePublishedMail::class);

        // Admin approves & publishes -> 1 deduplicated email sent and notified_at recorded
        $story = Post::where('title', 'New Alert Story 2026')->firstOrFail();
        $this->actingAs($admin)->patch(route('admin.posts.moderate', $story), [
            'status' => 'published',
        ])->assertRedirect();

        Mail::assertSent(NewArticlePublishedMail::class, 1);
        $this->assertNotNull($story->fresh()->notified_at);

        // Unsubscribe token disables subscription cleanly
        $sub = Subscription::where('email', 'oauth.reader@gmail.com')->firstOrFail();
        $this->get(route('subscriptions.unsubscribe', $sub->unsubscribe_token))->assertRedirect(route('home'));
        $this->assertFalse($sub->fresh()->is_active);
    }

    public function test_forgot_and_reset_password_end_to_end_workflow(): void
    {
        Mail::fake();

        $this->get(route('password.request'))->assertStatus(200)->assertSee('Quên mật khẩu');

        // Unknown email fails cleanly
        $this->post(route('password.email'), ['email' => 'missing@example.com'])
            ->assertSessionHasErrors('email');
        Mail::assertNothingSent();

        // Active user receives reset token email
        $reader = User::where('email', 'user@gmail.com')->firstOrFail();
        $this->post(route('password.email'), ['email' => $reader->email])
            ->assertRedirect()
            ->assertSessionHas('status');

        $capturedUrl = '';
        Mail::assertSent(ResetPasswordMail::class, function (ResetPasswordMail $mail) use (&$capturedUrl, $reader) {
            $capturedUrl = $mail->resetUrl;

            return $mail->hasTo($reader->email);
        });

        $this->assertNotEmpty($capturedUrl);
        parse_str((string) parse_url($capturedUrl, PHP_URL_QUERY), $query);
        $pathSegments = explode('/', trim((string) parse_url($capturedUrl, PHP_URL_PATH), '/'));
        $token = end($pathSegments);

        $this->get(route('password.reset', ['token' => $token, 'email' => $query['email'] ?? '']))
            ->assertStatus(200)
            ->assertSee('Đặt lại mật khẩu mới');

        // Wrong token rejected
        $this->post(route('password.update'), [
            'token' => 'wrong-token-value',
            'email' => $reader->email,
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertSessionHasErrors('email');

        // Expired token (> 60 minutes) rejected and purged
        DB::table('password_reset_tokens')
            ->where('email', $reader->email)
            ->update(['created_at' => now()->subMinutes(65)]);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $reader->email,
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $reader->email]);

        // Re-request fresh token and reset password cleanly
        $this->post(route('password.email'), ['email' => $reader->email])->assertSessionHas('status');
        $freshUrl = '';
        Mail::assertSent(ResetPasswordMail::class, 2);
        $sent = Mail::sent(ResetPasswordMail::class)->last();
        $freshUrl = $sent->resetUrl;
        $freshSegments = explode('/', trim((string) parse_url($freshUrl, PHP_URL_PATH), '/'));
        $freshToken = end($freshSegments);

        $this->post(route('password.update'), [
            'token' => $freshToken,
            'email' => $reader->email,
            'password' => 'SecretNew99',
            'password_confirmation' => 'SecretNew99',
        ])->assertRedirect(route('login'))->assertSessionHas('success');

        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $reader->email]);
        $this->assertTrue(Hash::check('SecretNew99', $reader->fresh()->password));
    }

    public function test_s3_media_storage_demo_toggle_and_refactored_portals(): void
    {
        // 1. HUIT_DEMO_ENABLED=false hides demo bar & locks /demo-switch even in local/testing
        config(['huit.demo.enabled' => false]);
        $this->get(route('home'))->assertStatus(200)->assertDontSee('huit-demo-bar');
        $this->get(route('login'))->assertStatus(200)->assertDontSee('data-demo-email');
        $this->get(route('demo.switch', 'admin'))->assertStatus(404);
        config(['huit.demo.enabled' => true]);

        // 2. S3 mode upload & deletion via MediaStorage
        /** @var FilesystemAdapter $s3Disk */
        $s3Disk = Storage::fake('s3', ['url' => 'https://cdn.example.test/news-media']);
        config([
            'filesystems.default' => 's3',
            'filesystems.disks.s3.url' => 'https://cdn.example.test/news-media',
        ]);

        $author = User::where('email', 'author@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $reader = User::where('email', 'user@gmail.com')->firstOrFail();

        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fakeImg = UploadedFile::fake()->createWithContent('cloud-photo.png', $tinyPng);

        $res = $this->actingAs($author)->postJson(route('author.media.upload'), ['upload' => $fakeImg]);
        $res->assertStatus(200);
        $url = $res->json('url');
        $this->assertStringStartsWith('https://cdn.example.test/news-media/uploads/posts/content/', $url);

        $relative = str_replace('https://cdn.example.test/news-media/', '', $url);
        $s3Disk->assertExists($relative);
        MediaStorage::delete($url);
        $s3Disk->assertMissing($relative);

        // 3. Refactored views & partials render cleanly across all portals
        $this->get(route('register'))->assertStatus(200)->assertSee('password_confirmation');
        $this->actingAs($reader)->get(route('user.dashboard'))
            ->assertStatus(200)
            ->assertSee('tab-reader-library')
            ->assertSee('tab-reader-support')
            ->assertSee('tab-reader-profile');
        $this->actingAs($author)->get(route('author.dashboard'))
            ->assertStatus(200)
            ->assertSee('author-charts.js');
        $this->actingAs($author)->get(route('author.posts.create'))
            ->assertStatus(200)
            ->assertSee('data-upload-url');
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('tab-admin-pending')
            ->assertSee('tab-admin-taxonomy')
            ->assertSee('tab-admin-feedback')
            ->assertSee('tab-admin-users')
            ->assertSee('tab-admin-settings')
            ->assertSee('data-upload-url');
    }
}
