<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentService
{
    /**
     * Get the user's payments for the given month grouped by category, latest first, each with its total.
     *
     * @return array{payments: Collection<int, Category>, total: float|int}
     */
    public function getMonthlyPaymentsByCategory(int $userId, int $year, int $month): array
    {
        $categories = Category::query()
            ->where(fn (Builder $query) => $query->where('primary', 1)->orWhere('user_id', $userId))
            ->with(['payments' => fn (HasMany $query) => $this->scopeToUserMonth($query, $userId, $year, $month)
                ->orderByDesc('date')
                ->orderByDesc('id')])
            ->ordered()
            ->get()
            ->each(fn (Category $category) => $category->setAttribute('total', $category->payments->sum('amount')));

        return [
            'payments' => $categories,
            'total' => $categories->sum('total'),
        ];
    }

    /**
     * Get the user's payments for the given month as a flat list, latest first.
     *
     * @return array{payments: Collection<int, Payment>, total: float|int}
     */
    public function getMonthlyPaymentsList(int $userId, int $year, int $month): array
    {
        $payments = $this->scopeToUserMonth(Payment::query(), $userId, $year, $month)
            ->with('category')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        return [
            'payments' => $payments,
            'total' => $payments->sum('amount'),
        ];
    }

    /**
     * Restrict a payments query to the given user and calendar month.
     *
     * @template TQuery of Builder|HasMany
     *
     * @param  TQuery  $query
     * @return TQuery
     */
    private function scopeToUserMonth(Builder|HasMany $query, int $userId, int $year, int $month): Builder|HasMany
    {
        $startDate = CarbonImmutable::create($year, $month, 1)->startOfMonth();

        $query->where('user_id', $userId)
            ->whereBetween('date', [$startDate->toDateString(), $startDate->endOfMonth()->toDateString()]);

        return $query;
    }
}
