<?php

namespace App\Traits;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

trait UserCategoryTrait
{
    /**
     * Get the primary categories together with the user's own categories.
     *
     * @return Collection<int, Category>
     */
    public function getUserCategories(int $userID): Collection
    {
        $primaryCategories = Category::where('primary', true)->get();
        $customCategories = Category::where('user_id', $userID)->get();

        $mergeCategories = $primaryCategories->merge($customCategories);

        return $mergeCategories;
    }
}
