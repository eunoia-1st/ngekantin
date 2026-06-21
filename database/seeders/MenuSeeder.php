<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil data tenant berdasarkan nama yang dibuat di UserAndTenantSeeder
        $geprek = Tenant::where('tenant_name', 'Ayam Geprek Kampus')->first();
        $soto = Tenant::where('tenant_name', 'Soto Banjar Rasa Borneo')->first();

        // Isi Menu untuk Stan Ayam Geprek
        if ($geprek) {
            Menu::create([
                'tenant_id' => $geprek->id,
                'item_name' => 'Ayam Geprek Level 3',
                'price' => 15000,
                'is_available' => true,
            ]);

            Menu::create([
                'tenant_id' => $geprek->id,
                'item_name' => 'Ayam Geprek Keju Mozzarella',
                'price' => 20000,
                'is_available' => true,
            ]);

            Menu::create([
                'tenant_id' => $geprek->id,
                'item_name' => 'Es Teh Manis',
                'price' => 5000,
                'is_available' => true,
            ]);
        }

        // Isi Menu untuk Stan Soto Banjar
        if ($soto) {
            Menu::create([
                'tenant_id' => $soto->id,
                'item_name' => 'Soto Banjar Premium + Nasi',
                'price' => 18000,
                'is_available' => true,
            ]);

            Menu::create([
                'tenant_id' => $soto->id,
                'item_name' => 'Es Jeruk Peras',
                'price' => 6000,
                'is_available' => true,
            ]);
        }
    }
}
