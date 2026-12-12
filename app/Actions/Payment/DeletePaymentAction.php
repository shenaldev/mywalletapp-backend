<?php

namespace App\Actions\Payment;

use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class DeletePaymentAction
{
    /**
     * Delete the payment along with its note.
     */
    public function handle(Payment $payment): void
    {
        DB::transaction(function () use ($payment): void {
            $payment->payment_note()->delete();
            $payment->delete();
        });
    }
}
