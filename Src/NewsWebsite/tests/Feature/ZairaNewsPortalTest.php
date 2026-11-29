<?php

namespace Tests\Feature;

use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Newsletter;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ZairaNewsPortalTest extends TestCase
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
            ->assertSee('Tin tức mới nhất')
            ->assertSee('id="menu-primary-menu"', false)
            ->assertDontSee('zaira.themedox.com');

        // Blog listing & Category filtering
        $blogs = $this->get(route('blogs.index', ['category' => 'cong-nghe']));
        $blogs->assertStatus(200)
            ->assertSee('Công nghệ');

        // Search
        $search = $this->get(route('blogs.index', ['search' => 'Accessibility']));
        $search->assertStatus(200)
            ->assertSee('Hướng dẫn xây dựng giao diện Web chuẩn Accessibility');

        // Article detail increments views_count
        $post = Post::where('slug', 'huong-dan-xay-dung-giao-dien-web-chuan-accessibility')->firstOrFail();
        $initialViews = $post->views_count;

        $detail = $this->get(route('blogs.show', $post->slug));
        $detail->assertStatus(200)
            ->assertSee($post->title)
            ->assertSee('phút đọc');

        $this->assertEquals($initialViews + 1, $post->fresh()->views_count);

        // Public Author profile, About, Contact, Privacy, and RSS feed
        $this->get(route('blogs.author', 'tran-thi-tac-gia'))->assertStatus(200)->assertSee('Trần Thị Tác Giả');
        $this->get(route('pages.about'))->assertStatus(200)->assertSee('Hệ thống Xuất bản Tin tức Đa vai trò Zaira');
        $this->get(route('pages.contact'))->assertStatus(200)->assertSee('Vị trí Tòa soạn');
        $this->get(route('pages.privacy'))->assertStatus(200)->assertSee('Chính sách Bảo mật');
        $this->get(route('rss.feed'))->assertStatus(200)->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    public function test_authentication_registration_and_role_based_access_control(): void
    {
        // Login pages render cleanly without hardcoded is-invalid or external form actions
        $this->get(route('login'))->assertStatus(200)->assertDontSee('zaira.themedox.com');
        $this->get(route('author.login'))->assertStatus(200)->assertDontSee('zaira.themedox.com');
        $this->get(route('admin.login'))->assertStatus(200)->assertDontSee('zaira.themedox.com');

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
        $this->get(route('home'))->assertOk()->assertSee('<strong class="header-login-label">Tran Quoc Tuan</strong>', false);

        // Reader cannot access Author Studio or Admin Console
        $this->actingAs($reader)->get(route('author.dashboard'))->assertRedirect(route('user.dashboard'));
        $this->actingAs($reader)->get(route('admin.dashboard'))->assertRedirect(route('user.dashboard'));

        // Author can access Author Studio but NOT Admin Console
        $author = User::where('email', 'author@gmail.com')->firstOrFail();
        $this->actingAs($author)->get(route('author.dashboard'))
            ->assertStatus(200)
            ->assertSee('Đã xuất bản')
            ->assertDontSee('Total Sale')
            ->assertDontSee('backend::translate');

        $this->actingAs($author)->get(route('author.posts'))->assertOk();
        $this->actingAs($author)->get(route('author.posts.create'))->assertOk();

        $this->actingAs($author)->get(route('admin.dashboard'))->assertRedirect(route('author.dashboard'));

        // Admin can access Admin Console
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Hàng chờ Kiểm duyệt')
            ->assertDontSee('Total Sale')
            ->assertDontSee('backend::translate');

        foreach (['admin.posts', 'admin.categories', 'admin.comments', 'admin.users', 'admin.messages', 'admin.tickets'] as $adminRoute) {
            $this->actingAs($admin)->get(route($adminRoute))->assertOk();
        }

        $this->actingAs($reader)->get(route('user.dashboard'))->assertOk();
        $this->actingAs($reader)->get(route('user.settings'))->assertOk();
        $this->actingAs($reader)->get(route('user.apply-author'))->assertOk();
    }

    public function test_reader_profile_password_and_author_application_workflows(): void
    {
        $reader = User::where('email', 'user@gmail.com')->firstOrFail();

        $this->actingAs($reader)->get(route('user.settings'))->assertOk();
        $this->put(route('user.profile.update'), [
            'name' => 'Pham Minh Tuan Updated',
            'phone' => '0900000000',
            'bio' => 'Reader profile updated for verification.',
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $reader->id, 'name' => 'Pham Minh Tuan Updated', 'phone' => '0900000000']);

        $this->put(route('user.password.update'), [
            'current_password' => 'password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect();
        $this->post(route('login.submit'), ['email' => $reader->email, 'password' => 'new-password-123'])
            ->assertRedirect(route('user.dashboard'));

        $this->get(route('user.apply-author'))->assertOk();
        $this->post(route('user.request-author'), [
            'designation' => 'Phóng viên Công nghệ',
            'about' => 'Tôi viết về công nghệ và phần mềm mã nguồn mở.',
        ])->assertRedirect();
        $this->assertDatabaseHas('author_profiles', ['user_id' => $reader->id, 'is_approved' => false]);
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
        auth()->logout();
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
        auth()->logout();
        $this->get(route('blogs.show', $post->slug))->assertStatus(200)->assertSee('Open Source Security Best Practices 2026');

        $this->actingAs($author)->get(route('author.posts.edit', $post))->assertOk();
        $this->put(route('author.posts.update', $post), [
            'title' => 'Open Source Security Best Practices 2026',
            'language_id' => $post->language_id,
            'category_id' => $post->category_id,
            'summary' => 'Updated editorial summary for the article.',
            'content' => '<p>Updated article body for the edit workflow.</p>',
            'status' => 'published',
            'tags' => [$tag->id],
        ])->assertRedirect(route('author.posts'));
        $this->assertSame('Updated editorial summary for the article.', $post->fresh()->summary);

        $this->delete(route('author.posts.destroy', $post))->assertRedirect();
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);

        // Admin bulk actions update selected posts and can publish them again.
        $bulkPost = Post::published()->firstOrFail();
        $this->actingAs($admin)->post(route('admin.posts.bulk'), [
            'action' => 'draft',
            'ids' => (string) $bulkPost->id,
        ])->assertRedirect();
        $this->assertSame('draft', $bulkPost->fresh()->status);
        $this->post(route('admin.posts.bulk'), [
            'action' => 'publish',
            'ids' => (string) $bulkPost->id,
        ])->assertRedirect();
        $this->assertSame('published', $bulkPost->fresh()->status);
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
            'subject' => 'Feedback on Zaira UI',
            'message' => 'The new responsive layout and dark mode work great.',
        ])->assertRedirect();
        $this->assertTrue(ContactMessage::where('email', 'levanb@example.com')->exists());

        // Newsletter subscription
        $this->post(route('newsletter.subscribe'), [
            'email' => 'newreader@example.com',
        ])->assertRedirect();
        $this->assertTrue(Newsletter::where('email', 'newreader@example.com')->exists());

        // Reader can create a ticket and continue the conversation from their dashboard.
        $this->actingAs($reader)->post(route('user.tickets.store'), [
            'subject' => 'Cannot update my profile',
            'priority' => 'medium',
            'message' => 'The profile form returns an error when I save my phone number.',
        ])->assertRedirect();

        $ticket = $reader->tickets()->where('subject', 'Cannot update my profile')->firstOrFail();
        $this->get(route('user.dashboard'))->assertOk()->assertSee($ticket->ticket_code);
        $this->post(route('user.tickets.reply', $ticket), ['message' => 'I can reproduce this in Chrome.'])->assertRedirect();
        $this->assertDatabaseHas('ticket_replies', ['ticket_id' => $ticket->id, 'message' => 'I can reproduce this in Chrome.']);

        // Administrators can view, reply to, and close tickets.
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.tickets'))->assertOk()->assertSee($ticket->ticket_code);
        $this->post(route('admin.tickets.reply', $ticket), ['message' => 'We are investigating this issue.'])->assertRedirect();
        $this->patch(route('admin.tickets.status', $ticket), ['status' => 'closed'])->assertRedirect();
        $this->assertEquals('closed', $ticket->fresh()->status);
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

        $tag = Tag::where('slug', 'risc-v')->firstOrFail();
        $this->delete(route('admin.tags.destroy', $tag))->assertRedirect();
        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);

        $category = Category::where('slug', 'open-source-hardware')->firstOrFail();
        $this->delete(route('admin.categories.destroy', $category))->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);

        $comment = Comment::firstOrFail();
        $comment->update(['status' => 'pending']);
        $this->actingAs($admin)->patch(route('admin.comments.moderate', $comment), ['status' => 'approved'])->assertRedirect();
        $this->assertSame('approved', $comment->fresh()->status);
        $this->delete(route('admin.comments.destroy', $comment))->assertRedirect();
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);

        $message = ContactMessage::firstOrFail();
        $this->get(route('admin.messages'))->assertOk();
        $this->patch(route('admin.messages.read', $message))->assertRedirect();
        $this->assertTrue($message->fresh()->is_read);

        // Admin updates user status (active -> banned)
        $this->actingAs($admin)->patch(route('admin.users.role', $reader), [
            'role_id' => 3,
            'status' => 'banned',
        ])->assertRedirect();
        $this->assertEquals('banned', $reader->fresh()->status);

        // Banned user cannot log in
        auth()->logout();
        $this->post(route('login.submit'), [
            'email' => $reader->email,
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        // Admin re-activates user and promotes to Author (role_id = 2)
        $this->actingAs($admin)->patch(route('admin.users.role', $reader), [
            'role_id' => 2,
            'status' => 'active',
        ])->assertRedirect();
        $this->assertEquals('active', $reader->fresh()->status);
        $this->assertEquals(2, $reader->fresh()->role_id);
        $this->assertTrue($reader->fresh()->authorProfile->is_approved);

        // Demoting an author resets approval so the reader can apply again.
        $this->actingAs($admin)->patch(route('admin.users.role', $reader), [
            'role_id' => 3,
            'status' => 'active',
        ])->assertRedirect();
        $this->assertFalse($reader->fresh()->authorProfile->is_approved);
    }
}
