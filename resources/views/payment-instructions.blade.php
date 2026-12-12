@extends('layouts.app')

@section('body_class', 'ruwah-page page-payment')
@section('page', 'payment')

@php
    $status = $order->payment_status;
    $isPaid = $status === \App\Models\Order::PAYMENT_PAID;
    $isUnderReview = $status === \App\Models\Order::PAYMENT_UNDER_REVIEW;
    $isRejected = $status === \App\Models\Order::PAYMENT_REJECTED;
    $canUpload = ! $isPaid && ! $isUnderReview;
    $proofUrl = $order->payment_proof_path
        ? route('order.payment.proof.show', ['order' => $order->number, 'token' => $order->token])
        : null;
    $maxMb = round($bank['max_proof_kb'] / 1024, 1);
@endphp

@section('content')
    <main class="page-main" id="main-content">
        <div class="page-shell page-shell--narrow">
            <div class="page-heading payment-heading">
                <p class="eyebrow">Manual bank transfer</p>
                <h1>Complete your payment</h1>
                <p>Transfer the exact amount below, then upload a screenshot of the receipt. Your order is not processed until our team has received and verified the payment.</p>
            </div>

            <div class="payment-status payment-status--{{ $status }}" role="status" aria-live="polite">
                <span class="payment-status__label">{{ $order->paymentStatusLabel() }}</span>
                <span class="payment-status__order">Order {{ $order->number }}</span>
            </div>

            @if (session('payment_submitted'))
                <div class="form-alert form-alert--success" role="status">
                    Receipt received. Your payment is now with our team for manual verification — this is not a payment confirmation.
                </div>
            @endif

            @if (session('payment_notice'))
                <div class="form-alert" role="status">{{ session('payment_notice') }}</div>
            @endif

            @if ($isRejected)
                <div class="form-alert form-alert--alert" role="alert">
                    <strong>We could not verify your previous receipt.</strong>
                    {{ $order->payment_rejection_reason ?: 'Please upload a clearer screenshot showing the transfer amount, date and reference.' }}
                </div>
            @endif

            <div class="bank-grid">
                <section class="glass-card bank-card" aria-labelledby="bank-details-title">
                    <h2 id="bank-details-title">Our bank details</h2>
                    <dl class="bank-list">
                        <div class="bank-row">
                            <dt>Bank</dt>
                            <dd>
                                <span data-copy-value>{{ $bank['bank_name'] }}</span>
                                <button type="button" class="copy-btn" data-copy aria-label="Copy bank name">Copy</button>
                            </dd>
                        </div>
                        <div class="bank-row">
                            <dt>Account title</dt>
                            <dd>
                                <span data-copy-value>{{ $bank['account_title'] }}</span>
                                <button type="button" class="copy-btn" data-copy aria-label="Copy account title">Copy</button>
                            </dd>
                        </div>
                        <div class="bank-row bank-row--number">
                            <dt>Account number</dt>
                            <dd>
                                <span class="bank-number" data-copy-value>{{ $bank['account_number'] }}</span>
                                <button type="button" class="copy-btn" data-copy aria-label="Copy account number">Copy</button>
                            </dd>
                        </div>
                        <div class="bank-row">
                            <dt>Amount due</dt>
                            <dd>
                                <span class="bank-amount">{{ $order->currency }} {{ number_format($order->total) }}</span>
                                <button type="button" class="copy-btn" data-copy data-copy-text="{{ $order->total }}" aria-label="Copy amount due">Copy</button>
                            </dd>
                        </div>
                        <div class="bank-row">
                            <dt>Reference</dt>
                            <dd>
                                <span data-copy-value>{{ $order->number }}</span>
                                <button type="button" class="copy-btn" data-copy aria-label="Copy order reference">Copy</button>
                            </dd>
                        </div>
                    </dl>
                    <p class="bank-note">Use your order reference as the transfer note where your bank allows it. Transfer the exact amount — underpayments delay verification.</p>
                </section>

                <aside class="glass-card bank-summary" aria-labelledby="bank-summary-title">
                    <h2 id="bank-summary-title">What happens next</h2>
                    <ol class="bank-steps">
                        <li>Transfer <strong>{{ $order->currency }} {{ number_format($order->total) }}</strong> to the account above.</li>
                        <li>Upload a screenshot or photo of the transfer receipt below.</li>
                        <li>Our team checks it against the bank statement. You will see the status change to <strong>Payment verified</strong> once confirmed.</li>
                        <li>Your order is prepared for delivery only after verification.</li>
                    </ol>
                    <a href="{{ route('order.show', ['order' => $order->number, 'token' => $order->token]) }}" class="text-link">View your order</a>
                </aside>
            </div>

            <section class="glass-card proof-card" aria-labelledby="proof-title">
                <h2 id="proof-title">Payment proof</h2>

                @if ($isUnderReview)
                    <p class="proof-state">We received your receipt on {{ $order->payment_submitted_at?->format('j M Y, g:i a') }} and it is awaiting manual verification. You do not need to upload it again.</p>
                    @if ($proofUrl)
                        <p><a class="text-link" href="{{ $proofUrl }}" target="_blank" rel="noopener">View the receipt you uploaded</a></p>
                    @endif
                @elseif ($isPaid)
                    <p class="proof-state proof-state--ok">Payment verified{{ $order->payment_reviewed_at ? ' on '.$order->payment_reviewed_at->format('j M Y') : '' }}. Thank you — your order is moving to fulfilment.</p>
                    @if ($proofUrl)
                        <p><a class="text-link" href="{{ $proofUrl }}" target="_blank" rel="noopener">View the receipt on file</a></p>
                    @endif
                @elseif ($canUpload)
                    <form
                        method="POST"
                        action="{{ route('order.payment.proof', ['order' => $order->number, 'token' => $order->token]) }}"
                        enctype="multipart/form-data"
                        class="proof-form"
                        data-proof-form
                        novalidate
                    >
                        @csrf

                        <div class="proof-upload">
                            <label for="proof" class="proof-upload__label">
                                <span class="proof-upload__title">Upload payment receipt</span>
                                <span class="proof-upload__hint">JPEG, PNG or WebP · up to {{ $maxMb }} MB</span>
                            </label>
                            <input
                                id="proof"
                                name="proof"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                required
                                data-proof-input
                                data-max-bytes="{{ (int) $bank['max_proof_kb'] * 1024 }}"
                                @class(['is-invalid' => $errors->has('proof')])
                                aria-describedby="proof-help proof-error"
                            >
                            <p id="proof-help" class="proof-help">A screenshot of the transfer confirmation is enough. Make sure the amount, date and account number are readable.</p>
                            @error('proof')<p class="field-error" id="proof-error">{{ $message }}</p>@enderror
                            <p class="field-error" id="proof-client-error" data-proof-error hidden></p>
                        </div>

                        <div class="proof-preview" data-proof-preview hidden>
                            <img alt="Selected payment receipt preview" data-proof-image>
                            <p data-proof-name></p>
                        </div>

                        <button type="submit" class="btn-ruwah btn-ruwah--solid" data-proof-submit>Submit receipt for review</button>
                        <p class="proof-disclaimer">Uploading a receipt does not confirm payment. Our team verifies the transfer manually before your order is processed.</p>
                    </form>
                @endif
            </section>
        </div>
    </main>
@endsection
