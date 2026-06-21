<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Status Pesanan - KantinKu</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-container": "#6cf8bb",
                        "tertiary-fixed-dim": "#c5c6c8",
                        "background": "#f9f9ff",
                        "tertiary": "#47494b",
                        "surface-container-highest": "#dce2f7",
                        "primary-fixed": "#dbe1ff",
                        "on-tertiary-fixed-variant": "#444749",
                        "on-error-container": "#93000a",
                        "inverse-primary": "#b5c4ff",
                        "on-surface-variant": "#434654",
                        "on-primary-container": "#d4dcff",
                        "tertiary-fixed": "#e1e2e4",
                        "on-tertiary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "outline": "#737686",
                        "primary-fixed-dim": "#b5c4ff",
                        "on-error": "#ffffff",
                        "surface-container": "#e9edff",
                        "on-primary": "#ffffff",
                        "surface-tint": "#1353d8",
                        "error-container": "#ffdad6",
                        "outline-variant": "#c3c5d7",
                        "on-tertiary-container": "#dbdcde",
                        "secondary-fixed": "#6ffbbe",
                        "secondary-fixed-dim": "#4edea3",
                        "primary": "#003fb1",
                        "on-secondary-fixed": "#002113",
                        "on-secondary": "#ffffff",
                        "secondary": "#006c49",
                        "inverse-on-surface": "#edf0ff",
                        "on-primary-fixed": "#00174d",
                        "on-secondary-container": "#00714d",
                        "surface": "#f9f9ff",
                        "on-secondary-fixed-variant": "#005236",
                        "primary-container": "#1a56db",
                        "on-tertiary-fixed": "#191c1e",
                        "surface-variant": "#dce2f7",
                        "inverse-surface": "#293040",
                        "on-primary-fixed-variant": "#003dab",
                        "on-surface": "#141b2b",
                        "surface-container-high": "#e1e8fd",
                        "surface-bright": "#f9f9ff",
                        "tertiary-container": "#5f6163",
                        "error": "#ba1a1a",
                        "surface-container-low": "#f1f3ff",
                        "on-background": "#141b2b",
                        "surface-dim": "#d3daef"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "xs": "4px",
                        "container-margin": "16px",
                        "gutter": "12px",
                        "md": "16px",
                        "base": "4px",
                        "sm": "8px",
                        "lg": "24px",
                        "xl": "32px"
                    },
                    "fontFamily": {
                        "body-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "display-lg-mobile": ["Inter"],
                        "label-bold": ["Inter"],
                        "display-lg": ["Inter"],
                        "body-sm": ["Inter"],
                        "headline-md": ["Inter"]
                    },
                    "fontSize": {
                        "body-lg": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "400"
                        }],
                        "display-lg-mobile": ["28px", {
                            "lineHeight": "36px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "label-bold": ["12px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }],
                        "display-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "headline-md": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: max(884px, 100dvh);
            -webkit-tap-highlight-color: transparent;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(229, 231, 235, 0.5);
        }
    </style>
</head>

