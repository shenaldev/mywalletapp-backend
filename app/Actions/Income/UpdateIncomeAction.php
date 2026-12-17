<?php

namespace App\Actions\Income;

use App\Data\IncomeData;
use App\Models\Income;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UpdateIncomeAction
{
    /**
     * Update the income, and save or remove its note depending on whether one is given.
     */
    public function handle(Income $income, IncomeData $data): Income
    {
        return DB::transaction(function () use ($income, $data): Income {
            $income->update([
                'source' => Str::squish($data->source),
                'amount' => $data->amount,
                'date' => Carbon::parse($data->date)->format('Y-m-d'),
            ]);

            if (filled($data->note)) {
                $income->income_note()->updateOrCreate([], ['note' => $data->note]);
            } else {
                $income->income_note()->delete();
            }

            return $income;
        });
    }
}
