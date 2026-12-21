<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PaymentPolicy
{
    /**
     * Determine whether the user can view any payments. Listings are always scoped to the user's own payments.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the payment.
     */
    public function view(User $user, Payment $payment): Response
    {
        return $this->ownsPayment($user, $payment);
    }

    /**
     * Determine whether the user can create payments.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the payment.
     */
    public function update(User $user, Payment $payment): Response
    {
        return $this->ownsPayment($user, $payment);
    }

    /**
     * Determine whether the user can delete the payment.
     */
    public function delete(User $user, Payment $payment): Response
    {
        return $this->ownsPayment($user, $payment);
    }

    /**
     * Allow the action only when the payment belongs to the user.
     */
    private function ownsPayment(User $user, Payment $payment): Response
    {
        return $payment->user_id === $user->id
            ? Response::allow()
            : Response::deny('Unauthorized');
    }
}
