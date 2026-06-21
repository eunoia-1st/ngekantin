<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth; // 1. Tambahkan import ini

class DashboardController extends Controller
{
    /**
     * Mengatur gerbang masuk utama setelah berhasil melewati proses autentikasi.
     */
    public function index(): RedirectResponse
    {
        // 2. Ubah menjadi Auth::user()
        if (Auth::user()->role === 'tenant') {
            return redirect()->route('tenant.dashboard');
        }

        return redirect()->route('customer.menu');
    }
}
