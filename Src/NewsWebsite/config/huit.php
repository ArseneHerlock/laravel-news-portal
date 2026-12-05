<?php

return [
    'limits' => [
        'menu_categories' => 11,
        'home_featured' => 5,
        'home_breaking' => 5,
        'home_latest' => 8,
        'home_popular' => 6,
        'home_recommended' => 6,
        'blogs_per_page' => 6,
        'author_posts_per_page' => 6,
        'portal_posts_per_page' => 10,
        'related_posts' => 3,
        'sidebar_recent' => 4,
        'rss_feed' => 20,
        'admin_pending_preview' => 10,
        'admin_recent_items' => 8,
        'admin_messages_preview' => 6,
        'author_recent_posts' => 8,
        'author_recent_comments' => 6,
    ],

    'reading_wpm' => 200,
    'speech_locale' => 'vi-VN',

    'ranking' => [
        'reddit_epoch' => 1134028003,      // Classic Reddit epoch: Dec 8, 2005 UTC
        'reddit_decay_seconds' => 45000,   // 12.5 hours per log10 order of magnitude
        'wilson_z' => 1.96,                // 95% confidence interval z-score
        'hot_weights' => [
            'view' => 1,
            'bookmark' => 15,
            'comment' => 10,
        ],
        'quality_weights' => [
            'bookmark' => 3,
            'comment' => 2,
        ],
    ],

    'defaults' => [
        'post_image' => 'assets/img/newsroom.jpg',
        'avatar_user' => 'assets/img/avatar-user.jpg',
        'avatar_author' => 'assets/img/avatar-author.jpg',
        'ad_banner' => 'assets/img/ad-banner.jpg',
        'about_image' => 'assets/img/newsroom.jpg',
        'contact_image' => 'assets/img/contact-desk.jpg',
        'settings' => [
            'site_name' => 'Huit — Cổng Tin Tức & Tạp Chí',
            'site_tagline' => 'Tin tức Công nghệ, Phần mềm Nguồn mở & Phân tích Chuyên sâu',
            'contact_email' => 'toasoan@huit-news.vn',
            'contact_phone' => '+84 (028) 3899-2026',
            'contact_address' => 'Phòng Lab Mã nguồn mở, TP. Hồ Chí Minh, Việt Nam',
            'footer_description' => 'Huit là nền tảng xuất bản báo điện tử đa vai trò xây dựng bằng Laravel, TiDB Cloud và Bootstrap 5.',
            'footer_copyright' => 'Huit News — Báo Điện Tử Đa Vai Trò (Giấy phép MIT).',
            'newsletter_kicker' => 'Điểm tin sáng',
            'newsletter_title' => 'Rương bản tin Huit hằng ngày',
            'newsletter_desc' => 'Nhận các bài phân tích công nghệ và tin tức nổi bật qua email.',
            'about_image' => 'assets/img/newsroom.jpg',
            'contact_image' => 'assets/img/contact-desk.jpg',
        ],
    ],

    'demo' => [
        'enabled' => env('HUIT_DEMO_ENABLED'),
        'password' => env('HUIT_DEMO_PASSWORD', 'password'),
        'accounts' => [
            'admin' => env('HUIT_DEMO_ADMIN_EMAIL', 'admin@gmail.com'),
            'author' => env('HUIT_DEMO_AUTHOR_EMAIL', 'author@gmail.com'),
            'user' => env('HUIT_DEMO_USER_EMAIL', 'user@gmail.com'),
        ],
    ],
];
