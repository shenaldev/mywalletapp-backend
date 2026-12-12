<?php

namespace App\Actions\Payment;

use App\Data\PaymentData;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UpdatePaymentAction
{
    /**
     * Update the payment, and save or remove its note depending on whether one is given.
     */
    public function handle(Payment $payment, PaymentData $data): Payment
    {
        return DB::transaction(function () use ($payment, $data): Payment {
            $payment->update([
                'name' => Str::squish($data->name),
                'amount' => $data->amount,
                'date' => Carbon::parse($data->date)->format('Y-m-d'),
                'category_id' => $data->categoryId,
                'payment_method_id' => $data->paymentMethodId,
            ]);

            if (filled($data->note)) {
                $payment->payment_note()->updateOrCreate([], ['note' => $data->note]);
            } else {
                $payment->payment_note()->delete();
            }

            return $payment;
        });
    }
}
