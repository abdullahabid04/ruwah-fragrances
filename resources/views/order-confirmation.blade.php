@extends('layouts.app')

@section('body_class', 'ruwah-page page-confirmation')
@section('page', 'order')

@php
    $isBank = $order->isBankTransfer();
    $paymentRoute = route('order.payment', ['order' => $order->number, 'token' => $order->token]);
@endphp

@section('content')
    <main class="page-main" id="main-content">
        <div class="page-shell page-shell--narrow">
            <div class="glass-card confirmation-card">
                <p class="eyebrow">Order received</p>
                <h1>Thank you, {{ $order->customer_name }}.</h1>
                <p>Your order <strong>{{ $order->number }}</strong> has been recorded. Our team will contact you at {{ $order->email }} to confirm stock, shipping and payment.</p>

                @if ($isBank)
                    @switch($order->payment_status)
                        @case(\App\Models\Order::PAYMENT_PAID)
                            <div class="confirmation-badge">Payment verified</div>
                            <p class="confirmation-note">Your bank transfer has been verified. We will prepare your order for delivery.</p>
                            @break

                        @case(\App\Models\Order::PAYMENT_UNDER_REVIEW)
                            <div class="confirmation-badge">Payment under review</div>
                            <p class="confirmation-note">We received your payment receipt and are verifying the transfer. Your order is not dispatched until the payment is confirmed.</p>
                            <a href="{{ $paymentRoute }}" class="btn-ruwah btn-ruwah--outline">View payment status</a>
                            @break

                        @case(\App\Models\Order::PAYMENT_REJECTED)
                            <div class="confirmation-badge confirmation-badge--alert">Receipt needs attention</div>
                            <p class="confirmation-note">{{ $order->payment_rejection_reason ?: 'We could not verify the receipt you uploaded.' }} Upload a new receipt — your order reference stays the same.</p>
                            <a href="{{ $paymentRoute }}" class="btn-ruwah btn-ruwah--solid">Upload a new receipt</a>
                            @break

                        @default
                            <div class="confirmation-badge">Payment awaiting transfer</div>
                            <p class="confirmation-note">Your order is reserved. It will not be processed until your bank transfer is received and verified.</p>
                            <a href="{{ $paymentRoute }}" class="btn-ruwah btn-ruwah--solid">View bank details and upload proof</a>
                    @endswitch
                @else
                    <div class="confirmation-badge">Payment not taken</div>
                    <p class="confirmation-note">Cash on delivery selected. This order is a review request, not a paid purchase — payment is collected when your order arrives.</p>
                @endif

                <p class="confirmation-method">Payment method: <strong>{{ $order->paymentMethodLabel() }}</strong></p>

                <h2>Your selection</h2>
                <ul class="summary-lines">
                    @foreach ($order->items as $item)
                        <li>
                            <div>
                                <p>{{ $item->product_name }}</p>
                                <span>{{ $item->variant_label }} · Qty {{ $item->quantity }} · {{ $item->sku }}</span>
                            </div>
                            <strong>PKR {{ number_format($item->line_total) }}</strong>
                        </li>
                    @endforeach
                </ul>

                <div class="summary-total summary-total--grand"><span>Total</span><strong>PKR {{ number_format($order->total) }}</strong></div>

                <div class="confirmation-address">
                    <h2>Delivery</h2>
                    <p>{{ $order->address }}<br>{{ $order->city }}, {{ $order->province }}<br>{{ $order->phone }}</p>
                </div>

                <a href="{{ route('showroom') }}" class="btn-ruwah btn-ruwah--solid">Return to the showroom</a>
            </div>
        </div>
    </main>
@endsection
