<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Order pages are token-guarded so a guessable order number cannot expose
     * another customer's order or payment proof.
     */
    protected function authorizeOrderToken(Request $request, Order $order): void
    {
        $token = (string) $request->query('token', '');

        abort_unless($token !== '' && hash_equals($order->token, $token), 404);
    }
}
