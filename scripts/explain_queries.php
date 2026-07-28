<?php
// scripts/explain_queries.php
// Simple EXPLAIN runner using the application's DB connection.
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make('Illuminate\\Contracts\\Console\\Kernel');
$kernel->bootstrap();

$db = $app->make('db');

function explainQuerySimple($db, $builder, $label = null) {
    $sql = $builder->toSql();
    $bindings = $builder->getBindings();
    echo PHP_EOL . '=== EXPLAIN: ' . (($label !== null) ? $label : $sql) . PHP_EOL;
    $rows = $db->select('EXPLAIN ' . $sql, $bindings);
    foreach ($rows as $r) {
        echo implode(' | ', (array) $r) . PHP_EOL;
    }
}

echo 'Running simple EXPLAINs using the app DB connection' . PHP_EOL;

// Representative queries to inspect:
$ridesQuery = $db->table('bookings')
    ->leftJoin('users as customers', 'customers.id', '=', 'bookings.user_id')
    ->leftJoin('users as drivers', 'drivers.id', '=', 'bookings.driver_id')
    ->select(['bookings.*', 'customers.name as customer_name_user', 'drivers.name as driver_name_user'])
    ->orderByDesc('bookings.created_at');
explainQuerySimple($db, $ridesQuery, 'admin.ride-history base');

$ridesStatus = (clone $ridesQuery)->where('bookings.booking_status', 'completed');
explainQuerySimple($db, $ridesStatus, 'ride-history with booking_status filter');

$q = 'John';
$escaped = addcslashes($q, '%_\\');
$term = '%' . $escaped . '%';
$ridesSearch = $db->table('bookings')
    ->leftJoin('users as customers', 'customers.id', '=', 'bookings.user_id')
    ->leftJoin('users as drivers', 'drivers.id', '=', 'bookings.driver_id')
    ->select(['bookings.*', 'customers.name as customer_name_user', 'drivers.name as driver_name_user'])
    ->where(function($sub) use ($term) {
        $sub->where('customers.name', 'like', $term)
            ->orWhere('bookings.customer_name', 'like', $term)
            ->orWhere('bookings.customer_phone', 'like', $term)
            ->orWhere('bookings.booking_status', 'like', $term)
            ->orWhere('bookings.payment_status', 'like', $term)
            ->orWhere('bookings.created_at', 'like', $term)
            ->orWhere('bookings.pickup_time', 'like', $term)
            ->orWhere('bookings.arrival_date', 'like', $term);
    })
    ->orderByDesc('bookings.created_at');
explainQuerySimple($db, $ridesSearch, 'ride-history with search LIKE');

// 3b) Simulate boolean FULLTEXT variant for the same search
$booleanQuery = '+John*';
$ridesSearchFT = $db->table('bookings')
    ->leftJoin('users as customers', 'customers.id', '=', 'bookings.user_id')
    ->leftJoin('users as drivers', 'drivers.id', '=', 'bookings.driver_id')
    ->select(['bookings.*', 'customers.name as customer_name_user', 'drivers.name as driver_name_user'])
    ->whereRaw('MATCH(bookings.customer_name, bookings.customer_phone) AGAINST (? IN BOOLEAN MODE)', [$booleanQuery])
    ->orderByDesc('bookings.created_at');
explainQuerySimple($db, $ridesSearchFT, 'ride-history with MATCH...AGAINST fulltext (boolean)');

$recentBookings = $db->table('bookings')->where('user_id', 1)->orderByDesc('created_at')->limit(5);
explainQuerySimple($db, $recentBookings, 'customer recent bookings (user_id)');

$totalSpent = $db->table('bookings')->where('user_id', 1)->where('payment_status', 'paid')->selectRaw('SUM(actual_fare) as s');
explainQuerySimple($db, $totalSpent, 'customer totalSpent sum (user_id + payment_status)');

$walletTx = $db->table('driver_wallet_transactions')->where('driver_id', 1)->orderByDesc('created_at')->limit(50);
explainQuerySimple($db, $walletTx, 'driver_wallet_transactions recent by driver');

echo PHP_EOL . 'EXPLAINs complete.' . PHP_EOL;
