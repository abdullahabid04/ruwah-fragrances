<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function store(ContactRequest $request)
    {
        ContactMessage::create([
            'first_name' => $request->string('first_name')->trim()->toString(),
            'last_name' => $request->string('last_name')->trim()->toString(),
            'email' => $request->string('email')->trim()->lower()->toString(),
            'phone' => $request->filled('phone') ? $request->string('phone')->trim()->toString() : null,
            'message' => $request->string('message')->trim()->toString(),
            'status' => 'new',
        ]);

        return redirect()
            ->route('connect')
            ->with('contact_sent', true);
    }
}
