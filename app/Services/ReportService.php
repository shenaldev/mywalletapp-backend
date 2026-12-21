<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Income;
use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use stdClass;

class ReportService
{
    /**
     * Build the user's yearly report: payment totals by category and by month, income totals by month, and the year's totals.
     *
     * Totals are summed per day in the database and rolled up into months and categories in PHP,
     * which keeps the queries portable across MySQL, PostgreSQL and SQLite.
     *
     * @return array{
     *     payment_by_category: list<array{id: int, name: string, slug: string, icon: string|null, total: float}>,
     *     payment_by_month: list<array{month: int, total: float}>,
     *     total_payment: float,
     *     total_income: float,
     *     income_by_month: list<array{month: int, total: float}>
     * }
     */
    public function getYearlyReport(int $userId, int $year): array
    {
        $paymentDailyTotals = $this->dailyTotals(Payment::query(), $userId, $year, ['date', 'category_id']);
        $incomeDailyTotals = $this->dailyTotals(Income::query(), $userId, $year, ['date']);

        $paymentByMonth = $this->totalsByMonth($paymentDailyTotals);
        $incomeByMonth = $this->totalsByMonth($incomeDailyTotals);

        return [
            'payment_by_category' => $this->paymentTotalsByCategory($userId, $paymentDailyTotals),
            'payment_by_month' => $paymentByMonth,
            'total_payment' => $this->sumTotals($paymentByMonth),
            'total_income' => $this->sumTotals($incomeByMonth),
            'income_by_month' => $incomeByMonth,
        ];
    }

    /**
     * Sum the user's amounts for the year, grouped by the given columns.
     *
     * The date range (rather than a YEAR() function) lets the database use an index on the date column.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  list<string>  $groupColumns
     * @return Collection<int, stdClass>
     */
    private function dailyTotals(Builder $query, int $userId, int $year, array $groupColumns): Collection
    {
        $startOfYear = CarbonImmutable::create($year, 1, 1);

        return $query->toBase()
            ->where('user_id', $userId)
            ->whereBetween('date', [$startOfYear->toDateString(), $startOfYear->endOfYear()->toDateString()])
            ->select($groupColumns)
            ->selectRaw('sum(amount) as total')
            ->groupBy($groupColumns)
            ->get();
    }

    /**
     * Roll daily totals up into all twelve months, with zero for months without records.
     *
     * @param  Collection<int, stdClass>  $dailyTotals
     * @return list<array{month: int, total: float}>
     */
    private function totalsByMonth(Collection $dailyTotals): array
    {
        $monthTotals = array_fill(1, 12, 0.0);

        foreach ($dailyTotals as $dailyTotal) {
            $month = (int) substr((string) $dailyTotal->date, 5, 2);
            $monthTotals[$month] += (float) $dailyTotal->total;
        }

        return array_map(
            fn (int $month): array => ['month' => $month, 'total' => round($monthTotals[$month], 2)],
            range(1, 12),
        );
    }

    /**
     * Total the payments of each category the user can use: primary categories first, then their own.
     *
     * @param  Collection<int, stdClass>  $paymentDailyTotals
     * @return list<array{id: int, name: string, slug: string, icon: string|null, total: float}>
     */
    private function paymentTotalsByCategory(int $userId, Collection $paymentDailyTotals): array
    {
        $totalsByCategoryId = $paymentDailyTotals
            ->groupBy('category_id')
            ->map(fn (Collection $dailyTotals): float => round($dailyTotals->sum(fn (stdClass $dailyTotal): float => (float) $dailyTotal->total), 2));

        $categories = Category::query()
            ->where(fn (Builder $query) => $query->where('primary', true)->orWhere('user_id', $userId))
            ->orderByDesc('primary')
            ->orderBy('id')
            ->get(['id', 'name', 'slug', 'icon']);

        return array_values($categories->map(fn (Category $category): array => [
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'icon' => $category->icon,
            'total' => $totalsByCategoryId->get($category->id, 0.0),
        ])->all());
    }

    /**
     * Add up a list of monthly totals.
     *
     * @param  list<array{month: int, total: float}>  $monthTotals
     */
    private function sumTotals(array $monthTotals): float
    {
        return round(array_sum(array_column($monthTotals, 'total')), 2);
    }
}
