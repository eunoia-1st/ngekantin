<!DOCTYPE html>
<html class="light" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <title>KantinKu - Digital Menu Catalog</title>
    <!-- Plugin forms ditambahkan agar input bawaan lebih rapi -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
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
        body {
            background-color: #f9f9ff;
            -webkit-tap-highlight-color: transparent;
            min-height: max(884px, 100dvh);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .active-icon {
            font-variation-settings: 'FILL' 1;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="font-body-lg text-on-surface">
    <!-- TopAppBar -->
    <header
        class="w-full sticky top-0 z-50 bg-surface dark:bg-surface-dim shadow-sm flex items-center justify-between px-md py-sm">
        <div class="flex items-center gap-sm">
            <span class="material-symbols-outlined text-primary dark:text-primary-fixed-dim"
                style="font-size: 28px;">fastfood</span>
            <h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed-dim">KantinKu
            </h1>
        </div>
        <div class="flex items-center gap-md relative">
            <a href="{{ route('customer.cart') }}"
                class="hover:bg-surface-container dark:hover:bg-surface-container-highest transition-colors p-2 rounded-full active:scale-95 transition-transform duration-150 relative flex items-center justify-center">
                <span class="material-symbols-outlined text-primary dark:text-primary-fixed-dim">shopping_cart</span>

                @if (session('cart') && count(session('cart')) > 0)
                    <span
                        class="absolute top-1 right-1 w-3 h-3 bg-error rounded-full border-2 border-surface animate-pulse"></span>
                @endif
            </a>
        </div>
    </header>

    <main class="max-w-md mx-auto pb-32">
        <!-- Error & Success Messages -->
        @if (session('error'))
            <div
                class="mx-container-margin mt-md p-3 bg-error-container text-on-error-container rounded-lg font-label-bold text-center">
                {{ session('error') }}
            </div>
        @endif

        <!-- Search Section -->
        <section class="px-container-margin py-md">
            <div class="relative group">
                <span
                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
                <input
                    class="w-full h-12 pl-12 pr-4 rounded-xl border border-outline-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary transition-all font-body-sm outline-none"
                    placeholder="Cari makanan atau tenant..." type="text" />
            </div>
        </section>

        <!-- Category Chips -->
        <section class="mb-lg">
            <div class="flex overflow-x-auto no-scrollbar px-container-margin gap-sm">
                <button
                    class="bg-primary text-on-primary px-4 py-2 rounded-full font-label-bold whitespace-nowrap active:scale-95 transition-transform">Semua</button>
                <button
                    class="bg-surface-container-high text-on-surface-variant px-4 py-2 rounded-full font-label-bold whitespace-nowrap hover:bg-surface-container-highest transition-colors">Populer</button>
                <button
                    class="bg-surface-container-high text-on-surface-variant px-4 py-2 rounded-full font-label-bold whitespace-nowrap hover:bg-surface-container-highest transition-colors">Murah
                    Meriah</button>
                <button
                    class="bg-surface-container-high text-on-surface-variant px-4 py-2 rounded-full font-label-bold whitespace-nowrap hover:bg-surface-container-highest transition-colors">Sehat</button>
            </div>
        </section>

        <!-- Tenant List Dinamis dari Database -->
        <div class="px-container-margin space-y-xl">
            @foreach ($tenants as $tenant)
                <article
                    class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-[0px_4px_12px_rgba(17,24,39,0.05)] overflow-hidden">
                    <form action="{{ route('customer.order.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">

                        <div class="p-md flex justify-between items-center border-b border-outline-variant/30">
                            <div>
                                <h2 class="font-headline-md text-headline-md text-on-surface">{{ $tenant->tenant_name }}
                                </h2>
                                <div class="flex items-center gap-1 mt-xs">
                                    <span class="material-symbols-outlined text-amber-500 text-[18px]"
                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                    <span class="font-label-bold text-on-surface">4.8</span>
                                    <span class="text-outline text-label-sm ml-1">• 15-20 mnt</span>
                                </div>
                            </div>
                            <span
                                class="text-secondary font-label-bold bg-secondary-container/30 py-1 px-2 rounded-lg">Buka</span>
                        </div>

                        <div class="p-md grid grid-cols-2 gap-gutter">
                            @foreach ($tenant->menus as $index => $menu)
                                <a href="{{ route('customer.menu.show', $menu->id) }}"
                                    class="group flex flex-col justify-between">
                                    <div>
                                        <div class="aspect-square rounded-lg overflow-hidden mb-sm relative">
                                            <!-- Menyesuaikan gambar secara dinamis dengan Placehold.co berdasar nama item -->
                                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                                src="https://placehold.co/400x400/e9edff/1353d8?text={{ urlencode(substr($menu->item_name, 0, 3)) }}"
                                                alt="{{ $menu->item_name }}" />
                                        </div>
                                        <h3 class="font-label-bold text-on-surface line-clamp-1">{{ $menu->item_name }}
                                        </h3>
                                        <p class="font-headline-md text-primary text-sm mt-1">
                                            Rp{{ number_format($menu->price, 0, ',', '.') }}</p>
                                    </div>

                                    <!-- Elemen Fungsional Tambahan: Input Jumlah Porsi -->
                                    <div
                                        class="mt-2 flex items-center justify-between border border-outline-variant/50 rounded-lg p-1 bg-surface">
                                        <span class="text-[10px] font-label-bold text-outline ml-1">Porsi:</span>
                                        <input type="hidden" name="items[{{ $index }}][menu_id]"
                                            value="{{ $menu->id }}">
                                        <input type="number" name="items[{{ $index }}][quantity]"
                                            value="0" min="0"
                                            class="w-12 h-6 bg-transparent text-center border-none p-0 text-sm font-label-bold text-on-surface focus:ring-0">
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <!-- Elemen Fungsional Tambahan: Input Ruangan & Checkout -->
                        <div class="p-md border-t border-outline-variant/30 bg-surface-container/30">
                            <div class="mb-sm relative">
                                <span
                                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline"
                                    style="font-size: 20px;">location_on</span>
                                <input type="text" name="room_number" required
                                    placeholder="Tujuan Antar (Misal: Ruang 302)"
                                    class="w-full h-10 pl-10 pr-3 rounded-lg border border-outline-variant bg-surface-container-lowest font-body-sm focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none">
                            </div>
                            <button type="submit"
                                class="w-full bg-primary text-on-primary py-2.5 rounded-lg font-label-bold active:scale-95 transition-transform flex justify-center items-center gap-2">
                                Pesan Sekarang
                                <span class="material-symbols-outlined" style="font-size: 18px;">send</span>
                            </button>
                        </div>
                    </form>
                </article>
            @endforeach
        </div>
    </main>

    <!-- BottomNavBar -->
    <nav
        class="fixed bottom-0 w-full z-50 flex justify-around items-center px-container-margin pb-safe h-16 bg-surface dark:bg-surface-container-lowest border-t border-outline-variant dark:border-outline shadow-lg">
        <a href="{{ route('customer.menu') }}"
            class="flex flex-col items-center justify-center bg-secondary-container dark:bg-on-secondary-fixed-variant text-on-secondary-container dark:text-secondary-fixed rounded-full px-4 py-1 active:scale-90 transition-transform">
            <span class="material-symbols-outlined active-icon" style="font-variation-settings: 'FILL' 1;">home</span>
            <span class="font-label-bold text-label-bold">Menu</span>
        </a>
        <a href="{{ route('customer.orders') }}"
            class="flex flex-col items-center justify-center text-on-surface-variant dark:text-on-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-container-highest transition-colors p-2 rounded-xl active:scale-90 transition-transform">
            <span class="material-symbols-outlined">history</span>
            <span class="font-label-bold text-label-bold">History</span>
        </a>
        <a href="{{ url('/logout-kamu') }}"
            class="flex flex-col items-center justify-center text-on-surface-variant dark:text-on-surface-variant hover:bg-error-container hover:text-error transition-colors p-2 rounded-xl active:scale-90 transition-transform">
            <span class="material-symbols-outlined">logout</span>
            <span class="font-label-bold text-label-bold">Logout</span>
        </a>
    </nav>

    <script>
        // Animasi klik kartu tetap dipertahankan
        document.querySelectorAll('article').forEach(card => {
            card.addEventListener('touchstart', () => {
                card.style.transform = 'scale(0.98)';
                card.style.transition = 'transform 0.2s cubic-bezier(0.4, 0, 0.2, 1)';
            });
            card.addEventListener('touchend', () => {
                card.style.transform = 'scale(1)';
            });
        });

        const searchInput = document.querySelector('input[type="text"]');
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.style.transform = 'translateY(-2px)';
            searchInput.parentElement.style.transition = 'transform 0.3s ease';
        });
        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.style.transform = 'translateY(0)';
        });
    </script>
</body>

</html>
