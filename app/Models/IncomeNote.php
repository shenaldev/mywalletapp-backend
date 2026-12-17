<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncomeNote extends Model
{
    protected $fillable = [
        'note', 'income_id',
    ];

    /**
     * @return BelongsTo<Income, $this>
     */
    public function incomes(): BelongsTo
    {
        return $this->belongsTo(Income::class);
    }
}
