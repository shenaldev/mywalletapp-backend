<?php

namespace App\Actions\Payment;

use App\Data\PaymentData;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreatePaymentAction
{
    /**
     * Create a payment for the user, with its note when one is given.
     */
    public function handle(User $user, PaymentData $data): Payment
    {
        return DB::transaction(function () use ($user, $data): Payment {
            $payment = Payment::create([
                'name' => Str::squish($data->name),
                'amount' => $data->amount,
                'date' => Carbon::parse($data->date)->format('Y-m-d'),
                'currency' => $user->profile->default_currency,
                'category_id' => $data->categoryId,
                'payment_method_id' => $data->paymentMethodId,
                'user_id' => $user->id,
            ]);

            if (filled($data->note)) {
                $payment->payment_note()->create(['note' => $data->note]);
            }

            return $payment;
        });
    }
}
