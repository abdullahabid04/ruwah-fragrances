<?php

return [
    /*
    | Maximum quantity a customer may add for a single variant in one cart line.
    | Server-side validation always wins over browser values.
    */
    'max_quantity' => env('RUWAH_MAX_QUANTITY', 10),

    /*
    | Visible bottle-base position in each square packshot.
    |
    | Owner-supplied bottle-only cut-outs are framed by the media build step so
    | every bottle rests at 84% of its square. FORGE and the two sets still use
    | the original source packshots with their measured base ratios.
    */
    'product_image_base_ratios' => [
        'default' => 0.807,
        'aura' => 0.84,
        'forge' => 0.782,
        'ignite' => 0.84,
        'prime' => 0.84,
        'vogue' => 0.84,
        'curated-set' => 0.806,
    ],

    'payments' => [
        'bank_transfer' => [
            // Owner reference: 09_PAYMENT_SETUP/REFERENCE/BANK_TRANSFER_DETAILS_OWNER_REFERENCE.webp
            // Override every value in the deployment environment; never hardcode in views.
            'bank_name' => env('RUWAH_BANK_NAME', 'Bank Alfalah'),
            'account_title' => env('RUWAH_BANK_ACCOUNT_TITLE', 'SHUJA UR REHMAN'),
            'account_number' => env('RUWAH_BANK_ACCOUNT_NUMBER', '09561006807744'),
            'iban' => env('RUWAH_BANK_IBAN'),
            'admin_emails' => array_values(array_filter(array_map('trim', explode(',', (string) env('RUWAH_ADMIN_EMAILS', ''))))),
            'proof_disk' => env('RUWAH_PAYMENT_PROOF_DISK', 'local'),
            'proof_directory' => 'payment-proofs',
            'max_proof_kb' => (int) env('RUWAH_PAYMENT_PROOF_MAX_KB', 5120),
            'allowed_mimes' => ['image/jpeg', 'image/png', 'image/webp'],
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'webp'],
            // Retention is an owner decision; null means "keep until the owner sets a policy".
            'retention_days' => env('RUWAH_PAYMENT_PROOF_RETENTION_DAYS'),
        ],
    ],

    'brand' => [
        'name' => 'RUWAH Fragrances',
        'tagline' => 'Presence Redefined',
        'email' => 'info@ruwahfragrances.com',
        'sales_email' => 'sales@ruwahfragrances.com',
        'whatsapp' => '+92 309 5021205',
        'whatsapp_url' => 'https://wa.me/923095021205',
        'instagram' => 'https://www.instagram.com/ruwahfragrances',
        'tiktok' => 'https://www.tiktok.com/@ruwahfragrances',
        'facebook' => 'https://www.facebook.com/ruwahfragrances',
    ],
];
