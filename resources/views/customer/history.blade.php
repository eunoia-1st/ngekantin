<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>KantinKu - Riwayat Pesanan</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9f9ff;
            min-height: max(884px, 100dvh);
            -webkit-tap-highlight-color: transparent;
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    "colors": {
                        "secondary-container": "#6cf8bb",
                        "primary-fixed": "#dbe1ff",
                        "outline-variant": "#c3c5d7",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-highest": "#dce2f7",
                        "surface-container-low": "#f1f3ff",
                        "surface-container": "#e9edff",
                        "primary": "#003fb1",
                        "on-surface-variant": "#434654",
                        "on-secondary-container": "#00714d",
                        "secondary": "#006c49",
                        "background": "#f9f9ff",
                        "outline": "#737686",
                        "error-container": "#ffdad6",
                        "on-error-container": "#93000a"
                    },
                    borderRadius: {
                        "xl": "0.75rem",
                        "2xl": "1rem"
                    },
                    spacing: {
                        "xs": "4px",
                        "sm": "8px",
                        "md": "16px",
                        "lg": "24px",
                        "container-margin": "16px"
                    },
                    fontFamily: {
                        "body-lg": ["Inter"],
                        "label-bold": ["Inter"],
                        "headline-md": ["Inter"]
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-background text-[#141b2b] selection:bg-secondary-container">

    <!-- TopAppBar -->
    <header
        class="w-full sticky top-0 z-50 bg-[#f9f9ff] shadow-sm flex items-center justify-between px-4 py-2 w-full max-w-md mx-auto left-1/2 -translate-x-1/2">
        <div class="flex items-center gap-4">
            <a href="{{ route('customer.menu') }}"
                class="active:scale-95 transition-transform duration-150 p-2 rounded-full hover:bg-surface-container flex items-center justify-center">
                <span class="material-symbols-outlined text-primary">arrow_back</span>
            </a>
            <h1 class="text-xl font-bold text-primary">Riwayat Pesanan</h1>
        </div>
        <div class="flex items-center gap-2">
            <button
                class="active:scale-95 transition-transform duration-150 p-2 rounded-full hover:bg-surface-container">
                <span class="material-symbols-outlined text-primary">filter_list</span>
            </button>
        </div>
    </header>

    <!-- Main Content Canvas -->
    <main class="px-4 py-6 space-y-4 pb-32 max-w-md mx-auto">
        <!-- Summary Stats (Bento-style micro cards) -->
        <div class="grid grid-cols-2 gap-2 mb-6">
            <div class="p-4 rounded-xl bg-[#dbe1ff] text-[#00174d] shadow-sm flex flex-col justify-between">
                <p class="text-xs font-bold opacity-80 uppercase">Total Pesanan</p>
                <h2 class="text-3xl font-bold mt-1">{{ $totalPesanan }}</h2>
            </div>
            <div
                class="p-4 rounded-xl bg-secondary-container text-on-secondary-container shadow-sm flex flex-col justify-between">
                <p class="text-xs font-bold opacity-80 uppercase">Bulan Ini</p>
                <h2 class="text-3xl font-bold mt-1">{{ $pesananBulanIni }}</h2>
            </div>
        </div>

        <!-- History List Dinamis dari Database -->
        <div class="space-y-4">
            @forelse($orders as $order)
                <!-- Order Card -->
                <div
                    class="bg-white rounded-xl border border-outline-variant p-4 shadow-sm hover:shadow-md transition-all group overflow-hidden relative">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex items-center gap-2">
                            <div
                                class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center overflow-hidden">
                                <img src="https://placehold.co/200x200/e9edff/003fb1?text={{ urlencode(substr($order->tenant->tenant_name, 0, 1)) }}"
                                    class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h3 class="text-base font-bold">{{ $order->tenant->tenant_name }}</h3>
                                <p class="text-xs font-bold text-on-surface-variant flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">calendar_month</span>
                                    {{ $order->created_at->format('d M Y • H:i') }}
                                </p>
                            </div>
                        </div>

                        <!-- Logika Warna Status Badge -->
                        @if ($order->status === 'selesai')
                            <span
                                class="px-2 py-1 bg-secondary-container/30 text-on-secondary-container text-xs font-bold rounded-full">Selesai</span>
                        @elseif($order->status === 'batal')
                            <span
                                class="px-2 py-1 bg-error-container text-on-error-container text-xs font-bold rounded-full">Dibatalkan</span>
                        @else
                            <!-- Jika masih pending/diproses, berikan badge berbeda dan link untuk melacaknya -->
                            <a href="{{ route('customer.orders') }}"
                                class="px-2 py-1 bg-primary text-white text-xs font-bold rounded-full animate-pulse">Sedang
                                Aktif</a>
                        @endif
                    </div>

                    <div class="py-2 border-t border-b border-outline-variant mb-2">
                        <p class="text-sm text-on-surface-variant italic">
                            @foreach ($order->items as $item)
                                {{ $item->menu->item_name }} (x{{ $item->quantity }}){{ !$loop->last ? ', ' : '' }}
                            @endforeach
                        </p>
                    </div>

                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-xs font-bold text-on-surface-variant">Total Pembayaran</p>
                            <p class="text-lg font-bold text-primary">
                                Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('customer.menu') }}"
                            class="flex items-center gap-2 px-4 py-2 bg-[#e9edff] hover:bg-[#dbe1ff] text-primary font-bold text-sm rounded-xl transition-colors active:scale-95 duration-150">
                            <span class="material-symbols-outlined text-[18px]">refresh</span>
                            Pesan Lagi
                        </a>
                    </div>
                </div>
            @empty
                <!-- Empty State Suggestion Jika Belum Ada Pesanan -->
                <div
                    class="p-6 rounded-2xl bg-[#dce2f7]/30 border-2 border-dashed border-outline-variant flex flex-col items-center text-center gap-2 mt-8">
                    <span class="material-symbols-outlined text-outline" style="font-size: 48px;">restaurant</span>
                    <div>
                        <h4 class="text-base font-bold text-[#141b2b]">Belum Ada Riwayat</h4>
                        <p class="text-sm text-on-surface-variant max-w-[200px] mx-auto mt-1">Kamu belum pernah memesan
                            apapun. Yuk coba sekarang!</p>
                    </div>
                    <a href="{{ route('customer.menu') }}"
                        class="mt-2 px-6 py-3 bg-primary text-white font-bold text-base rounded-full shadow-lg active:scale-95 transition-all">
                        Jelajahi Menu
                    </a>
                </div>
            @endforelse
        </div>
    </main>

    <!-- BottomNavBar -->
    <nav
        class="fixed bottom-0 w-full z-50 flex justify-around items-center px-4 pb-safe bg-white border-t border-outline-variant shadow-lg h-16 max-w-md left-1/2 -translate-x-1/2">
        <a href="{{ route('customer.menu') }}"
            class="flex flex-col items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors flex-1 h-full active:scale-90 transition-transform">
            <span class="material-symbols-outlined">home</span>
            <span class="text-xs font-bold">Menu</span>
        </a>
        <a href="{{ route('customer.history') }}" class="flex-1 h-full flex flex-col items-center justify-center">
            <div
                class="flex flex-col items-center justify-center bg-secondary-container text-on-secondary-container rounded-full px-4 py-1">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">history</span>
                <span class="text-xs font-bold">History</span>
            </div>
        </a>
        <a href="{{ route('customer.orders') }}"
            class="flex flex-col items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors flex-1 h-full active:scale-90 transition-transform">
            <span class="material-symbols-outlined">receipt_long</span>
            <span class="text-xs font-bold">Status</span>
        </a>
    </nav>

    <script>
        document.querySelectorAll('.bg-surface-container-lowest').forEach(card => {
            card.addEventListener('touchstart', () => card.classList.add('scale-[0.98]'));
            card.addEventListener('touchend', () => card.classList.remove('scale-[0.98]'));
        });
    </script>
</body>

</html>
