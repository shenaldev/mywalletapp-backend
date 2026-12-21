<?php

namespace App\Http\Controllers\API\V1\User;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReportsController extends Controller
{
    /**
     * Get the user's yearly report of payments and incomes.
     */
    public function index(Request $request, string $year, ReportService $reportService): JsonResponse
    {
        $validated = Validator::make(['year' => $year], [
            'year' => 'required|integer|min:2000|max:2100',
        ])->validate();

        return response()->json(
            $reportService->getYearlyReport($request->user()->id, (int) $validated['year'])
        );
    }
}
