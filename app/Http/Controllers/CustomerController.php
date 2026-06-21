<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;

class CustomerController extends Controller
{
    // 1. Menampilkan Katalog Menu Digital
    public function index()
    {
        // Ambil tenant yang buka beserta menu yang tersedia
        $tenants = Tenant::where('is_open', true)
            ->with(['menus' => function ($query) {
                $query->where('is_available', true);
            }])->get();

        return view('customer.menu', compact('tenants'));
    }

    // 2. Menyimpan Pesanan
    public function storeOrder(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'room_number' => 'required|string|max:100',
            'items' => 'required|array',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:0',
        ]);

        // Saring hanya item menu yang porsinya diisi lebih dari 0
        $orderedItems = array_filter($request->items, function ($item) {
            return isset($item['quantity']) && (int)$item['quantity'] > 0;
        });

        // Jika pembeli menekan pesan tapi porsi 0 semua
        if (empty($orderedItems)) {
            return back()->with('error', 'Silakan pilih minimal 1 porsi makanan.');
        }

        DB::transaction(function () use ($request, $orderedItems) {
            $totalPrice = 0;

            // Hitung total harga
            foreach ($orderedItems as $item) {
                $menu = DB::table('menus')->where('id', $item['menu_id'])->first();
                $totalPrice += $menu->price * $item['quantity'];
            }

            // Simpan pesanan utama
            $order = Order::create([
                'customer_id' => Auth::id(),
                'tenant_id' => $request->tenant_id,
                'room_number' => $request->room_number,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            // Simpan rincian item
            foreach ($orderedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                ]);
            }
        });

        return redirect()->route('customer.orders')->with('success', 'Pesanan berhasil dikirim ke Kantin!');
    }

    // 3. Menampilkan Halaman Riwayat
    public function orders()
    {
        $orders = Order::where('customer_id', Auth::id())
            ->with(['tenant', 'items.menu'])
            ->latest()
            ->get();

        return view('customer.orders', compact('orders'));
    }

    // 4. Menampilkan Halaman Detail Item
    public function showItem($id)
    {
        // Panggil model Menu (Pastikan kamu sudah menambahkan 'use App\Models\Menu;' di bagian atas file)
        $menu = \App\Models\Menu::with('tenant')->findOrFail($id);

        return view('customer.show', compact('menu'));
    }

    // 5. Menampilkan Halaman Keranjang
    public function cartIndex()
    {
        $cart = session()->get('cart', []);
        return view('customer.cart', compact('cart'));
    }

    // 6. Menambahkan Item ke Keranjang (Session)
    public function addToCart(Request $request)
    {
        $menu = Menu::with('tenant')->findOrFail($request->menu_id);
        $cart = session()->get('cart', []);

        // Jika menu sudah ada di keranjang, tambahkan jumlahnya
        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity'] += $request->quantity;
            $cart[$menu->id]['notes'] = $request->notes;
        } else {
            // Jika belum ada, buat data baru
            $cart[$menu->id] = [
                'menu_id' => $menu->id,
                'name' => $menu->item_name,
                'price' => $menu->price,
                'quantity' => $request->quantity,
                'notes' => $request->notes,
                'tenant_id' => $menu->tenant_id,
                'tenant_name' => $menu->tenant->tenant_name
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('customer.cart')->with('success', 'Berhasil ditambahkan ke keranjang!');
    }

    // 7. Proses Checkout dari Keranjang ke Database
    public function checkoutCart(Request $request)
    {
        $request->validate([
            'room_number' => 'required|string|max:100',
            'items' => 'required|array',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang belanja kamu kosong!');
        }

        // Kelompokkan pesanan berdasarkan stan (Tenant) agar penjual tidak bingung
        $groupedByTenant = [];
        foreach ($request->items as $menuId => $data) {
            if (isset($cart[$menuId]) && $data['quantity'] > 0) {
                $item = $cart[$menuId];
                $item['quantity'] = $data['quantity'];
                $groupedByTenant[$item['tenant_id']][] = $item;
            }
        }

        if (empty($groupedByTenant)) {
            return back()->with('error', 'Tidak ada item yang dicheckout.');
        }

        DB::transaction(function () use ($groupedByTenant, $request) {
            foreach ($groupedByTenant as $tenantId => $items) {
                $subTotal = 0;
                foreach ($items as $item) {
                    $subTotal += $item['price'] * $item['quantity'];
                }

                $ongkir = 2000; // Biaya antar sesuai desain UI
                $totalPrice = $subTotal + $ongkir;

                $order = Order::create([
                    'customer_id' => Auth::id(),
                    'tenant_id' => $tenantId,
                    'room_number' => $request->room_number,
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                ]);

                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $item['menu_id'],
                        'quantity' => $item['quantity'],
                    ]);
                }
            }
        });

        // Kosongkan keranjang setelah sukses
        session()->forget('cart');
        return redirect()->route('customer.orders')->with('success', 'Pesanan keranjang berhasil dikirim!');
    }

    // 8. Menampilkan Halaman History Lengkap
    public function history()
    {
        // Ambil semua pesanan milik user ini (termasuk yang selesai)
        $orders = Order::where('customer_id', Auth::id())
            ->with(['tenant', 'items.menu'])
            ->latest()
            ->get();

        // Hitung statistik singkat untuk bagian Bento Box
        $totalPesanan = $orders->count();
        $pesananBulanIni = $orders->where('created_at', '>=', now()->startOfMonth())->count();

        return view('customer.history', compact('orders', 'totalPesanan', 'pesananBulanIni'));
    }
}
