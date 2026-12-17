<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CategoryPolicy
{
    /**
     * Determine whether the user can view any categories. Listings are scoped to primary and the user's own categories.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create categories.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the category.
     */
    public function update(User $user, Category $category): Response
    {
        return $this->ownsCategory($user, $category);
    }

    /**
     * Determine whether the user can delete the category. Categories that still have payments can't be deleted.
     */
    public function delete(User $user, Category $category): Response
    {
        $ownership = $this->ownsCategory($user, $category);

        if ($ownership->denied()) {
            return $ownership;
        }

        return $category->payments()->exists()
            ? Response::denyWithStatus(400, 'Category has items')
            : Response::allow();
    }

    /**
     * Allow the action only when the category belongs to the user. Primary categories belong to no one.
     */
    private function ownsCategory(User $user, Category $category): Response
    {
        return $category->user_id === $user->id
            ? Response::allow()
            : Response::deny('Unauthorized');
    }
}
