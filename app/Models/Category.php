<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name', 'slug', 'icon', 'primary', 'user_id',
    ];

    /**
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Build the slug for a user's custom category, unique per user.
     */
    public static function makeSlug(string $name, int $userId): string
    {
        return Str::slug($name).'_'.$userId;
    }

    /**
     * Determine whether the user already has a category whose slug matches the given name.
     */
    public static function slugExistsForUser(string $name, int $userId, ?int $ignoreCategoryId = null): bool
    {
        return static::query()
            ->where('slug', static::makeSlug($name, $userId))
            ->where('user_id', $userId)
            ->when($ignoreCategoryId, fn (Builder $query) => $query->whereKeyNot($ignoreCategoryId))
            ->exists();
    }
}