<body class="bg-background text-on-background min-h-screen pb-24">

    <header
        class="bg-surface dark:bg-surface-dim shadow-sm w-full sticky top-0 z-50 flex items-center justify-between px-md py-sm">
        <div class="flex items-center gap-sm">
            <a href="{{ route('customer.menu') }}"
                class="active:scale-95 transition-transform duration-150 p-2 rounded-full hover:bg-surface-container flex items-center justify-center">
                <span class="material-symbols-outlined text-primary">arrow_back</span>
            </a>
            <h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed-dim">Status
                Pesanan</h1>
        </div>
        <div class="flex items-center">
            <a href="{{ route('customer.cart') }}"
                class="active:scale-95 transition-transform duration-150 p-2 rounded-full hover:bg-surface-container flex items-center justify-center">
                <span class="material-symbols-outlined text-primary">shopping_cart</span>
            </a>
        </div>
    </header>

    <main class="px-container-margin py-lg flex flex-col gap-xl max-w-2xl mx-auto">

        @if (session('success'))
            <div
                class="p-3 bg-secondary-container text-on-secondary-container rounded-lg font-bold text-sm text-center">
                {{ session('success') }}
            </div>
        @endif

        @if ($orders->isEmpty())
            <div class="text-center py-12">
                <span class="material-symbols-outlined text-outline" style="font-size: 64px;">receipt_long</span>
                <p class="mt-4 text-on-surface-variant font-medium">Belum ada riwayat pesanan.</p>
                <a href="{{ route('customer.menu') }}"
                    class="mt-4 inline-block bg-primary text-white px-6 py-2 rounded-full font-bold">Pesan Makanan
                    Sekarang</a>
            </div>
        @else
            @foreach ($orders as $order)
                <article class="flex flex-col gap-md relative">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-label-bold text-on-surface-variant uppercase tracking-wider">Stan:
                            {{ $order->tenant->tenant_name }}</span>
                        <span class="text-xs text-outline font-mono">#{{ substr($order->id, 0, 8) }}</span>
                    </div>

                    @php
                        $bgClass = $order->status === 'selesai' ? 'bg-secondary' : 'bg-primary';
                        $bgContainer = $order->status === 'selesai' ? 'bg-secondary-container' : 'bg-primary-container';
                        $icon =
                            $order->status === 'pending'
                                ? 'hourglass_empty'
                                : ($order->status === 'diproses'
                                    ? 'skillet'
                                    : 'task_alt');
                        $statusTitle =
                            $order->status === 'pending'
                                ? 'Menunggu Konfirmasi'
                                : ($order->status === 'diproses'
                                    ? 'Pesanan Sedang Diproses'
                                    : 'Pesanan Selesai / Diantar');
                        $statusDesc =
                            $order->status === 'pending'
                                ? 'Menunggu penjual menerima pesananmu'
                                : ($order->status === 'diproses'
                                    ? 'Estimasi tiba dalam 12-15 menit'
                                    : 'Terima kasih sudah memesan!');
                    @endphp

                    <section
                        class="relative overflow-hidden rounded-[16px] {{ $bgClass }} shadow-lg p-lg text-white">
                        <div class="absolute -right-8 -top-8 w-32 h-32 {{ $bgContainer }} rounded-full opacity-20">
                        </div>
                        <div class="absolute -left-4 -bottom-4 w-24 h-24 bg-white rounded-full opacity-10"></div>
                        <div class="relative z-10 flex flex-col items-center text-center gap-sm">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mb-sm">
                                <span class="material-symbols-outlined text-[40px]"
                                    style="font-variation-settings: 'FILL' 1;">{{ $icon }}</span>
                            </div>
                            <h2 class="font-headline-md text-headline-md font-bold leading-tight">{{ $statusTitle }}
                            </h2>
                            <p class="font-body-sm opacity-90">{{ $statusDesc }}</p>
                        </div>
                    </section>

                    <section
                        class="bg-white rounded-[16px] p-lg shadow-[0px_4px_12px_rgba(17,24,39,0.05)] border border-outline-variant mt-2">
                        <div class="relative flex justify-between">
                            <div class="absolute top-4 left-0 w-full h-1 bg-surface-container-high -z-0"></div>

                            @php
                                $progressWidth =
                                    $order->status === 'pending'
                                        ? 'w-0'
                                        : ($order->status === 'diproses'
                                            ? 'w-1/3'
                                            : 'w-full');
                            @endphp
                            <div
                                class="absolute top-4 left-0 {{ $progressWidth }} h-1 {{ $bgClass }} -z-0 transition-all duration-500">
                            </div>

                            <div class="flex flex-col items-center gap-xs relative z-10 w-1/4">
                                <div
                                    class="w-8 h-8 rounded-full {{ $order->status === 'pending' ? 'bg-primary ring-4 ring-primary-fixed animate-pulse' : 'bg-primary' }} flex items-center justify-center shadow-md text-white">
                                    <span class="material-symbols-outlined text-[18px]">receipt</span>
                                </div>
                                <span
                                    class="font-label-bold text-[10px] {{ $order->status === 'pending' ? 'text-primary font-bold' : 'text-on-surface-variant' }}">Terkirim</span>
                            </div>

                            <div class="flex flex-col items-center gap-xs relative z-10 w-1/4">
                                <div
                                    class="w-8 h-8 rounded-full {{ $order->status === 'diproses' ? 'bg-primary ring-4 ring-primary-fixed animate-pulse text-white shadow-md' : ($order->status === 'selesai' ? 'bg-primary text-white shadow-md' : 'bg-surface-container-high text-outline') }} flex items-center justify-center transition-colors">
                                    <span class="material-symbols-outlined text-[18px]"
                                        style="{{ $order->status === 'diproses' ? "font-variation-settings: 'FILL' 1;" : '' }}">skillet</span>
                                </div>
                                <span
                                    class="font-label-bold text-[10px] {{ $order->status === 'diproses' ? 'text-primary font-bold' : 'text-on-surface-variant' }}">Diproses</span>
                            </div>

                            <div class="flex flex-col items-center gap-xs relative z-10 w-1/4">
                                <div
                                    class="w-8 h-8 rounded-full {{ $order->status === 'selesai' ? 'bg-secondary ring-4 ring-secondary-container animate-pulse text-white shadow-md' : 'bg-surface-container-high text-outline' }} flex items-center justify-center transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">task_alt</span>
                                </div>
                                <span
                                    class="font-label-bold text-[10px] {{ $order->status === 'selesai' ? 'text-secondary font-bold' : 'text-on-surface-variant' }}">Selesai</span>
                            </div>
                        </div>
                    </section>

                    <section class="flex flex-col gap-md mt-4">
                        <h3 class="font-headline-md text-headline-md text-on-surface px-1">Ringkasan Pesanan</h3>
                        <div
                            class="bg-white rounded-[16px] p-lg shadow-[0px_4px_12px_rgba(17,24,39,0.05)] border border-outline-variant flex flex-col gap-md">

                            <div class="flex items-start gap-md pb-md border-b border-outline-variant">
                                <div class="bg-surface-container-low p-2 rounded-lg">
                                    <span class="material-symbols-outlined text-primary">location_on</span>
                                </div>
                                <div class="flex flex-col">
                                    <span
                                        class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Lokasi
                                        Pengantaran</span>
                                    <p class="font-headline-md text-headline-md text-on-surface">
                                        {{ $order->room_number }}</p>
                                    <p class="font-body-sm text-on-surface-variant text-xs">Pesan akan diantar ke titik
                                        ini.</p>
                                </div>
                            </div>

                            <div class="flex flex-col gap-sm">
                                @foreach ($order->items as $item)
                                    <div class="flex justify-between items-center">
                                        <div class="flex items-center gap-sm">
                                            <span
                                                class="font-body-lg text-body-lg font-bold text-primary">{{ $item->quantity }}x</span>
                                            <span
                                                class="font-body-lg text-body-lg text-on-surface">{{ $item->menu->item_name }}</span>
                                        </div>
                                        <span
                                            class="font-body-lg text-body-lg text-on-surface">Rp{{ number_format($item->menu->price * $item->quantity, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="pt-md border-t border-outline-variant flex justify-between items-center">
                                <span class="font-headline-md text-headline-md font-bold text-on-surface">Total
                                    Tagihan</span>
                                <span
                                    class="font-headline-md text-headline-md font-bold text-primary">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </section>

                    <div class="border-b-[4px] border-dashed border-outline-variant/30 my-4"></div>
                </article>
            @endforeach
        @endif

    </main>

    <nav
        class="fixed bottom-0 w-full z-50 flex justify-around items-center px-container-margin pb-safe h-16 bg-surface dark:bg-surface-container-lowest border-t border-outline-variant shadow-lg max-w-md left-1/2 -translate-x-1/2">
        <a class="flex flex-col items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors px-4 py-1"
            href="{{ route('customer.menu') }}">
            <span class="material-symbols-outlined">home</span>
            <span class="font-label-bold text-label-bold">Menu</span>
        </a>
        <a class="flex flex-col items-center justify-center bg-secondary-container dark:bg-on-secondary-fixed-variant text-on-secondary-container dark:text-secondary-fixed rounded-full px-4 py-1"
            href="{{ route('customer.orders') }}">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">history</span>
            <span class="font-label-bold text-label-bold">History</span>
        </a>
        <a class="flex flex-col items-center justify-center text-on-surface-variant hover:bg-error-container hover:text-error transition-colors px-4 py-1"
            href="{{ url('/logout-kamu') }}">
            <span class="material-symbols-outlined">logout</span>
            <span class="font-label-bold text-label-bold">Logout</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
    <script>
        const supabaseUrl = "{{ env('SUPABASE_URL') }}";
        const supabaseKey = "{{ env('SUPABASE_ANON_KEY') }}";
        const supabase = supabasejs.createClient(supabaseUrl, supabaseKey);

        // Dengarkan event UPDATE khusus untuk baris pesanan milik customer ini
        supabase
            .channel('customer-order-updates')
            .on(
                'postgres_changes', {
                    event: 'UPDATE',
                    schema: 'public',
                    table: 'orders',
                    filter: 'customer_id=eq.{{ Auth::id() }}'
                },
                (payload) => {
                    window.location.reload();
                }
            )
            .subscribe();

        // Micro-interaction untuk klik kartu status
        document.addEventListener('DOMContentLoaded', () => {
            const statusCards = document.querySelectorAll('section.bg-primary, section.bg-secondary');
            statusCards.forEach(card => {
                card.addEventListener('click', () => {
                    card.classList.add('scale-[0.98]', 'transition-transform');
                    setTimeout(() => card.classList.remove('scale-[0.98]'), 150);
                });
            });
        });
    </script>
</body>

</html>
