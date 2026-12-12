<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Minimal additive change for the manual bank-transfer path. COD orders keep
     * using the existing payment_method value and never touch these columns.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_proof_path')->nullable()->after('payment_status');
            $table->string('payment_proof_name')->nullable()->after('payment_proof_path');
            $table->string('payment_proof_mime', 120)->nullable()->after('payment_proof_name');
            $table->unsignedInteger('payment_proof_size')->nullable()->after('payment_proof_mime');
            $table->timestamp('payment_submitted_at')->nullable()->after('payment_proof_size');
            $table->timestamp('payment_reviewed_at')->nullable()->after('payment_submitted_at');
            $table->string('payment_reviewed_by')->nullable()->after('payment_reviewed_at');
            $table->text('payment_rejection_reason')->nullable()->after('payment_reviewed_by');
        });

        Schema::create('payment_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('action', 32);
            $table->string('reviewer')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_reviews');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_proof_path',
                'payment_proof_name',
                'payment_proof_mime',
                'payment_proof_size',
                'payment_submitted_at',
                'payment_reviewed_at',
                'payment_reviewed_by',
                'payment_rejection_reason',
            ]);
        });
    }
};
