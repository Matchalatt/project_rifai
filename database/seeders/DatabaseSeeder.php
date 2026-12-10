<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@techstore.test'],
            [
                'name' => 'Admin TechStore',
                'password' => Hash::make('admin123'),
                'address' => 'Jl. Pemuda No. 100',
                'house_number' => '100',
                'phone_number' => '081234567890',
                'city' => 'Semarang',
                'roles' => 'ADMIN',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'dimas.pratama@example.com'],
            [
                'name' => 'Dimas Pratama',
                'password' => Hash::make('password123'),
                'address' => 'Jl. Soekarno Hatta',
                'house_number' => '12A',
                'phone_number' => '081398765432',
                'city' => 'Semarang',
                'roles' => 'USER',
            ]
        );

        $this->call(ProductSeeder::class);

        if (Order::count() === 0) {
            $keyboard = Product::where('product_name', 'like', '%Keychron%')->first();
            $mouse = Product::where('product_name', 'like', '%MX Master%')->first();

            if ($keyboard) {
                $order1 = Order::create([
                    'user_id' => $customer->id,
                    'product_id' => $keyboard->id,
                    'quantity' => 1,
                    'total' => $keyboard->price,
                    'status' => 'PAID',
                    'payment_url' => '',
                ]);
                $order1->update([
                    'payment_url' => Order::buildWhatsAppUrl($order1, $customer, $keyboard),
                ]);
            }

            if ($mouse) {
                $order2 = Order::create([
                    'user_id' => $customer->id,
                    'product_id' => $mouse->id,
                    'quantity' => 2,
                    'total' => $mouse->price * 2,
                    'status' => 'PENDING',
                    'payment_url' => '',
                ]);
                $order2->update([
                    'payment_url' => Order::buildWhatsAppUrl($order2, $customer, $mouse),
                ]);
            }
        }
    }
}
