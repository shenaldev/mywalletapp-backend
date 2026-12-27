<?php

namespace App\Http\Controllers\API\V1\User;

use App\Actions\Income\CreateIncomeAction;
use App\Actions\Income\DeleteIncomeAction;
use App\Actions\Income\UpdateIncomeAction;
use App\Data\IncomeData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIncomeRequest;
use App\Http\Requests\UpdateIncomeRequest;
use App\Models\Income;
use Carbon\CarbonImmutable;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class IncomesController extends Controller
{
    /**
     * Get the user's incomes for the given month, oldest first, with their total.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:2000|max:2100',
            'month' => 'required|integer|min:1|max:12',
        ]);

        $startDate = CarbonImmutable::create((int) $validated['year'], (int) $validated['month'], 1)->startOfMonth();

        $incomes = Income::query()
            ->where('user_id', $request->user()->id)
            ->whereBetween('date', [$startDate->toDateString(), $startDate->endOfMonth()->toDateString()])
            ->orderBy('date')
            ->get();

        return response()->json([
            'incomes' => $incomes,
            'total' => $incomes->sum('amount'),
        ]);
    }

    /**
     * Store a newly created income for the user.
     */
    public function store(StoreIncomeRequest $request, CreateIncomeAction $action): JsonResponse
    {
        try {
            $income = $action->handle($request->user(), IncomeData::from($request->validated()));
        } catch (Exception $e) {
            Log::error('Failed to create income', ['exception' => $e]);

            return response()->json([
                'message' => 'Failed to create income',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred',
            ], 500);
        }

        return response()->json([
            'income' => [...$income->toArray(), 'note' => $income->income_note()->first()],
        ]);
    }

    /**
     * Display the specified income.
     */
    public function show(Income $income): JsonResponse
    {
        Gate::authorize('view', $income);

        return response()->json($income->load('income_note:id,note,income_id'));
    }

    /**
     * Update the specified income.
     */
    public function update(UpdateIncomeRequest $request, Income $income, UpdateIncomeAction $action): JsonResponse
    {
        Gate::authorize('update', $income);

        try {
            $action->handle($income, IncomeData::from($request->validated()));
        } catch (Exception $e) {
            Log::error('Failed to update income', ['exception' => $e]);

            return response()->json([
                'message' => 'Failed to update income.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred',
            ], 500);
        }

        return response()->json(['message' => 'Income updated successful.']);
    }

    /**
     * Remove the specified income.
     */
    public function destroy(Income $income, DeleteIncomeAction $action): JsonResponse
    {
        Gate::authorize('delete', $income);

        try {
            $action->handle($income);
        } catch (Exception $e) {
            Log::error('Failed to delete income', ['exception' => $e]);

            return response()->json([
                'message' => 'Failed to delete income.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred',
            ], 500);
        }

        return response()->json(['message' => 'Income deleted successful.']);
    }

    /**
     * Search Income
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'query' => 'required|string|min:1|max:255',
        ]);

        $userId = $request->user()->id;
        $query = trim($request->query('query'));
        $from = $request->query('from');
        $to = $request->query('to');

        $incomes = Income::where('user_id', $userId)
            ->where('source', 'like', "%{$query}%")
            ->when($from && $to, fn ($q) => $q->whereBetween('date', [$from, $to]))
            ->when($from && ! $to, fn ($q) => $q->where('date', '>=', $from))
            ->when(! $from && $to, fn ($q) => $q->where('date', '<=', $to))
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        return response()->json($incomes);
    }
}
