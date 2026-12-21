<?php

namespace App\Actions\Income;

use App\Data\IncomeData;
use App\Models\Income;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateIncomeAction
{
    /**
     * Create an income for the user, with its note when one is given.
     */
    public function handle(User $user, IncomeData $data): Income
    {
        return DB::transaction(function () use ($user, $data): Income {
            $income = Income::create([
                'source' => Str::squish($data->source),
                'amount' => $data->amount,
                'date' => Carbon::parse($data->date)->format('Y-m-d'),
                'currency' => $user->profile->default_currency,
                'user_id' => $user->id,
            ]);

            if (filled($data->note)) {
                $income->income_note()->create(['note' => $data->note]);
            }

            return $income;
        });
    }
}
