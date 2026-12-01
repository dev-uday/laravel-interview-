<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::disableQueryLog();

        // ---------------------------------------------------------
        // 1. Seed 5,000 Customers (UPDATED_AT = null)
        // ---------------------------------------------------------
        $hashedPassword = Hash::make('password');
        $customerRows = [];

        for ($i = 1; $i <= 5000; $i++) {
            $customerRows[] = [
                'email'      => "customer{$i}@example.com",
                'password'   => $hashedPassword,
                'created_at' => now()->subDays(mt_rand(1, 365))->toDateTimeString(),
            ];

            if ($i % 1000 === 0) {
                DB::table('customers')->insert($customerRows);
                $customerRows = [];
            }
        }

        // ---------------------------------------------------------
        // 2. Seed 5,000 Products ($timestamps = false)
        // ---------------------------------------------------------
        $productRows = [];

        for ($i = 1; $i <= 5000; $i++) {
            $productRows[] = [
                'name'   => fake()->words(3, true) . " #{$i}",
                'amount' => fake()->randomFloat(2, 100, 15000),
            ];

            if ($i % 1000 === 0) {
                DB::table('products')->insert($productRows);
                $productRows = [];
            }
        }

        // Load IDs & product prices into memory for fast lookup
        $customerIds = DB::table('customers')->pluck('id')->all();
        $productsMap = DB::table('products')->pluck('amount', 'id')->all();
        $productIds  = array_keys($productsMap);

        // ---------------------------------------------------------
        // 3, 4, 5. Seed 200,000 Payments, Orders & Status Histories
        // ---------------------------------------------------------
        $statuses       = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $paymentMethods = ['upi', 'credit_card', 'debit_card', 'net_banking', 'cod'];
        $cities         = ['Mumbai', 'Delhi', 'Bengaluru', 'Hyderabad', 'Ahmedabad', 'Chennai', 'Kolkata', 'Pune', 'Jaipur', 'Rajkot'];

        $statusProgression = [
            'pending'    => [],
            'processing' => ['pending'],
            'shipped'    => ['pending', 'processing'],
            'delivered'  => ['pending', 'processing', 'shipped'],
            'cancelled'  => ['pending'],
        ];

        $totalRecords = 200000;
        $chunkSize    = 2000; // 100 batches of 2,000

        // Fetch starting auto-increment IDs so we don't need extra SELECT queries per batch
        $nextPaymentId = ((int) DB::table('payments')->max('id')) + 1;
        $nextOrderId   = ((int) DB::table('orders')->max('id')) + 1;

        for ($batch = 0; $batch < ($totalRecords / $chunkSize); $batch++) {
            $paymentsBatch  = [];
            $ordersBatch    = [];
            $historiesBatch = [];

            for ($j = 0; $j < $chunkSize; $j++) {
                $customerId = $customerIds[array_rand($customerIds)];
                $productId  = $productIds[array_rand($productIds)];
                $quantity   = mt_rand(1, 3);
                $total      = round($productsMap[$productId] * $quantity, 2);
                $status     = $statuses[array_rand($statuses)];
                $createdAt  = now()->subMinutes(mt_rand(1, 525600))->toDateTimeString();

                $paymentId = $nextPaymentId++;
                $orderId   = $nextOrderId++;

                // 4. Payment (UPDATED_AT = null)
                $paymentsBatch[] = [
                    'id'           => $paymentId,
                    'product_id'   => $productId,
                    'customer_id'  => $customerId,
                    'total_amount' => $total,
                    'method'       => $paymentMethods[array_rand($paymentMethods)],
                    'address'      => mt_rand(10, 999) . ', MG Road, ' . $cities[array_rand($cities)],
                    'created_at'   => $createdAt,
                ];

                // 2. Order (standard timestamps)
                $ordersBatch[] = [
                    'id'          => $orderId,
                    'customer_id' => $customerId,
                    'product_id'  => $productId,
                    'payment_id'  => $paymentId,
                    'status'      => $status,
                    'created_at'  => $createdAt,
                    'updated_at'  => $createdAt,
                ];

                // 3. OrderStatusHistory ($timestamps = false, JSON columns)
                $pastSteps = array_map(fn ($pastStatus) => [
                    'status'     => $pastStatus,
                    'changed_at' => $createdAt,
                ], $statusProgression[$status]);

                $historiesBatch[] = [
                    'order_id' => $orderId,
                    'active'   => json_encode([
                        'status'     => $status,
                        'updated_at' => $createdAt,
                    ]),
                    'archives' => json_encode($pastSteps),
                ];
            }

            DB::table('payments')->insert($paymentsBatch);
            DB::table('orders')->insert($ordersBatch);
            DB::table('order_status_histories')->insert($historiesBatch);
        }
    }
}
