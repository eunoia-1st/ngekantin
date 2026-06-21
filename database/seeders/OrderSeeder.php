<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tenant;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('role', 'customer')->first();
        $geprekTenant = Tenant::where('tenant_name', 'Ayam Geprek Kampus')->first();

        if ($customer && $geprekTenant) {
            // Ambil menu dari stan ayam geprek
            $menuGeprek = Menu::where('tenant_id', $geprekTenant->id)->where('item_name', 'Ayam Geprek Level 3')->first();
            $menuMinum = Menu::where('tenant_id', $geprekTenant->id)->where('item_name', 'Es Teh Manis')->first();

            if ($menuGeprek && $menuMinum) {
                // 1. Buat Nota Utama Order (Simulasi ke Gedung E Ruang 302)
                $order = Order::create([
                    'customer_id' => $customer->id,
                    'tenant_id' => $geprekTenant->id,
                    'room_number' => 'Gedung E Ruang 302',
                    'total_price' => 20000, // (15000 * 1) + (5000 * 1)
                    'status' => 'pending',
                ]);

                // 2. Isi Detail Item Makanan yang dibeli
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menuGeprek->id,
                    'quantity' => 1,
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menuMinum->id,
                    'quantity' => 1,
                ]);
            }
        }
    }
}
