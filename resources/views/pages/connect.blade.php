@extends('layouts.app')

@php($brand = config('ruwah.brand'))

@section('body_class', 'ruwah-page page-connect')
@section('page', 'connect')

@section('content')
    <main class="page-main" id="main-content">
        <div class="page-shell connect-shell">
            <div class="page-heading">
                <p class="eyebrow">Connect</p>
                <h1>Every conversation begins with a presence.</h1>
                <p>Whether you have a question about our collection, a wholesale inquiry, or simply wish to connect — we are here.</p>
            </div>

            <div class="connect-grid">
                <div class="connect-info">
                    <article class="glass-card contact-card">
                        <p class="eyebrow">General inquiries</p>
                        <a href="mailto:{{ $brand['email'] }}">{{ $brand['email'] }}</a>
                        <p>We respond within 24–48 hours.</p>
                    </article>
                    <article class="glass-card contact-card">
                        <p class="eyebrow">Order inquiries</p>
                        <a href="mailto:{{ $brand['sales_email'] }}">{{ $brand['sales_email'] }}</a>
                        <p>We respond within 24–48 hours.</p>
                    </article>
                    <article class="glass-card contact-card">
                        <p class="eyebrow">Business hours</p>
                        <p>Monday – Friday<br><strong>10:00 AM – 8:00 PM (PKT)</strong></p>
                        <p>Saturday<br><strong>02:00 PM – 10:00 PM (PKT)</strong></p>
                    </article>
                    <article class="glass-card contact-card">
                        <p class="eyebrow">WhatsApp</p>
                        <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer">{{ $brand['whatsapp'] }}</a>
                        <div class="social-links">
                            <a href="{{ $brand['instagram'] }}" target="_blank" rel="noopener noreferrer">Instagram</a>
                            <a href="{{ $brand['tiktok'] }}" target="_blank" rel="noopener noreferrer">TikTok</a>
                            <a href="{{ $brand['facebook'] }}" target="_blank" rel="noopener noreferrer">Facebook</a>
                        </div>
                    </article>
                </div>

                <div class="glass-card connect-form-card">
                    @if (session('contact_sent'))
                        <div class="form-success" role="status">
                            <strong>Message received.</strong>
                            <p>Thank you for reaching out. Our team will respond within 24–48 hours.</p>
                        </div>
                    @endif

                    <p class="eyebrow">Send us a message</p>
                    <h2>We would love to hear from you.</h2>

                    <form method="POST" action="{{ route('connect.store') }}" novalidate>
                        @csrf
                        <div class="form-grid">
                            <div class="form-field">
                                <label for="first_name">First name</label>
                                <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}" autocomplete="given-name" required @class(['is-invalid' => $errors->has('first_name')])>
                                @error('first_name')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="last_name">Last name</label>
                                <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}" autocomplete="family-name" required @class(['is-invalid' => $errors->has('last_name')])>
                                @error('last_name')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="contact_phone">Phone number</label>
                                <input id="contact_phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" @class(['is-invalid' => $errors->has('phone')])>
                                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field">
                                <label for="contact_email">Email address</label>
                                <input id="contact_email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required @class(['is-invalid' => $errors->has('email')])>
                                @error('email')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="form-field form-field--full">
                                <label for="contact_message">Message</label>
                                <textarea id="contact_message" name="message" rows="5" maxlength="2000" required @class(['is-invalid' => $errors->has('message')])>{{ old('message') }}</textarea>
                                @error('message')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <button type="submit" class="btn-ruwah btn-ruwah--solid">Send message</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
