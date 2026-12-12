<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentProofRequest;
use App\Models\Order;
use App\Models\PaymentReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PaymentController extends Controller
{
    public function show(Request $request, Order $order)
    {
        $this->authorizeOrderToken($request, $order);

        if (! $order->isBankTransfer()) {
            return redirect()->route('order.show', [
                'order' => $order->number,
                'token' => $order->token,
            ]);
        }

        return view('payment-instructions', [
            'order' => $order,
            'bank' => config('ruwah.payments.bank_transfer'),
            'meta' => [
                'title' => 'Bank transfer — Order '.$order->number.' — RUWAH Fragrances',
                'description' => 'Bank transfer instructions and payment proof upload for your RUWAH order.',
                'canonical' => url('/order/'.$order->number.'/payment'),
                'image' => asset('images/brand/ruwah-logo.svg'),
                'type' => 'website',
                'robots' => 'noindex,nofollow',
            ],
        ]);
    }

    public function storeProof(PaymentProofRequest $request, Order $order): RedirectResponse
    {
        $this->authorizeOrderToken($request, $order);

        abort_unless($order->isBankTransfer(), 404);

        if (! in_array($order->payment_status, [Order::PAYMENT_AWAITING_PROOF, Order::PAYMENT_REJECTED], true)) {
            return redirect()
                ->route('order.payment', ['order' => $order->number, 'token' => $order->token])
                ->with('payment_notice', 'Your payment proof is already with our team for review.');
        }

        $bank = config('ruwah.payments.bank_transfer');
        $file = $request->file('proof');
        $extension = strtolower((string) $file->getClientOriginalExtension());
        $storedName = Str::random(40).'.'.$extension;
        $path = $file->storeAs($bank['proof_directory'], $storedName, $bank['proof_disk']);

        abort_if($path === false, 500, 'The payment proof could not be stored.');

        $previousProof = $order->payment_proof_path;
        $replaced = $previousProof !== null;

        $order->update([
            'payment_proof_path' => $path,
            'payment_proof_name' => $file->getClientOriginalName(),
            'payment_proof_mime' => $file->getMimeType(),
            'payment_proof_size' => $file->getSize(),
            'payment_submitted_at' => now(),
            'payment_reviewed_at' => null,
            'payment_reviewed_by' => null,
            'payment_rejection_reason' => null,
            'payment_status' => Order::PAYMENT_UNDER_REVIEW,
        ]);

        if ($replaced && $previousProof !== $path) {
            Storage::disk($bank['proof_disk'])->delete($previousProof);
        }

        $order->paymentReviews()->create([
            'action' => PaymentReview::ACTION_PROOF_SUBMITTED,
            'reviewer' => null,
            'note' => $replaced ? 'Customer replaced the payment proof.' : 'Customer submitted payment proof.',
        ]);

        return redirect()
            ->route('order.payment', ['order' => $order->number, 'token' => $order->token])
            ->with('payment_submitted', true);
    }

    /**
     * Serve the receipt from private storage to the order owner only.
     */
    public function proof(Request $request, Order $order): BinaryFileResponse
    {
        $this->authorizeOrderToken($request, $order);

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
}
