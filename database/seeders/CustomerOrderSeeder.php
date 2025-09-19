<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Support\Str;
use App\Models\OrderItem;
use App\Models\Product;
class CustomerOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = Customer::factory()->count(20)->create();

        // Ensure we have some products
        if (Product::count() < 5) {
            Product::factory()->count(10)->create();
        }

        $products = Product::all();

        foreach ($customers as $customer) {
            // Create random number of orders for each customer (1-3)
            $ordersCount = rand(1, 3);

            for ($i = 0; $i < $ordersCount; $i++) {
                $subtotal = 0;

                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                    'customer_id' => $customer->id,
                    'user_id' => $customer->user_id ?? 1,
                    'status' => ['pending', 'processing', 'completed', 'cancelled'][rand(0,3)],
                    'currency' => ['USD', 'EUR', 'GBP', 'INR'][rand(0,3)],
                    'country' => fake()->country(),
                    'street_address' => fake()->streetAddress(),
                    'city' => fake()->city(),
                    'state_province' => fake()->state(),
                    'zip_postal' => fake()->postcode(),
                    'notes' => fake()->sentence(),
                    'subtotal' => 0, // will update after items
                    'total' => 0, // will update after items
                ]);

                // Create 1-5 items per order
                $itemsCount = rand(1, 5);
                for ($j = 0; $j < $itemsCount; $j++) {
                    $product = $products->random();
                    $quantity = rand(1, 10);
                    $unitPrice = $product->price ?? rand(10, 100);
                    $totalPrice = $quantity * $unitPrice;
                    $subtotal += $totalPrice;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => $totalPrice,
                    ]);
                }

                // Update subtotal and total
                $order->update([
                    'subtotal' => $subtotal,
                    'total' => $subtotal + rand(0, 50), // random extra charges
                ]);
            }
        }
    }
}
