<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\PaymentReview;
use Illuminate\Console\Command;

class ReviewBankTransferPayment extends Command
{
    protected $signature = 'ruwah:payment-review
        {order? : Order number, e.g. RUW-20261210-ABCDE}
        {--list : List bank-transfer orders awaiting manual verification}
        {--approve : Mark the verified transfer as paid}
        {--reject= : Reject the proof and record the reason}
        {--reviewer=cli : Name or identifier recorded in the audit trail}';

    protected $description = 'Review a manual bank-transfer payment proof and record an audit trail.';

    public function handle(): int
    {
        if ($this->option('list')) {
            $this->listPending();

            return self::SUCCESS;
        }

        $number = (string) $this->argument('order');

        if ($number === '') {
            $this->error('Provide an order number or use --list.');

            return self::FAILURE;
        }

        $order = Order::query()->where('number', $number)->first();

        if (! $order) {
            $this->error("Order {$number} was not found.");

            return self::FAILURE;
        }

        if (! $order->isBankTransfer()) {
            $this->error("Order {$number} is not a bank-transfer order.");

            return self::FAILURE;
        }

        $approve = (bool) $this->option('approve');
        $rejectReason = $this->option('reject');

        if ($approve === ($rejectReason !== null)) {
            $this->error('Choose exactly one action: --approve or --reject="reason".');

            return self::FAILURE;
        }

        $reviewer = (string) $this->option('reviewer');

        if ($approve) {
            if ($order->payment_proof_path === null) {
                $this->error('No payment proof has been uploaded for this order.');

                return self::FAILURE;
            }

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

            $this->info("Order {$order->number} marked as paid. Fulfilment is now unblocked.");

            return self::SUCCESS;
        }

        $order->update([
            'payment_status' => Order::PAYMENT_REJECTED,
            'payment_reviewed_at' => now(),
            'payment_reviewed_by' => $reviewer,
            'payment_rejection_reason' => (string) $rejectReason,
        ]);

        $order->paymentReviews()->create([
            'action' => PaymentReview::ACTION_REJECTED,
            'reviewer' => $reviewer,
            'note' => (string) $rejectReason,
        ]);

        $this->info("Order {$order->number} payment proof rejected. The customer can upload a new receipt.");

        return self::SUCCESS;
    }

    private function listPending(): void
    {
        $orders = Order::query()
            ->where('payment_method', Order::METHOD_BANK_TRANSFER)
            ->whereIn('payment_status', [Order::PAYMENT_UNDER_REVIEW, Order::PAYMENT_AWAITING_PROOF])
            ->orderBy('payment_submitted_at')
            ->get(['number', 'payment_status', 'total', 'currency', 'payment_submitted_at']);

        if ($orders->isEmpty()) {
            $this->info('No bank-transfer orders are awaiting review.');

            return;
        }

        $this->table(
            ['Order', 'Status', 'Total', 'Proof submitted'],
            $orders->map(fn (Order $order) => [
                $order->number,
                $order->payment_status,
                $order->currency.' '.number_format($order->total),
                $order->payment_submitted_at?->toDateTimeString() ?? '—',
            ])->all(),
        );
    }
}
