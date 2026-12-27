<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name', 'slug', 'icon', 'primary', 'sort_order', 'user_id',
    ];

    /**
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Order primary categories first in the order set by the admin, then users' own categories by id.
     *
     * @param  Builder<Category>  $query
     */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderByDesc('primary')->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Get the position after the last primary category.
     */
    public static function nextSortOrder(): int
    {
        return (int) static::query()->where('primary', true)->max('sort_order') + 1;
    }

    /**
     * Build the category slug. Custom categories get a user suffix so the slug is unique per user.
     */
    public static function makeSlug(string $name, ?int $userId): string
    {
        return $userId === null ? Str::slug($name) : Str::slug($name).'_'.$userId;
    }

    /**
     * Determine whether the user already has a category whose slug matches the given name.
     * A null user checks the categories that belong to no one.
     */
    public static function slugExistsForUser(string $name, ?int $userId, ?int $ignoreCategoryId = null): bool
    {
        return static::query()
            ->where('slug', static::makeSlug($name, $userId))
            ->where('user_id', $userId)
            ->when($ignoreCategoryId, fn (Builder $query) => $query->whereKeyNot($ignoreCategoryId))
            ->exists();
    }
}
