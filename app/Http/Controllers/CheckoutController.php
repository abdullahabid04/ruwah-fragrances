<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index()
    {
        $summary = $this->cart->summary();

        return view('checkout', [
            'cartSummary' => $summary,
            'meta' => [
                'title' => 'Checkout — RUWAH Fragrances',
                'description' => 'Review your RUWAH selection and place an order.',
                'canonical' => url('/checkout'),
                'image' => asset('images/brand/ruwah-logo.svg'),
                'type' => 'website',
            ],
        ]);
    }

    public function store(CheckoutRequest $request)
    {
        $summary = $this->cart->summary();

        if ($summary['items'] === []) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart is empty.',
            ]);
        }

        $paymentMethod = $request->string('payment_method')->toString();

        if ($paymentMethod === Order::METHOD_BANK_TRANSFER) {
            $bank = config('ruwah.payments.bank_transfer');

            if (blank($bank['bank_name'] ?? null) || blank($bank['account_number'] ?? null)) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Bank transfer is not available right now. Choose cash on delivery or contact us.',
                ]);
            }
        }

        $order = DB::transaction(function () use ($request, $summary, $paymentMethod) {
            $variantIds = collect($summary['items'])->pluck('variant_id')->all();

            $variants = ProductVariant::query()
                ->with('product')
                ->whereIn('id', $variantIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $lines = [];

            foreach ($summary['items'] as $item) {
                /** @var ProductVariant|null $variant */
                $variant = $variants->get($item['variant_id']);

                if (! $variant || ! $variant->isPurchasable()) {
                    throw ValidationException::withMessages([
                        'cart' => $item['name'].' is no longer available. Remove it and try again.',
                    ]);
                }

                $quantity = (int) $item['quantity'];

                if ($quantity < 1 || $quantity > $variant->maxPurchasableQuantity()) {
                    throw ValidationException::withMessages([
                        'cart' => 'A quantity in your cart is no longer available.',
                    ]);
                }

                $lineTotal = $variant->price * $quantity;
                $subtotal += $lineTotal;

                $lines[] = [
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'unit_price' => $variant->price,
                    'line_total' => $lineTotal,
                ];
            }

            $order = Order::create([
                'number' => $this->uniqueOrderNumber(),
                'token' => Str::random(48),
                'customer_name' => $request->string('customer_name')->trim()->toString(),
                'email' => $request->string('email')->trim()->lower()->toString(),
                'phone' => $request->string('phone')->trim()->toString(),
                'address' => $request->string('address')->trim()->toString(),
                'city' => $request->string('city')->trim()->toString(),
                'province' => $request->string('province')->trim()->toString(),
                'notes' => $request->filled('notes') ? $request->string('notes')->trim()->toString() : null,
                'subtotal' => $subtotal,
                'shipping_total' => 0,
                'total' => $subtotal,
                'currency' => 'PKR',
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentMethod === Order::METHOD_BANK_TRANSFER
                    ? Order::PAYMENT_AWAITING_PROOF
                    : Order::PAYMENT_UNPAID,
                'status' => 'pending',
                'placed_at' => now(),
            ]);

            foreach ($lines as $line) {
                /** @var ProductVariant $variant */
                $variant = $line['variant'];
                $product = $variant->product;

                $order->items()->create([
                    'product_id' => $product->id,
                    'variant_id' => $variant->id,
                    'product_name' => $product->name,
                    'variant_label' => $variant->label,
                    'sku' => $variant->sku,
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'line_total' => $line['line_total'],
                ]);

                if ($variant->stock_quantity !== null) {
                    $variant->decrement('stock_quantity', $line['quantity']);

                    if ($variant->fresh()->stock_quantity === 0) {
                        $variant->update(['stock_status' => 'out_of_stock']);
                    }
                }
            }

            return $order;
        });

        $this->cart->clear();

        if ($order->isBankTransfer()) {
            return redirect()
                ->route('order.payment', ['order' => $order->number, 'token' => $order->token])
                ->with('payment_created', true);
        }

        return redirect()->route('order.show', [
            'order' => $order->number,
            'token' => $order->token,
        ]);
    }

    private function uniqueOrderNumber(): string
    {
        do {
            $number = 'RUW-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
        } while (Order::where('number', $number)->exists());

        return $number;
    }
}
