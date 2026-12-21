<?php

namespace App\Http\Controllers\API\V1\User;

use App\Actions\User\UpdateUserProfileAction;
use App\Data\UserProfileData;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserProfileRequest;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Get the year of the user's oldest payment or income, or the current year when there are none.
     */
    public function getRecordYears(Request $request): JsonResponse
    {
        $user = $request->user();

        $oldestDate = collect([
            $user->payments()->min('date'),
            $user->incomes()->min('date'),
        ])->filter()->min();

        $year = $oldestDate ? Carbon::parse($oldestDate)->year : now()->year;

        return response()->json($year, 200);
    }

    /**
     * Update the user's name and profile, replacing the avatar when a new one is uploaded.
     */
    public function update(UpdateUserProfileRequest $request, UpdateUserProfileAction $action): JsonResponse
    {
        try {
            $user = $action->handle($request->user(), UserProfileData::from($request->validated()));
        } catch (Exception $e) {
            Log::error('Failed to update profile', ['exception' => $e]);

            return response()->json([
                'message' => 'Failed to update profile',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred',
            ], 500);
        }

        return response()->json($user, 200);
    }
}
