<?php

namespace App\Policies;

use App\Models\Income;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class IncomePolicy
{
    /**
     * Determine whether the user can view any incomes. Listings are always scoped to the user's own incomes.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the income.
     */
    public function view(User $user, Income $income): Response
    {
        return $this->ownsIncome($user, $income);
    }

    /**
     * Determine whether the user can create incomes.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the income.
     */
    public function update(User $user, Income $income): Response
    {
        return $this->ownsIncome($user, $income);
    }

    /**
     * Determine whether the user can delete the income.
     */
    public function delete(User $user, Income $income): Response
    {
        return $this->ownsIncome($user, $income);
    }

    /**
     * Allow the action only when the income belongs to the user.
     */
    private function ownsIncome(User $user, Income $income): Response
    {
        return $income->user_id === $user->id
            ? Response::allow()
            : Response::deny('Unauthorized');
    }
}
