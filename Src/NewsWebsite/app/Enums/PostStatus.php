<?php

namespace App\Enums;

enum PostStatus: string
{
    case PUBLISHED = 'published';
    case PENDING = 'pending';
    case DRAFT = 'draft';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::PUBLISHED => 'Đã xuất bản',
            self::PENDING => 'Chờ duyệt',
            self::DRAFT => 'Bản nháp',
            self::REJECTED => 'Bị từ chối',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return array_column(
            array_map(fn (self $s) => ['k' => $s->value, 'v' => $s->label()], self::cases()),
            'v',
            'k'
        );
    }
}
