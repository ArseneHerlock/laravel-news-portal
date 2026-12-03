<?php

use App\Http\Controllers\AdminPortalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorPortalController;
use App\Http\Controllers\AuthorWorkspaceController;
use App\Http\Controllers\PublicNewsController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserPortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public News & Editorial Portal Routes (Member 2 Scope)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicNewsController::class, 'index'])->name('home');
Route::get('/blogs', [PublicNewsController::class, 'blogs'])->name('blogs.index');
Route::get('/blog/{slug?}', [PublicNewsController::class, 'show'])->name('blogs.show');
Route::get('/author-profile/{username?}', [PublicNewsController::class, 'author'])->name('blogs.author');

Route::get('/about', [PublicNewsController::class, 'about'])->name('pages.about');
Route::get('/contact', [PublicNewsController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [PublicNewsController::class, 'submitContact'])
    ->middleware('throttle:5,1')
    ->name('pages.contact.submit');
Route::get('/privacy-policy', [PublicNewsController::class, 'privacyPolicy'])->name('pages.privacy');

Route::post('/newsletter/subscribe', [PublicNewsController::class, 'subscribeNewsletter'])
    ->middleware('throttle:5,1')
    ->name('newsletter.subscribe');
Route::post('/follow/author/{author}', [SubscriptionController::class, 'toggleAuthor'])
    ->middleware('throttle:20,1')
    ->name('subscriptions.author.toggle');
Route::post('/follow/category/{category}', [SubscriptionController::class, 'toggleCategory'])
    ->middleware('throttle:20,1')
    ->name('subscriptions.category.toggle');
Route::get('/unsubscribe/{token}', [SubscriptionController::class, 'unsubscribe'])
    ->name('subscriptions.unsubscribe');
Route::get('/rss.xml', [PublicNewsController::class, 'rssFeed'])->name('rss.feed');

/*
|--------------------------------------------------------------------------
| Authentication & Role Switching Routes (Member 1 Scope)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showUserLogin'])->name('login');
Route::get('/user/login', [AuthController::class, 'showUserLogin'])->name('user.login');
Route::get('/author/login', [AuthController::class, 'showAuthorLogin'])->name('author.login');
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::get('/user/register', [AuthController::class, 'showRegister'])->name('user.register');
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:5,1')
    ->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/demo-switch/{role}', [AuthController::class, 'demoSwitch'])->name('demo.switch');

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
    ->middleware('throttle:15,1')
    ->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->middleware('throttle:15,1')
    ->name('social.callback');

/*
|--------------------------------------------------------------------------
| Authenticated Reader Interactions & User Portal Routes (Member 1 & 3 Scope)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect(auth()->user()->dashboardRoute()))->name('dashboard');

    Route::post('/blog/{post}/comments', [PublicNewsController::class, 'storeComment'])
        ->middleware('throttle:10,1')
        ->name('blogs.comments.store');
    Route::post('/blog/{post}/bookmark', [PublicNewsController::class, 'toggleBookmark'])
        ->middleware('throttle:30,1')
        ->name('blogs.bookmark.toggle');

    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserPortalController::class, 'dashboard'])->name('dashboard');
        Route::put('/profile', [UserPortalController::class, 'updateProfile'])->name('profile.update');
        Route::put('/password', [UserPortalController::class, 'updatePassword'])->name('password.update');
        Route::post('/request-author', [UserPortalController::class, 'requestAuthorRole'])->name('request-author');
        Route::post('/tickets', [UserPortalController::class, 'storeTicket'])->name('tickets.store');
    });
});

/*
|--------------------------------------------------------------------------
| Author Studio Routes (Member 3 Scope - Accessible to Authors & Admins)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:author,admin'])->prefix('author')->name('author.')->group(function () {
    Route::get('/dashboard', [AuthorPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/posts', [AuthorPortalController::class, 'posts'])->name('posts');
    Route::post('/posts/bulk-action', [AuthorPortalController::class, 'bulkPosts'])->name('posts.bulk');
    Route::get('/posts/create', [AuthorPortalController::class, 'create'])->name('posts.create');
    Route::post('/posts', [AuthorPortalController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [AuthorPortalController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [AuthorPortalController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [AuthorPortalController::class, 'destroy'])->name('posts.destroy');
    Route::post('/media/upload', [AuthorPortalController::class, 'uploadEditorImage'])
        ->middleware('throttle:20,1')
        ->name('media.upload');

    // Blog Comments Management
    Route::get('/comments', [AuthorWorkspaceController::class, 'comments'])->name('comments');
    Route::get('/comments/{comment}', [AuthorWorkspaceController::class, 'showComment'])->name('comments.show');
    Route::patch('/comments/{comment}/moderate', [AuthorWorkspaceController::class, 'moderateComment'])->name('comments.moderate');
    Route::post('/comments/{comment}/reply', [AuthorWorkspaceController::class, 'replyComment'])->name('comments.reply');
    Route::delete('/comments/{comment}', [AuthorWorkspaceController::class, 'destroyComment'])->name('comments.destroy');

    // Saved Articles (Editorial Wishlist equivalent), Author Profile, Password & Support Tickets
    Route::get('/saved', [AuthorWorkspaceController::class, 'savedPosts'])->name('saved');
    Route::get('/profile', [AuthorWorkspaceController::class, 'editProfile'])->name('profile');
    Route::put('/profile', [AuthorWorkspaceController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [AuthorWorkspaceController::class, 'editPassword'])->name('password');
    Route::put('/change-password', [AuthorWorkspaceController::class, 'updatePassword'])->name('password.update');

    Route::get('/tickets', [AuthorWorkspaceController::class, 'tickets'])->name('tickets');
    Route::get('/tickets/create', [AuthorWorkspaceController::class, 'createTicket'])->name('tickets.create');
    Route::post('/tickets', [AuthorWorkspaceController::class, 'storeTicket'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [AuthorWorkspaceController::class, 'showTicket'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [AuthorWorkspaceController::class, 'replyTicket'])->name('tickets.reply');
    Route::patch('/tickets/{ticket}/close', [AuthorWorkspaceController::class, 'closeTicket'])->name('tickets.close');
    Route::delete('/tickets/{ticket}', [AuthorWorkspaceController::class, 'destroyTicket'])->name('tickets.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Console Routes (Member 4 Scope - Accessible to Admins)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/posts', [AdminPortalController::class, 'posts'])->name('posts');
    Route::patch('/posts/{post}/moderate', [AdminPortalController::class, 'moderatePost'])->name('posts.moderate');
    Route::post('/posts/bulk-action', [AdminPortalController::class, 'bulkAction'])->name('posts.bulk');

    Route::post('/categories', [AdminPortalController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminPortalController::class, 'destroyCategory'])->name('categories.destroy');

    Route::post('/tags', [AdminPortalController::class, 'storeTag'])->name('tags.store');
    Route::delete('/tags/{tag}', [AdminPortalController::class, 'destroyTag'])->name('tags.destroy');

    Route::patch('/comments/{comment}/moderate', [AdminPortalController::class, 'moderateComment'])->name('comments.moderate');
    Route::delete('/comments/{comment}', [AdminPortalController::class, 'destroyComment'])->name('comments.destroy');

    Route::patch('/users/{user}/role', [AdminPortalController::class, 'updateUserRole'])->name('users.role');
    Route::patch('/messages/{message}/read', [AdminPortalController::class, 'markMessageRead'])->name('messages.read');
    Route::put('/settings', [AdminPortalController::class, 'updateSettings'])->name('settings.update');
});
