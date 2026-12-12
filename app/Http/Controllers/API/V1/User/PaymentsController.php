<?php

namespace App\Http\Controllers\API\V1\User;

use App\Actions\Payment\CreatePaymentAction;
use App\Actions\Payment\DeletePaymentAction;
use App\Actions\Payment\UpdatePaymentAction;
use App\Data\PaymentData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Models\Payment;
use App\Services\PaymentService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentsController extends Controller
{
    /**
     * Display the month's payments, grouped by category (view=category) or as a latest-first list.
     */
    public function index(Request $request, PaymentService $paymentService): JsonResponse
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:2000|max:2100',
            'month' => 'required|integer|min:1|max:12',
            'view' => 'nullable|string|in:list,category',
        ]);

        $userId = $request->user()->id;
        $year = (int) $validated['year'];
        $month = (int) $validated['month'];

        $result = ($validated['view'] ?? null) === 'list'
            ? $paymentService->getMonthlyPaymentsList($userId, $year, $month)
            : $paymentService->getMonthlyPaymentsByCategory($userId, $year, $month);

        return response()->json($result);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePaymentRequest $request, CreatePaymentAction $createPayment): JsonResponse
    {
        try {
            $payment = $createPayment->handle($request->user(), PaymentData::from($request->validated()));
        } catch (Exception $e) {
            Log::error('Failed to create payment', ['exception' => $e]);

            return response()->json([
                'message' => 'Failed to create payment',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred',
            ], 500);
        }

        return response()->json([
            'payment' => $payment,
            'note' => $payment->payment_note()->first(),
        ], 201);
    }

    /**
     * Display the specified payment.
     */
    public function show(Request $request, string $id)
    {
        $payment = Payment::where('id', '=', $id)
            ->with(['category', 'payment_method', 'payment_note'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return response()->json($payment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePaymentRequest $request, string $id, UpdatePaymentAction $action): JsonResponse
    {
        $payment = Payment::findOrFail($id);

        if ($payment->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $payment = $action->handle($payment, PaymentData::from($request->validated()));
        } catch (Exception $e) {
            Log::error('Failed to update payment', ['exception' => $e]);

            return response()->json([
                'message' => 'Failed to update payment',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred',
            ], 500);
        }

        return response()->json([
            'message' => 'Payment updated successfully',
            'data' => $payment,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id, DeletePaymentAction $action): JsonResponse
    {
        $payment = Payment::findOrFail($id);

        if ($payment->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $action->handle($payment);
        } catch (Exception $e) {
            Log::error('Failed to delete payment', ['exception' => $e]);

            return response()->json([
                'message' => 'Payment not deleted',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred',
            ], 500);
        }

        return response()->json(['message' => 'Payment deleted'], 200);
    }

    /**
     * Search Payment
     */
    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:1|max:255',
        ]);

        $userId = $request->user()->id;
        $query = trim($request->query('query'));
        $from = $request->query('from');
        $to = $request->query('to');

        $payments = Payment::where('user_id', $userId)
            ->where('name', 'like', "%{$query}%")
            ->when($from && $to, fn($q) => $q->whereBetween('date', [$from, $to]))
            ->when($from && ! $to, fn($q) => $q->where('date', '>=', $from))
            ->when(! $from && $to, fn($q) => $q->where('date', '<=', $to))
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        return response()->json($payments);
    }
}
