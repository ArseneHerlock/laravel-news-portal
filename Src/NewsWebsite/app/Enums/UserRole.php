<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case AUTHOR = 'author';
    case USER = 'user';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Quản trị viên',
            self::AUTHOR => 'Tác giả / Biên tập',
            self::USER => 'Độc giả',
        };
    }

    /**
     * @return list<string>
     */
    public static function editorialValues(): array
    {
        return [self::ADMIN->value, self::AUTHOR->value];
    }
}
