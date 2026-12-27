<?php

namespace App\Actions\Category;

use App\Data\CategoryData;
use App\Models\Category;
use App\Models\User;

class CreateCategoryAction
{
    /**
     * Create a category for the user, or one that belongs to no one when no user is given.
     * Primary categories are added to the end of the sort order.
     */
    public function handle(?User $user, CategoryData $data): Category
    {
        return Category::create([
            'name' => $data->name,
            'slug' => Category::makeSlug($data->name, $user?->id),
            'icon' => $data->icon ?: null,
            'primary' => $data->primary ?? false,
            'sort_order' => $data->primary ? Category::nextSortOrder() : 0,
            'user_id' => $user?->id,
        ]);
    }
}
