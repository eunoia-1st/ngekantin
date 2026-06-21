<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantController extends Controller
{
    public function index()
    {
        // Cari data tenant berdasarkan user yang sedang login
        $tenant = Tenant::where('user_id', Auth::id())->firstOrFail();

        // Ambil pesanan yang belum selesai
        $orders = Order::where('tenant_id', $tenant->id)
            ->whereIn('status', ['pending', 'diproses'])
            ->with(['customer', 'items.menu'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Hitung statistik untuk header dasbor
        $activeCount = $orders->count();
        $completedCount = Order::where('tenant_id', $tenant->id)
            ->whereDate('created_at', today())
            ->where('status', 'selesai')
            ->count();

        return view('tenant.dashboard', compact('tenant', 'orders', 'activeCount', 'completedCount'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
