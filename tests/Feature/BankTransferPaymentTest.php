<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PaymentReview;
use App\Models\ProductVariant;
use Database\Seeders\CatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[Group('feature')]
class BankTransferPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CatalogueSeeder::class);
        Storage::fake('local');
    }

    #[Test]
    public function bank_transfer_checkout_creates_an_unpaid_order_with_a_proof_deadline_state(): void
    {
        session()->put('ruwah.cart', [$this->variant()->id => 1]);

        $response = $this->post('/checkout', $this->checkoutPayload('bank_transfer'));

        $order = Order::where('customer_name', 'Test Customer')->firstOrFail();

        $response->assertRedirect(route('order.payment', [
            'order' => $order->number,
            'token' => $order->token,
        ]));

        $this->assertSame(Order::METHOD_BANK_TRANSFER, $order->payment_method);
        $this->assertSame(Order::PAYMENT_AWAITING_PROOF, $order->payment_status);
        $this->assertNull($order->payment_proof_path);
        $this->assertSame('pending', $order->status);
        $this->assertFalse($order->isFulfilmentReady());
    }

    #[Test]
    public function cash_on_delivery_checkout_is_unchanged_and_never_exposes_bank_details(): void
    {
        session()->put('ruwah.cart', [$this->variant()->id => 1]);

        $response = $this->post('/checkout', $this->checkoutPayload('order_for_review'));

        $order = Order::where('customer_name', 'Test Customer')->firstOrFail();

        $response->assertRedirect(route('order.show', [
            'order' => $order->number,
            'token' => $order->token,
        ]));

        $this->assertSame('unpaid', $order->payment_status);
        $this->assertTrue($order->isFulfilmentReady());

        $confirmation = $this->get(route('order.show', [
            'order' => $order->number,
            'token' => $order->token,
        ]));

        $confirmation->assertOk();
        $confirmation->assertSee('Cash on Delivery');
        $confirmation->assertDontSee((string) config('ruwah.payments.bank_transfer.account_number'));
        $confirmation->assertDontSee('Upload payment receipt');

        // The payment page must not serve COD orders at all.
        $this->get(route('order.payment', [
            'order' => $order->number,
            'token' => $order->token,
        ]))->assertRedirect();
    }

    #[Test]
    public function bank_transfer_page_shows_server_calculated_total_and_configured_bank_details(): void
    {
        $order = $this->bankOrder();

        $response = $this->get(route('order.payment', [
            'order' => $order->number,
            'token' => $order->token,
        ]));

        $response->assertOk();
        $response->assertSee('Bank Alfalah');
        $response->assertSee('SHUJA UR REHMAN');
        $response->assertSee('09561006807744');
        $response->assertSee($order->number);
        $response->assertSee(number_format($order->total));
        $response->assertSee('Upload payment receipt');
    }

    #[Test]
    public function bank_transfer_page_rejects_a_wrong_token_and_other_orders(): void
    {
        $order = $this->bankOrder();
        $other = $this->bankOrder(['number' => 'RUW-20261210-OTHER1']);

        $this->get(route('order.payment', [
            'order' => $order->number,
            'token' => 'invalid',
        ]))->assertNotFound();

        // A valid token for one order must not unlock another order's proof upload.
        $this->post(route('order.payment.proof', [
            'order' => $other->number,
            'token' => $order->token,
        ]), ['proof' => UploadedFile::fake()->image('receipt.jpg')])
            ->assertNotFound();
    }

    #[Test]
    public function a_valid_receipt_moves_the_order_into_manual_review_without_marking_it_paid(): void
    {
        $order = $this->bankOrder();

        $response = $this->post(route('order.payment.proof', [
            'order' => $order->number,
            'token' => $order->token,
        ]), [
            'proof' => UploadedFile::fake()->image('receipt.jpg', 800, 1200)->size(900),
        ]);

        $response->assertRedirect(route('order.payment', [
            'order' => $order->number,
            'token' => $order->token,
        ]));

        $order->refresh();

        $this->assertSame(Order::PAYMENT_UNDER_REVIEW, $order->payment_status);
        $this->assertNotNull($order->payment_proof_path);
        $this->assertNotNull($order->payment_submitted_at);
        $this->assertNull($order->payment_reviewed_at);
        $this->assertFalse($order->isFulfilmentReady());
        $this->assertNotSame('receipt.jpg', $order->payment_proof_path, 'Stored filenames must be randomised.');

        Storage::disk('local')->assertExists($order->payment_proof_path);

        $this->assertDatabaseHas('payment_reviews', [
            'order_id' => $order->id,
            'action' => PaymentReview::ACTION_PROOF_SUBMITTED,
        ]);
    }

    #[Test]
    public function oversized_and_non_image_receipts_are_rejected_server_side(): void
    {
        $order = $this->bankOrder();
        $url = route('order.payment.proof', ['order' => $order->number, 'token' => $order->token]);

        $this->from(route('order.payment', ['order' => $order->number, 'token' => $order->token]))
            ->post($url, ['proof' => UploadedFile::fake()->image('big.jpg')->size(6000)])
            ->assertSessionHasErrors('proof');

        $this->from(route('order.payment', ['order' => $order->number, 'token' => $order->token]))
            ->post($url, ['proof' => UploadedFile::fake()->create('receipt.pdf', 40, 'application/pdf')])
            ->assertSessionHasErrors('proof');

        $order->refresh();
        $this->assertSame(Order::PAYMENT_AWAITING_PROOF, $order->payment_status);
        $this->assertNull($order->payment_proof_path);
        $this->assertDatabaseCount('payment_reviews', 0);
    }

    #[Test]
    public function a_missing_receipt_is_rejected(): void
    {
        $order = $this->bankOrder();

        $this->from(route('order.payment', ['order' => $order->number, 'token' => $order->token]))
            ->post(route('order.payment.proof', ['order' => $order->number, 'token' => $order->token]), [])
            ->assertSessionHasErrors('proof');

        $this->assertSame(Order::PAYMENT_AWAITING_PROOF, $order->refresh()->payment_status);
    }

    #[Test]
    public function the_uploaded_receipt_is_only_served_to_the_order_owner(): void
    {
        $order = $this->bankOrder();
        $this->postProof($order);

        $order->refresh();

        $ok = $this->get(route('order.payment.proof.show', [
            'order' => $order->number,
            'token' => $order->token,
        ]));

        $ok->assertOk();
        $this->assertStringStartsWith('image/', (string) $ok->headers->get('Content-Type'));

        $this->get(route('order.payment.proof.show', [
            'order' => $order->number,
            'token' => 'invalid',
        ]))->assertNotFound();
    }

    #[Test]
    public function resubmission_replaces_the_receipt_without_creating_a_duplicate_order(): void
    {
        $order = $this->bankOrder();
        $this->postProof($order);
        $firstPath = $order->refresh()->payment_proof_path;

        $this->artisan('ruwah:payment-review', [
            'order' => $order->number,
            '--reject' => 'The amount was not readable.',
            '--reviewer' => 'owner',
        ])->assertSuccessful();

        $order->refresh();
        $this->assertSame(Order::PAYMENT_REJECTED, $order->payment_status);

        $this->postProof($order);
        $order->refresh();

        $this->assertSame(Order::PAYMENT_UNDER_REVIEW, $order->payment_status);
        $this->assertNotSame($firstPath, $order->payment_proof_path);
        Storage::disk('local')->assertMissing($firstPath);
        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(2, $order->paymentReviews()->where('action', PaymentReview::ACTION_PROOF_SUBMITTED)->count());
    }

    #[Test]
    public function review_command_approves_and_rejects_with_an_audit_trail(): void
    {
        $order = $this->bankOrder();
        $this->postProof($order);

        $this->artisan('ruwah:payment-review', [
            'order' => $order->number,
            '--approve' => true,
            '--reviewer' => 'owner',
        ])->assertSuccessful();

        $order->refresh();
        $this->assertSame(Order::PAYMENT_PAID, $order->payment_status);
        $this->assertSame('owner', $order->payment_reviewed_by);
        $this->assertNotNull($order->payment_reviewed_at);
        $this->assertTrue($order->isFulfilmentReady());

        $this->assertDatabaseHas('payment_reviews', [
            'order_id' => $order->id,
            'action' => PaymentReview::ACTION_APPROVED,
            'reviewer' => 'owner',
        ]);

        $second = $this->bankOrder(['number' => 'RUW-20261210-SECND']);
        $this->postProof($second);

        $this->artisan('ruwah:payment-review', [
            'order' => $second->number,
            '--reject' => 'Transfer not found on the statement.',
            '--reviewer' => 'owner',
        ])->assertSuccessful();

        $second->refresh();
        $this->assertSame(Order::PAYMENT_REJECTED, $second->payment_status);
        $this->assertSame('Transfer not found on the statement.', $second->payment_rejection_reason);
        $this->assertFalse($second->isFulfilmentReady());
    }

    #[Test]
    public function review_command_will_not_approve_without_a_receipt(): void
    {
        $order = $this->bankOrder();

        $this->artisan('ruwah:payment-review', [
            'order' => $order->number,
            '--approve' => true,
        ])->assertFailed();

        $this->assertSame(Order::PAYMENT_AWAITING_PROOF, $order->refresh()->payment_status);
    }

    #[Test]
    public function bank_transfer_checkout_fails_closed_when_bank_details_are_missing(): void
    {
        config()->set('ruwah.payments.bank_transfer.account_number', null);
        session()->put('ruwah.cart', [$this->variant()->id => 1]);

        $this->from('/checkout')
            ->post('/checkout', $this->checkoutPayload('bank_transfer'))
            ->assertRedirect('/checkout')
            ->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('orders', 0);
    }

    #[Test]
    public function a_reviewed_order_cannot_be_overwritten_by_another_upload(): void
    {
        $order = $this->bankOrder();
        $this->postProof($order);

        $this->artisan('ruwah:payment-review', [
            'order' => $order->number,
            '--approve' => true,
        ])->assertSuccessful();

        $path = $order->refresh()->payment_proof_path;

        $this->postProof($order)->assertRedirect();

        $order->refresh();
        $this->assertSame(Order::PAYMENT_PAID, $order->payment_status);
        $this->assertSame($path, $order->payment_proof_path);
    }

    #[Test]
    public function admin_payment_review_routes_block_guests_and_non_admins_and_allow_authorised_admin(): void
    {
        $order = $this->bankOrder();
        $this->postProof($order);

        // Guest denied (401)
        $this->getJson(route('admin.payments.index'))->assertUnauthorized();
        $this->postJson(route('admin.payments.approve', $order))->assertUnauthorized();

        // Non-admin authenticated user denied (403)
        $regularUser = \App\Models\User::factory()->create(['email' => 'customer@example.com']);
        config()->set('ruwah.payments.bank_transfer.admin_emails', ['admin@ruwahfragrances.com']);

        $this->actingAs($regularUser)
            ->getJson(route('admin.payments.index'))
            ->assertForbidden();

        $this->actingAs($regularUser)
            ->postJson(route('admin.payments.approve', $order))
            ->assertForbidden();

        // Authorised admin allowed
        $admin = \App\Models\User::factory()->create(['email' => 'admin@ruwahfragrances.com']);

        $this->actingAs($admin)
            ->getJson(route('admin.payments.index'))
            ->assertOk()
            ->assertJsonPath('orders.0.number', $order->number);

        $this->actingAs($admin)
            ->get(route('admin.payments.proof', $order))
            ->assertOk();

        $this->actingAs($admin)
            ->postJson(route('admin.payments.approve', $order))
            ->assertOk()
            ->assertJsonPath('payment_status', Order::PAYMENT_PAID)
            ->assertJsonPath('fulfilment_ready', true);

        $this->assertSame(Order::PAYMENT_PAID, $order->fresh()->payment_status);
    }

    #[Test]
    public function optional_iban_renders_only_when_configured_via_environment(): void
    {
        $order = $this->bankOrder();

        config()->set('ruwah.payments.bank_transfer.iban', null);
        $this->get(route('order.payment', ['order' => $order->number, 'token' => $order->token]))
            ->assertOk()
            ->assertDontSee('Copy IBAN');

        config()->set('ruwah.payments.bank_transfer.iban', 'PK00TEST0000000000000000');
        $this->get(route('order.payment', ['order' => $order->number, 'token' => $order->token]))
            ->assertOk()
            ->assertSee('PK00TEST0000000000000000');
    }

    private function variant(): ProductVariant
    {
        return ProductVariant::where('sku', 'RUW-AURA-STD')->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function bankOrder(array $overrides = []): Order
    {
        return Order::create(array_merge([
            'number' => 'RUW-20261210-BANK01',
            'token' => 'test-token-'.uniqid(),
            'customer_name' => 'Test Customer',
            'email' => 'test@example.com',
            'phone' => '03001234567',
            'address' => 'House 1, Street 2',
            'city' => 'Lahore',
            'province' => 'Punjab',
            'notes' => null,
            'subtotal' => 3800,
            'shipping_total' => 0,
            'total' => 3800,
            'currency' => 'PKR',
            'payment_method' => Order::METHOD_BANK_TRANSFER,
            'payment_status' => Order::PAYMENT_AWAITING_PROOF,
            'status' => 'pending',
            'placed_at' => now(),
        ], $overrides));
    }

    private function postProof(Order $order)
    {
        return $this->post(route('order.payment.proof', [
            'order' => $order->number,
            'token' => $order->token,
        ]), [
            'proof' => UploadedFile::fake()->image('receipt.jpg', 800, 1200)->size(900),
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function checkoutPayload(string $method, array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'Test Customer',
            'email' => 'test@example.com',
            'phone' => '03001234567',
            'address' => 'House 1, Street 2',
            'city' => 'Lahore',
            'province' => 'Punjab',
            'payment_method' => $method,
            'notes' => 'Order for review',
        ], $overrides);
    }
}
