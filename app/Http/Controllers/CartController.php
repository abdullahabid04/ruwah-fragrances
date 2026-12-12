<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): JsonResponse
    {
        return response()->json($this->cart->summary());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'buy_now' => ['nullable', 'boolean'],
        ]);

        $this->cart->add((int) $validated['variant_id'], (int) $validated['quantity']);

        $buyNow = $request->boolean('buy_now');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $buyNow ? 'Item ready for checkout.' : 'Added to your cart.',
                'cart' => $this->cart->summary(),
                'redirect' => $buyNow ? route('checkout') : null,
            ]);
        }

        if ($buyNow) {
            return redirect()->route('checkout');
        }

        return redirect()->route('showroom')->with('cart_added', true);
    }

    public function update(Request $request, int $variantId)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $this->cart->update($variantId, (int) $validated['quantity']);

        return response()->json([
            'message' => 'Cart updated.',
            'cart' => $this->cart->summary(),
        ]);
    }

    public function destroy(int $variantId)
    {
        $this->cart->remove($variantId);

        return response()->json([
            'message' => 'Item removed.',
            'cart' => $this->cart->summary(),
        ]);
    }
}
