@extends('layouts.app')

@section('body_class', 'ruwah-page page-checkout')
@section('page', 'checkout')

@section('content')
    <main class="page-main" id="main-content">
        <div class="page-shell">
            <div class="page-heading">
                <p class="eyebrow">Secure order review</p>
                <h1>Checkout</h1>
                <p>Complete your details and place your order. Our team will confirm stock, shipping and payment with you.</p>
            </div>

            @if ($cartSummary['items'] === [])
                <div class="glass-card empty-checkout">
                    <h2>Your cart is empty</h2>
                    <p>Return to the showroom to choose your fragrance.</p>
                    <a href="{{ route('showroom') }}" class="btn-ruwah btn-ruwah--solid">Return to the showroom</a>
                </div>
            @else
                <div class="checkout-grid">
                    <form method="POST" action="{{ route('checkout.store') }}" class="glass-card checkout-form" novalidate>
                        @csrf

                        @if ($errors->any())
                            <div class="form-alert" role="alert">
                                Please review the highlighted fields and try again.
                            </div>
                        @endif

                        <h2>Contact details</h2>
                        <div class="form-grid">
                            <div class="form-field">
                                <label for="customer_name">Full name</label>
                                <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" autocomplete="name" required @class(['is-invalid' => $errors->has('customer_name')])>
                                @error('customer_name')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="email">Email address</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required @class(['is-invalid' => $errors->has('email')])>
                                @error('email')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="phone">Phone number</label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" required @class(['is-invalid' => $errors->has('phone')])>
                                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <h2>Delivery details</h2>
                        <div class="form-grid">
                            <div class="form-field form-field--full">
                                <label for="address">Complete address</label>
                                <input id="address" name="address" type="text" value="{{ old('address') }}" autocomplete="street-address" required @class(['is-invalid' => $errors->has('address')])>
                                @error('address')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="city">City</label>
                                <input id="city" name="city" type="text" value="{{ old('city') }}" autocomplete="address-level2" required @class(['is-invalid' => $errors->has('city')])>
                                @error('city')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="province">Province / State</label>
                                <input id="province" name="province" type="text" value="{{ old('province') }}" autocomplete="address-level1" required @class(['is-invalid' => $errors->has('province')])>
                                @error('province')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field form-field--full">
                                <label for="notes">Order notes <span>(optional)</span></label>
                                <textarea id="notes" name="notes" rows="3" maxlength="1000">{{ old('notes') }}</textarea>
                                @error('notes')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <h2>Payment</h2>
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="order_for_review" @checked(old('payment_method', 'order_for_review') === 'order_for_review')>
                                <span>
                                    <strong>Cash on Delivery</strong>
                                    <small>Place the order and pay in cash when it arrives. Our team confirms stock, shipping and the final amount with you first. No card details are collected on this site.</small>
                                </span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method') === 'bank_transfer')>
                                <span>
                                    <strong>Bank Transfer</strong>
                                    <small>Transfer the order total to our Bank Alfalah account, then upload a screenshot of your receipt. Our team verifies the payment manually before the order is processed.</small>
                                </span>
                            </label>
                        </div>
                        @error('payment_method')<p class="field-error">{{ $message }}</p>@enderror
                        @error('cart')<p class="field-error">{{ $message }}</p>@enderror

                        <button type="submit" class="btn-ruwah btn-ruwah--solid btn-block">Place order</button>
                        <p class="checkout-terms">By placing this order you agree to be contacted about stock, shipping and payment. No card details are collected on this site.</p>
                    </form>

                    <aside class="glass-card checkout-summary" aria-labelledby="summary-title">
                        <h2 id="summary-title">Order summary</h2>
                        <ul class="summary-lines">
                            @foreach ($cartSummary['items'] as $item)
                                <li>
                                    <img src="{{ asset($item['image']) }}" alt="" width="56" height="56" loading="lazy">
                                    <div>
                                        <p>{{ $item['name'] }}</p>
                                        <span>{{ $item['variant_label'] }} · Qty {{ $item['quantity'] }}</span>
                                    </div>
                                    <strong>{{ $item['line_total_formatted'] }}</strong>
                                </li>
                            @endforeach
                        </ul>
                        <div class="summary-total"><span>Subtotal</span><strong>{{ $cartSummary['subtotal_formatted'] }}</strong></div>
                        <div class="summary-total summary-total--muted"><span>Shipping</span><strong>Confirmed after review</strong></div>
                        <div class="summary-total summary-total--grand"><span>Total</span><strong>{{ $cartSummary['subtotal_formatted'] }}</strong></div>
                        <a href="{{ route('showroom') }}" class="text-link">Continue browsing</a>
                    </aside>
                </div>
            @endif
        </div>
    </main>
@endsection
