<!DOCTYPE html>
<html class="light" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Dasbor Tenant - NgeKantin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-error-container": "#93000a",
                        "outline-variant": "#c1c7d2",
                        "on-background": "#191c1e",
                        "on-surface": "#191c1e",
                        "surface-dim": "#d8dadc",
                        "secondary-fixed": "#6ffbbe",
                        "error-container": "#ffdad6",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-fixed-variant": "#653e00",
                        "on-tertiary-container": "#ffbb66",
                        "error": "#ba1a1a",
                        "surface-variant": "#e0e3e5",
                        "on-surface-variant": "#414750",
                        "primary-fixed": "#d2e4ff",
                        "secondary-fixed-dim": "#4edea3",
                        "tertiary": "#583500",
                        "on-primary-container": "#a5cbff",
                        "secondary": "#006c49",
                        "on-secondary": "#ffffff",
                        "secondary-container": "#6cf8bb",
                        "primary-container": "#005696",
                        "surface-tint": "#1961a1",
                        "on-secondary-fixed-variant": "#005236",
                        "primary-fixed-dim": "#a1c9ff",
                        "on-primary": "#ffffff",
                        "background": "#f7f9fb",
                        "outline": "#727781",
                        "inverse-primary": "#a1c9ff",
                        "on-error": "#ffffff",
                        "tertiary-fixed-dim": "#ffb95f",
                        "surface-container-highest": "#e0e3e5",
                        "on-primary-fixed": "#001c37",
                        "on-tertiary": "#ffffff",
                        "surface": "#f7f9fb",
                        "surface-container-low": "#f2f4f6",
                        "on-secondary-fixed": "#002113",
                        "on-tertiary-fixed": "#2a1700",
                        "inverse-on-surface": "#eff1f3",
                        "surface-bright": "#f7f9fb",
                        "on-primary-fixed-variant": "#004880",
                        "tertiary-container": "#774a00",
                        "primary": "#003e6f",
                        "surface-container-high": "#e6e8ea",
                        "on-secondary-container": "#00714d",
                        "surface-container": "#eceef0",
                        "tertiary-fixed": "#ffddb8",
                        "inverse-surface": "#2d3133"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "base": "4px",
                        "touch-target": "48px",
                        "md": "16px",
                        "xl": "32px",
                        "lg": "24px",
                        "sm": "8px",
                        "xs": "4px"
                    },
                    "fontFamily": {
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "label-md": ["Inter"],
                        "label-bold": ["Inter"],
                        "title-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-md-mobile": ["Inter"],
                        "display-lg": ["Inter"]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #f7f9fb;
            -webkit-tap-highlight-color: transparent;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .order-card {
            transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.2s ease;
        }

        .order-card:active {
            transform: scale(0.98);
        }

        .scroll-hide::-webkit-scrollbar {
            display: none;
        }

        .scroll-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="text-on-background font-body-md min-h-screen pb-24">

    <!-- TopAppBar -->
    <header
        class="flex justify-between items-center w-full px-md h-touch-target sticky top-0 z-50 bg-surface border-b border-outline-variant shadow-sm">
        <div class="flex items-center gap-sm">
            <span
                class="text-headline-md-mobile font-headline-md-mobile font-bold text-primary">{{ $tenant->tenant_name }}</span>
            <span
                class="bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded text-label-md font-label-bold">TENANT</span>
        </div>
        <div class="flex items-center gap-sm">
            <span class="flex h-3 w-3 relative">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
            </span>
            <button
                class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-high transition-colors text-error"
                onclick="window.location.href='{{ url('/logout-kamu') }}'">
                <span class="material-symbols-outlined">logout</span>
            </button>
        </div>
    </header>

    <div class="flex">
        <!-- SideNavBar (Desktop) -->
        <aside
            class="hidden md:flex flex-col gap-sm p-md h-screen w-64 fixed left-0 top-0 pt-20 bg-surface-container-low border-r border-outline-variant">
            <div class="flex items-center gap-sm mb-lg px-2">
                <div
                    class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container">
                    <span class="material-symbols-outlined">restaurant</span>
                </div>
                <div>
                    <p class="font-title-sm text-on-surface">NgeKantin Tenant</p>
                    <p class="font-label-md text-on-surface-variant">{{ $tenant->tenant_name }}</p>
                </div>
            </div>
            <nav class="flex flex-col gap-1 flex-1">
                <a class="flex items-center gap-md p-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors"
                    href="{{ route('tenant.summary') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="font-label-md">Dashboard</span>
                </a>
                <!-- Aktif di Halaman Pesanan -->
                <a class="flex items-center gap-md p-3 bg-secondary-container text-on-secondary-container font-bold rounded-lg translate-x-1 transition-transform shadow-sm"
                    href="{{ route('tenant.dashboard') }}">
                    <span class="material-symbols-outlined">receipt_long</span>
                    <span class="font-label-md">Pesanan</span>
                </a>
                <a class="flex items-center gap-md p-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors"
                    href="{{ route('tenant.menu') }}">
                    <span class="material-symbols-outlined">restaurant_menu</span>
                    <span class="font-label-md">Menu</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 md:ml-64 p-md lg:p-xl pb-24">
            <div class="max-w-4xl mx-auto space-y-lg">

                @if (session('success'))
                    <div
                        class="p-3 bg-secondary-container text-on-secondary-container rounded-lg font-bold text-sm text-center">
                        {{ session('success') }}
                    </div>
                @endif

                <section class="grid grid-cols-2 md:grid-cols-4 gap-sm">
                    <div
                        class="bg-surface border border-outline-variant p-md rounded-xl shadow-sm flex flex-col justify-between">
                        <span class="text-label-md text-on-surface-variant uppercase tracking-wider">Antrean</span>
                        <span
                            class="text-display-lg font-display-lg text-primary">{{ sprintf('%02d', $activeCount) }}</span>
                    </div>
                    <div
                        class="bg-surface border border-outline-variant p-md rounded-xl shadow-sm flex flex-col justify-between">
                        <span class="text-label-md text-on-surface-variant uppercase tracking-wider">Selesai (Hari
                            Ini)</span>
                        <span
                            class="text-display-lg font-display-lg text-secondary">{{ sprintf('%02d', $completedCount) }}</span>
                    </div>
                    <div
                        class="col-span-2 relative overflow-hidden bg-primary p-md rounded-xl shadow-sm text-white flex items-center justify-between">
                        <div>
                            <h3 class="text-title-sm font-title-sm">Status Dapur</h3>
                            <p class="text-label-md opacity-90">Menerima Pesanan</p>
                        </div>
                        <div
                            class="bg-secondary-container w-12 h-12 rounded-full flex items-center justify-center shadow-lg">
                            <span class="material-symbols-outlined text-on-secondary-container"
                                style="font-variation-settings: 'FILL' 1;">soup_kitchen</span>
                        </div>
                    </div>
                </section>

                <section class="flex flex-col gap-md">
                    <div class="flex items-center justify-between">
                        <h2 class="text-title-sm font-title-sm text-on-surface">Antrean Masakan</h2>
                        <button class="flex items-center gap-xs text-primary font-label-bold">
                            <span class="material-symbols-outlined text-[20px]">sort</span>
                            <span class="text-label-md">Waktu</span>
                        </button>
                    </div>
                    <div class="flex gap-sm overflow-x-auto scroll-hide pb-2">
                        <button
                            class="bg-primary text-on-primary px-4 py-2 rounded-full text-label-md font-label-bold whitespace-nowrap">Semua</button>
                        <button
                            class="bg-surface border border-outline-variant text-on-surface-variant px-4 py-2 rounded-full text-label-md font-label-bold whitespace-nowrap hover:bg-surface-container-high transition-colors">Menunggu
                            (Pending)</button>
                        <button
                            class="bg-surface border border-outline-variant text-on-surface-variant px-4 py-2 rounded-full text-label-md font-label-bold whitespace-nowrap hover:bg-surface-container-high transition-colors">Sedang
                            Dimasak</button>
                    </div>
                </section>

                <section class="space-y-md">
                    @forelse($orders as $order)
                        @php
                            $isPending = $order->status === 'pending';
                            $borderColor = $isPending ? 'border-l-tertiary-fixed-dim' : 'border-l-primary-container';
                            $badgeBg = $isPending ? 'rgba(255, 221, 184, 0.3)' : 'rgba(0, 86, 150, 0.1)';
                            $badgeColor = $isPending ? '#774a00' : '#005696';
                            $badgeText = $isPending ? 'NEW ORDER' : 'MEMASAK';
                        @endphp

                        <div
                            class="order-card bg-surface-container-lowest border border-outline-variant border-l-[6px] {{ $borderColor }} rounded-xl shadow-sm">
                            <div class="p-md space-y-md">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <span
                                            class="text-label-bold text-on-surface-variant">#{{ strtoupper(substr($order->id, 0, 8)) }}</span>
                                        <h3 class="text-title-sm font-title-sm mt-1">
                                            {{ $order->customer->name ?? 'Mahasiswa UMKT' }}
                                        </h3>
                                    </div>
                                    <span
                                        class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-tighter"
                                        style="background-color: {{ $badgeBg }}; color: {{ $badgeColor }};">
                                        {{ $badgeText }}
                                    </span>
                                </div>

                                <div
                                    class="bg-surface-container-low p-3 rounded-lg border border-outline-variant border-dashed space-y-1">
                                    <span
                                        class="text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-1 block">Daftar
                                        Menu:</span>
                                    @foreach ($order->items as $item)
                                        <div class="flex justify-between text-sm font-medium text-on-surface">
                                            <span>{{ $item->quantity }}x {{ $item->menu->item_name }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="flex items-start gap-sm">
                                    <span class="material-symbols-outlined text-outline text-[20px]">location_on</span>
                                    <div class="flex flex-col">
                                        <span class="text-label-md text-on-surface-variant">Tujuan Antar Kurir
                                            Nanti:</span>
                                        <span
                                            class="text-body-md font-bold text-primary">{{ $order->room_number }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between pt-sm border-t border-outline-variant/30">
                                    <span class="text-label-md text-outline flex items-center gap-xs">
                                        <span class="material-symbols-outlined text-[16px]">schedule</span>
                                        Masuk: {{ $order->created_at->format('H:i') }}
                                    </span>

                                    <form action="{{ route('tenant.order.update', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        @if ($isPending)
                                            <input type="hidden" name="status" value="diproses">
                                            <button type="submit"
                                                class="bg-primary text-on-primary px-4 py-2 rounded-lg text-label-bold shadow-md hover:opacity-90 active:scale-95 transition-all">
                                                Terima & Masak
                                            </button>
                                        @else
                                            <input type="hidden" name="status" value="selesai">
                                            <button type="submit"
                                                class="bg-secondary text-on-secondary px-4 py-2 rounded-lg text-label-bold flex items-center gap-sm shadow-md hover:opacity-90 active:scale-95 transition-all">
                                                Selesai Masak
                                                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div
                            class="p-8 text-center bg-surface-container-low rounded-xl border border-dashed border-outline-variant mt-4">
                            <span class="material-symbols-outlined text-outline"
                                style="font-size: 48px;">receipt_long</span>
                            <p class="mt-2 text-on-surface-variant font-medium">Belum ada pesanan aktif saat ini.</p>
                        </div>
                    @endforelse
                </section>
            </div>
        </main>
    </div>

    <!-- Mobile Bottom NavBar -->
    <nav
        class="md:hidden fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-sm pb-safe h-touch-target bg-surface border-t border-outline-variant shadow-lg rounded-t-xl">
        <a class="flex flex-col items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors rounded-xl px-4 py-1"
            href="{{ route('tenant.summary') }}">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="text-label-md font-label-md">Beranda</span>
        </a>
        <a class="flex flex-col items-center justify-center bg-primary-container text-on-primary-container rounded-full px-4 py-1 scale-90 transition-transform"
            href="{{ route('tenant.dashboard') }}">
            <span class="material-symbols-outlined">receipt_long</span>
            <span class="text-label-md font-label-md">Pesanan</span>
        </a>
        <a class="flex flex-col items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors rounded-xl px-4 py-1"
            href="{{ route('tenant.menu') }}">
            <span class="material-symbols-outlined">restaurant_menu</span>
            <span class="text-label-md font-label-md">Menu</span>
        </a>
        <a class="flex flex-col items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors rounded-xl px-4 py-1"
            href="{{ url('/logout-kamu') }}">
            <span class="material-symbols-outlined">logout</span>
            <span class="text-label-md font-label-md">Keluar</span>
        </a>
    </nav>

    <!-- Pemasangan Fitur Real-time Listener Sisi Tenant -->
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
    <script>
        const supabaseUrl = "{{ env('SUPABASE_URL') }}";
        const supabaseKey = "{{ env('SUPABASE_ANON_KEY') }}";
        const supabase = supabasejs.createClient(supabaseUrl, supabaseKey);

        // Pasang pendengar instan pada tabel orders khusus untuk stan ini
        supabase
            .channel('tenant-order-stream')
            .on(
                'postgres_changes', {
                    event: 'INSERT',
                    schema: 'public',
                    table: 'orders',
                    filter: 'tenant_id=eq.{{ $tenant->id }}'
                },
                (payload) => {
                    // Berbunyi dan reload otomatis jika ada pesanan baru masuk
                    alert('🔔 Ada pesanan baru masuk dari mahasiswa!');
                    window.location.reload();
                }
            )
            .subscribe();

        // Micro-interactions pada klik kartu
        const cards = document.querySelectorAll('.order-card');
        cards.forEach(card => {
            card.addEventListener('click', () => {
                card.classList.add('bg-surface-variant');
                setTimeout(() => card.classList.remove('bg-surface-variant'), 150);
            });
        });
    </script>
</body>

</html>
