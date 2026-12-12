<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function show(Request $request, Order $order)
    {
        $this->authorizeOrderToken($request, $order);

        $order->load('items');

        return view('order-confirmation', [
            'order' => $order,
            'meta' => [
                'title' => 'Order '.$order->number.' — RUWAH Fragrances',
                'description' => 'Your RUWAH order confirmation.',
                'canonical' => url('/order/'.$order->number),
                'image' => asset('images/brand/ruwah-logo.svg'),
                'type' => 'website',
                'robots' => 'noindex,nofollow',
            ],
        ]);
    }
}
