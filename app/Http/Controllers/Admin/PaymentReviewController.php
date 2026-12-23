<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PaymentReviewController extends Controller
{
    private function authorizeAdmin(Request $request): string
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $allowed = array_map('strtolower', (array) config('ruwah.payments.bank_transfer.admin_emails', []));
        $email = strtolower((string) $user->email);

        abort_unless($allowed !== [] && in_array($email, $allowed, true), 403);

        return $user->name ?: $email;
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);

        $orders = Order::query()
            ->where('payment_method', Order::METHOD_BANK_TRANSFER)
            ->whereIn('payment_status', [Order::PAYMENT_UNDER_REVIEW, Order::PAYMENT_AWAITING_PROOF])
            ->orderBy('payment_submitted_at')
            ->get(['id', 'number', 'customer_name', 'total', 'currency', 'payment_status', 'payment_submitted_at']);

        return response()->json(['orders' => $orders]);
    }

    public function proof(Request $request, Order $order): BinaryFileResponse
    {
        $this->authorizeAdmin($request);

        $bank = config('ruwah.payments.bank_transfer');
        $path = (string) $order->payment_proof_path;

        abort_unless($order->isBankTransfer() && $path !== '', 404);
        abort_unless(Storage::disk($bank['proof_disk'])->exists($path), 404);

        return response()->file(Storage::disk($bank['proof_disk'])->path($path), [
            'Content-Type' => $order->payment_proof_mime ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="payment-proof.'.pathinfo($path, PATHINFO_EXTENSION).'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function approve(Request $request, Order $order): JsonResponse
    {
        $reviewer = $this->authorizeAdmin($request);

        abort_unless($order->isBankTransfer(), 422);
        abort_if($order->payment_proof_path === null, 422, 'No payment proof has been uploaded for this order.');

        $order->update([
            'payment_status' => Order::PAYMENT_PAID,
            'payment_reviewed_at' => now(),
            'payment_reviewed_by' => $reviewer,
            'payment_rejection_reason' => null,
        ]);

        $order->paymentReviews()->create([
            'action' => PaymentReview::ACTION_APPROVED,
            'reviewer' => $reviewer,
            'note' => 'Payment verified against the bank receipt.',
        ]);

        return response()->json([
            'order' => $order->number,
            'payment_status' => $order->payment_status,
            'fulfilment_ready' => $order->isFulfilmentReady(),
        ]);
    }

    public function reject(Request $request, Order $order): JsonResponse
    {
        $reviewer = $this->authorizeAdmin($request);

        abort_unless($order->isBankTransfer(), 422);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $order->update([
            'payment_status' => Order::PAYMENT_REJECTED,
            'payment_reviewed_at' => now(),
            'payment_reviewed_by' => $reviewer,
            'payment_rejection_reason' => trim($validated['reason']),
        ]);

        $order->paymentReviews()->create([
            'action' => PaymentReview::ACTION_REJECTED,
            'reviewer' => $reviewer,
            'note' => trim($validated['reason']),
        ]);

        return response()->json([
            'order' => $order->number,
            'payment_status' => $order->payment_status,
            'fulfilment_ready' => $order->isFulfilmentReady(),
        ]);
    }
}
