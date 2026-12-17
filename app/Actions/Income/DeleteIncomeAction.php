<?php

namespace App\Actions\Income;

use App\Models\Income;
use Illuminate\Support\Facades\DB;

class DeleteIncomeAction
{
    /**
     * Delete the income along with its note.
     */
    public function handle(Income $income): void
    {
        DB::transaction(function () use ($income): void {
            $income->income_note()->delete();
            $income->delete();
        });
    }
}
