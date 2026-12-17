<?php

namespace App\Actions\Category;

use App\Data\CategoryData;
use App\Models\Category;
use App\Models\User;

class CreateCategoryAction
{
    /**
     * Create a custom category for the user.
     */
    public function handle(User $user, CategoryData $data): Category
    {
        return Category::create([
            'name' => $data->name,
            'slug' => Category::makeSlug($data->name, $user->id),
            'icon' => $data->icon ?: null,
            'user_id' => $user->id,
        ]);
    }
}
