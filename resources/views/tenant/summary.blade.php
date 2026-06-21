<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>NgeKantin Tenant - Daily Summary</title>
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
            font-family: 'Inter', sans-serif;
            background-color: #f7f9fb;
            -webkit-tap-highlight-color: transparent;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .status-baru {
            border-left: 4px solid #f59e0b;
        }

        /* Amber */
        .status-proses {
            border-left: 4px solid #3b82f6;
        }

        /* Blue */
        .status-selesai {
            border-left: 4px solid #10b981;
        }

        /* Green */
        .chart-bar {
            transition: height 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>

<body class="text-on-background min-h-screen">

    <!-- Top AppBar -->
    <header
        class="bg-surface border-b border-outline-variant shadow-sm flex justify-between items-center w-full px-md h-touch-target sticky top-0 z-50">
        <div class="text-headline-md font-headline-md font-bold text-primary">NgeKantin</div>
        <div class="flex items-center gap-sm">
            <button
                class="material-symbols-outlined text-on-surface-variant p-2 hover:bg-surface-container-high rounded-full transition-colors">notifications</button>
            <button
                class="material-symbols-outlined text-on-surface-variant p-2 hover:bg-surface-container-high rounded-full transition-colors"
                onclick="window.location.href='{{ url('/logout-kamu') }}'">logout</button>
        </div>
    </header>

    <div class="flex">
        <!-- Side NavBar (Desktop) -->
        <aside
            class="hidden md:flex flex-col gap-sm p-md h-screen w-64 fixed left-0 top-0 pt-20 bg-surface-container-low border-r border-outline-variant">
            <div class="mb-lg flex items-center gap-sm px-sm">
                <div
                    class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container">
                    <span class="material-symbols-outlined">restaurant</span>
                </div>
                <div>
                    <h2 class="text-title-sm font-title-sm text-primary">NgeKantin Tenant</h2>
                    <p class="text-label-md font-label-md text-on-surface-variant">Ringkasan Stan</p>
                </div>
            </div>
            <nav class="flex flex-col gap-1 flex-1 mt-4">
                <a class="flex items-center gap-md p-3 bg-secondary-container text-on-secondary-container font-bold rounded-lg translate-x-1 transition-transform shadow-sm"
                    href="{{ route('tenant.summary') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="text-label-md">Dashboard</span>
                </a>
                <a class="flex items-center gap-md p-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors"
                    href="{{ route('tenant.dashboard') }}">
                    <span class="material-symbols-outlined">receipt_long</span>
                    <span class="text-label-md">Pesanan</span>
                </a>
                <a class="flex items-center gap-md p-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors"
                    href="{{ route('tenant.menu') }}">
                    <span class="material-symbols-outlined">restaurant_menu</span>
                    <span class="text-label-md">Menu</span>
                </a>
            </nav>
            <button
                class="mt-xl bg-primary text-on-primary font-label-bold text-label-md px-md py-3 rounded-xl flex items-center justify-center gap-sm shadow-sm hover:opacity-90 active:scale-95 transition-all">
                <span class="material-symbols-outlined">add</span>
                Tambah Menu Baru
            </button>
        </aside>

        <!-- Main Content Canvas -->
        <main class="flex-1 md:ml-64 p-md lg:p-xl pb-24">
            <!-- Page Header -->
            <div class="mb-lg flex flex-col md:flex-row md:items-end justify-between gap-md">
                <div>
                    <h1 class="text-display-lg font-display-lg text-on-surface mb-xs">Ringkasan Harian</h1>
                    <p class="text-body-lg font-body-lg text-on-surface-variant">Laporan performa warung Anda hari ini.
                    </p>
                </div>
                <button
                    class="md:hidden w-full bg-primary text-on-primary font-label-bold text-label-md h-touch-target rounded-xl flex items-center justify-center gap-sm">
                    <span class="material-symbols-outlined">add</span>
                    Tambah Menu
                </button>
            </div>

            <!-- Summary Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-md mb-xl">
                <div
                    class="bg-surface-container-lowest border border-outline-variant rounded-xl p-md flex flex-col justify-between min-h-[140px] shadow-sm">
                    <div class="flex justify-between items-start">
                        <span class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Total
                            Pesanan</span>
                        <div
                            class="w-8 h-8 rounded-lg bg-primary-container flex items-center justify-center text-on-primary-container">
                            <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                        </div>
                    </div>
                    <div>
                        <div class="text-display-lg font-display-lg text-on-surface">45</div>
                        <div class="flex items-center gap-xs text-secondary font-label-md mt-xs">
                            <span class="material-symbols-outlined text-[16px]">trending_up</span>
                            <span>12% dari kemarin</span>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-surface-container-lowest border border-outline-variant rounded-xl p-md flex flex-col justify-between min-h-[140px] shadow-sm">
                    <div class="flex justify-between items-start">
                        <span class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Total
                            Pendapatan</span>
                        <div
                            class="w-8 h-8 rounded-lg bg-secondary-container flex items-center justify-center text-on-secondary-container">
                            <span class="material-symbols-outlined text-[20px]">payments</span>
                        </div>
                    </div>
                    <div>
                        <div class="text-display-lg font-display-lg text-on-surface">Rp900.000</div>
                        <div class="flex items-center gap-xs text-secondary font-label-md mt-xs">
                            <span class="material-symbols-outlined text-[16px]">trending_up</span>
                            <span>8.5% dari kemarin</span>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-surface-container-lowest border border-outline-variant rounded-xl p-md flex flex-col justify-between min-h-[140px] shadow-sm">
                    <div class="flex justify-between items-start">
                        <span class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Menu
                            Terlaris</span>
                        <div
                            class="w-8 h-8 rounded-lg bg-tertiary-container flex items-center justify-center text-on-tertiary-container">
                            <span class="material-symbols-outlined text-[20px]">star</span>
                        </div>
                    </div>
                    <div>
                        <div class="text-display-lg font-display-lg text-on-surface">Mie Ayam</div>
                        <div class="text-label-md font-label-md text-on-surface-variant mt-xs">Terjual 18 porsi hari ini
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visual Insight & Menu Quick Nav -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg mb-xl">
                <!-- Order Volume Chart -->
                <div
                    class="lg:col-span-8 bg-surface-container-lowest border border-outline-variant rounded-xl p-lg shadow-sm">
                    <div class="flex justify-between items-center mb-lg">
                        <h3 class="text-title-sm font-title-sm text-on-surface">Volume Pesanan per Jam</h3>
                        <div class="flex items-center gap-sm">
                            <div class="flex items-center gap-xs">
                                <span class="w-3 h-3 bg-primary rounded-full"></span>
                                <span class="text-label-md font-label-md text-on-surface-variant">Hari Ini</span>
                            </div>
                        </div>
                    </div>
                    <div class="h-48 flex items-end justify-between gap-2 px-sm">
                        <!-- Simplified Bar Chart -->
                        <div class="flex flex-col items-center flex-1 gap-sm group">
                            <div class="w-full bg-primary-container chart-bar rounded-t-sm group-hover:bg-primary"
                                style="height: 30%;"></div>
                            <span class="text-label-md font-label-md text-on-surface-variant">08:00</span>
                        </div>
                        <div class="flex flex-col items-center flex-1 gap-sm group">
                            <div class="w-full bg-primary-container chart-bar rounded-t-sm group-hover:bg-primary"
                                style="height: 60%;"></div>
                            <span class="text-label-md font-label-md text-on-surface-variant">10:00</span>
                        </div>
                        <div class="flex flex-col items-center flex-1 gap-sm group">
                            <div class="w-full bg-primary chart-bar rounded-t-sm group-hover:bg-primary-container"
                                style="height: 95%;"></div>
                            <span class="text-label-md font-label-md text-on-surface-variant">12:00</span>
                        </div>
                        <div class="flex flex-col items-center flex-1 gap-sm group">
                            <div class="w-full bg-primary-container chart-bar rounded-t-sm group-hover:bg-primary"
                                style="height: 45%;"></div>
                            <span class="text-label-md font-label-md text-on-surface-variant">14:00</span>
                        </div>
                        <div class="flex flex-col items-center flex-1 gap-sm group">
                            <div class="w-full bg-primary-container chart-bar rounded-t-sm group-hover:bg-primary"
                                style="height: 70%;"></div>
                            <span class="text-label-md font-label-md text-on-surface-variant">16:00</span>
                        </div>
                        <div class="flex flex-col items-center flex-1 gap-sm group">
                            <div class="w-full bg-primary-container chart-bar rounded-t-sm group-hover:bg-primary"
                                style="height: 25%;"></div>
                            <span class="text-label-md font-label-md text-on-surface-variant">18:00</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Navigation to Menu -->
                <div
                    class="lg:col-span-4 bg-primary text-on-primary rounded-xl p-lg flex flex-col justify-between shadow-lg relative overflow-hidden">
                    <div class="relative z-10">
                        <h3 class="text-title-sm font-title-sm mb-xs">Kelola Menu</h3>
                        <p class="text-body-md font-body-md opacity-90 mb-lg">Perbarui harga, stok, atau tambah menu
                            spesial untuk besok pagi.</p>
                        <a class="inline-flex items-center gap-sm bg-surface text-primary px-lg py-3 rounded-full font-label-bold text-label-md hover:bg-surface-variant transition-colors"
                            href="{{ route('tenant.menu') }}">
                            Buka Manajemen Menu
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>
                    <!-- Background graphic element -->
                    <div class="absolute -right-4 -bottom-4 opacity-10">
                        <span class="material-symbols-outlined text-[160px]"
                            style="font-variation-settings: 'FILL' 1">restaurant_menu</span>
                    </div>
                </div>
            </div>

            <!-- List of Today's Orders -->
            <div
                class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div class="p-lg border-b border-outline-variant flex justify-between items-center">
                    <h3 class="text-title-sm font-title-sm text-on-surface">Riwayat Cepat Pesanan Hari Ini</h3>
                </div>
                <div class="divide-y divide-outline-variant">
                    <!-- Order Row 1 -->
                    <div
                        class="p-md md:px-lg flex items-center justify-between hover:bg-surface-container transition-colors status-baru">
                        <div class="flex gap-md items-center">
                            <div
                                class="w-12 h-12 bg-surface-container-high rounded-xl flex items-center justify-center">
                                <span class="material-symbols-outlined text-on-surface-variant">person</span>
                            </div>
                            <div>
                                <div class="font-title-sm text-body-lg text-on-surface">#ORD-1284 — Andi Wijaya</div>
                                <div class="text-body-md text-on-surface-variant">2x Mie Ayam Bakso, 1x Es Teh Manis
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-xs">
                            <span
                                class="px-3 py-1 bg-tertiary-container text-on-tertiary-container rounded-full text-label-bold text-[10px] uppercase">Baru</span>
                            <span class="text-label-md text-on-surface-variant">12:45</span>
                        </div>
                    </div>
                    <!-- Order Row 2 -->
                    <div
                        class="p-md md:px-lg flex items-center justify-between hover:bg-surface-container transition-colors status-proses">
                        <div class="flex gap-md items-center">
                            <div
                                class="w-12 h-12 bg-surface-container-high rounded-xl flex items-center justify-center">
                                <span class="material-symbols-outlined text-on-surface-variant">person</span>
                            </div>
                            <div>
                                <div class="font-title-sm text-body-lg text-on-surface">#ORD-1280 — Siti Aminah</div>
                                <div class="text-body-md text-on-surface-variant">1x Nasi Goreng Spesial, 1x Jeruk
                                    Hangat</div>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-xs">
                            <span
                                class="px-3 py-1 bg-primary-container text-on-primary-container rounded-full text-label-bold text-[10px] uppercase">Proses</span>
                            <span class="text-label-md text-on-surface-variant">12:30</span>
                        </div>
                    </div>
                    <!-- Order Row 3 -->
                    <div
                        class="p-md md:px-lg flex items-center justify-between hover:bg-surface-container transition-colors status-selesai">
                        <div class="flex gap-md items-center">
                            <div
                                class="w-12 h-12 bg-surface-container-high rounded-xl flex items-center justify-center">
                                <span class="material-symbols-outlined text-on-surface-variant">person</span>
                            </div>
                            <div>
                                <div class="font-title-sm text-body-lg text-on-surface">#ORD-1275 — Budi Santoso</div>
                                <div class="text-body-md text-on-surface-variant">3x Mie Ayam (Tanpa Sawi)</div>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-xs">
                            <span
                                class="px-3 py-1 bg-secondary-container text-on-secondary-container rounded-full text-label-bold text-[10px] uppercase">Selesai</span>
                            <span class="text-label-md text-on-surface-variant">12:15</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Bottom NavBar (Mobile) -->
    <nav
        class="md:hidden fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-sm pb-safe h-touch-target bg-surface border-t border-outline-variant shadow-lg rounded-t-xl">
        <a class="flex flex-col items-center justify-center bg-primary-container text-on-primary-container rounded-full px-4 py-1 scale-90 transition-transform"
            href="{{ route('tenant.summary') }}">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="text-label-md font-label-md">Beranda</span>
        </a>
        <a class="flex flex-col items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors rounded-xl px-4 py-1"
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

    <script>
        // Micro-interaction: Update chart bar heights on load for entry animation
        window.addEventListener('load', () => {
            const bars = document.querySelectorAll('.chart-bar');
            bars.forEach(bar => {
                const height = bar.style.height;
                bar.style.height = '0';
                setTimeout(() => {
                    bar.style.height = height;
                }, 100);
            });
        });
    </script>
</body>

</html>
