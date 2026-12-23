@extends('layouts.app')

@section('body_class', 'ruwah-page page-checkout')
@section('page', 'checkout')

@php($brand = config('ruwah.brand'))

@section('content')
    <main class="page-main" id="main-content">
        <div class="page-shell">
            <div class="page-heading checkout-heading">
                <p class="eyebrow">Your RUWAH Experience</p>
                <h1>Complete Your <em>Order.</em></h1>
                <p>You're one step away from discovering your next signature fragrance. Provide your details below to proceed.</p>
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
                            <div class="form-field form-field--full">
                                <label for="customer_name">Full name *</label>
                                <input id="customer_name" name="customer_name" type="text" placeholder="Enter your full name" value="{{ old('customer_name') }}" autocomplete="name" required @class(['is-invalid' => $errors->has('customer_name')])>
                                @error('customer_name')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="phone">Phone number *</label>
                                <input id="phone" name="phone" type="tel" placeholder="e.g. 0300 1234567" value="{{ old('phone') }}" autocomplete="tel" required @class(['is-invalid' => $errors->has('phone')])>
                                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="email">Email address *</label>
                                <input id="email" name="email" type="email" placeholder="you@example.com" value="{{ old('email') }}" autocomplete="email" required @class(['is-invalid' => $errors->has('email')])>
                                @error('email')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <h2>Delivery details</h2>
                        <div class="form-grid">
                            <div class="form-field form-field--full">
                                <label for="address">Complete delivery address *</label>
                                <input id="address" name="address" type="text" placeholder="House no., street, block, area..." value="{{ old('address') }}" autocomplete="street-address" required @class(['is-invalid' => $errors->has('address')])>
                                @error('address')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="city">City *</label>
                                <input id="city" name="city" type="text" placeholder="e.g. Lahore" value="{{ old('city') }}" autocomplete="address-level2" required @class(['is-invalid' => $errors->has('city')])>
                                @error('city')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="province">Province *</label>
                                <input id="province" name="province" type="text" placeholder="e.g. Punjab" value="{{ old('province') }}" autocomplete="address-level1" required @class(['is-invalid' => $errors->has('province')])>
                                @error('province')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field form-field--full">
                                <label for="notes">Order notes <span>(optional)</span></label>
                                <textarea id="notes" name="notes" rows="2" maxlength="1000" placeholder="Any special instructions...">{{ old('notes') }}</textarea>
                                @error('notes')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <h2>Payment method</h2>
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="order_for_review" @checked(old('payment_method', 'order_for_review') === 'order_for_review')>
                                <span>
                                    <span class="payment-option__title-row">
                                        <strong>Cash on Delivery</strong>
                                        <em class="payment-badge">Recommended</em>
                                    </span>
                                    <small>Pay when your order arrives. Our team confirms stock, shipping and the final amount with you first.</small>
                                </span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method') === 'bank_transfer')>
                                <span>
                                    <span class="payment-option__title-row">
                                        <strong>Bank Transfer</strong>
                                    </span>
                                    <small>Transfer the exact order total to our official bank account, then upload your payment receipt for manual verification.</small>
                                </span>
                            </label>
                        </div>
                        @error('payment_method')<p class="field-error">{{ $message }}</p>@enderror
                        @error('cart')<p class="field-error">{{ $message }}</p>@enderror

                        <button type="submit" class="btn-ruwah btn-ruwah--solid btn-block checkout-submit">Place Order</button>
                        <p class="checkout-terms">By placing this order you agree to be contacted about stock, shipping and payment. No card details are collected on this site.</p>
                        <p class="checkout-help">Need assistance? Contact us on <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="text-link">WhatsApp</a>.</p>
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
                        <div class="summary-total summary-total--muted"><span>Shipping</span><strong>To be confirmed</strong></div>
                        <div class="summary-total summary-total--grand"><span>Total</span><strong>{{ $cartSummary['subtotal_formatted'] }}</strong></div>
                        <div class="checkout-summary__links">
                            <button type="button" class="text-link checkout-edit-cart" data-cart-open>Edit Cart</button>
                            <a href="{{ route('collections.index') }}" class="text-link">Continue browsing</a>
                        </div>
                    </aside>
                </div>
            @endif
        </div>
    </main>
@endsection
