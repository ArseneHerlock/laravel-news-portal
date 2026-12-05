<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['role_id', 'name', 'username', 'email', 'password', 'phone', 'avatar', 'bio', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function authorProfile(): HasOne
    {
        return $this->hasOne(AuthorProfile::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function postVotes(): HasMany
    {
        return $this->hasMany(PostVote::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function socialAccounts(): HasMany
    {
        return $this->hasMany(SocialAccount::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function followers(): MorphMany
    {
        return $this->morphMany(Subscription::class, 'followable');
    }

    public function roleName(): string
    {
        return $this->role?->name ?? UserRole::USER->value;
    }

    public function getAvatarUrlAttribute(): string
    {
        $path = $this->avatar ?: config('huit.defaults.avatar_user', 'assets/img/avatar-user.jpg');
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return asset($path);
    }

    public function isAdmin(): bool
    {
        return $this->roleName() === UserRole::ADMIN->value;
    }

    public function isAuthor(): bool
    {
        return $this->roleName() === UserRole::AUTHOR->value;
    }

    public function isUser(): bool
    {
        return $this->roleName() === UserRole::USER->value;
    }

    public function dashboardRoute(): string
    {
        if ($this->isAdmin()) {
            return route('admin.dashboard');
        }
        if ($this->isAuthor()) {
            return route('author.dashboard');
        }

        return route('user.dashboard');
    }
}
