<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAndTenantSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Customer (Mahasiswa)
        User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad@undana.id', // Bisa disesuaikan dengan email mahasiswa
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@undana.id',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        // 2. Buat Akun Tenant 1 & Profil Stannya
        $tenantUser1 = User::create([
            'name' => 'Pemilik Ayam Geprek',
            'email' => 'geprek@kantin.com',
            'password' => Hash::make('tenant123'),
            'role' => 'tenant',
        ]);

        Tenant::create([
            'user_id' => $tenantUser1->id,
            'tenant_name' => 'Ayam Geprek Kampus',
            'is_open' => true,
        ]);

        // 3. Buat Akun Tenant 2 & Profil Stannya
        $tenantUser2 = User::create([
            'name' => 'Pemilik Soto Banjar',
            'email' => 'sotobanjar@kantin.com',
            'password' => Hash::make('tenant123'),
            'role' => 'tenant',
        ]);

        Tenant::create([
            'user_id' => $tenantUser2->id,
            'tenant_name' => 'Soto Banjar Rasa Borneo',
            'is_open' => true,
        ]);
    }
}
