<?php
return [
    // Auto-capture non-cash payments in development/testing only.
    // Controlled by env var PAYMENT_AUTO_CAPTURE_IN_DEV (default: false)
    'auto_capture_non_cash' => env('PAYMENT_AUTO_CAPTURE_IN_DEV', false),
    // When true, settling dues will debit the driver's platform wallet (legacy behavior).
    // When false, settling dues will mark DriverCommissionDue rows as reduced/settled without
    // creating a wallet-debit transaction. Default: false to avoid double-debits when cash
    // bookings have already credited the wallet.
    'settle_dues_with_wallet_debit' => env('SETTLE_DUES_WITH_WALLET_DEBIT', false),

    // When true, captured (non-cash) payment remainder will be credited to the driver's
    // platform wallet. When false, the remainder will be treated as pending payout (not
    // reflected in wallet balance). Default: false to keep wallet reflecting cash-credit only.
    'credit_capture_to_wallet' => env('CREDIT_CAPTURE_TO_WALLET', false),
];
