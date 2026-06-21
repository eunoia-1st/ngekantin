<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>NgeKantin - Kelola Menu</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .toggle-checkbox:checked {
            right: 0;
            border-color: #6cf8bb;
        }

        .toggle-checkbox:checked+.toggle-label {
            background-color: #006c49;
        }

        .order-card-border {
            border-left: 4px solid #ffbb66;
        }

        .active-nav-item {
            background-color: #6cf8bb;
            color: #00714d;
        }
    </style>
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
                    },
                    "fontSize": {
                        "body-lg": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "body-md": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "label-md": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "label-bold": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "700"
                        }],
                        "title-sm": ["18px", {
                            "lineHeight": "24px",
                            "fontWeight": "600"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "600"
                        }],
                        "headline-md-mobile": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "display-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }]
                    }
                },
            },
        }
    </script>
</head>

<body class="bg-background text-on-background font-body-md min-h-screen">

    <!-- TopAppBar -->
    <header
        class="flex justify-between items-center w-full px-md h-touch-target sticky top-0 z-50 bg-surface shadow-sm border-b border-outline-variant">
        <div class="text-headline-md font-bold text-primary">NgeKantin</div>
        <div class="flex items-center gap-sm">
            <button
                class="material-symbols-outlined p-2 text-on-surface-variant hover:bg-surface-container-high transition-colors rounded-full">notifications</button>
            <button
                class="material-symbols-outlined p-2 text-on-surface-variant hover:bg-surface-container-high transition-colors rounded-full">swap_horiz</button>
            <button
                class="material-symbols-outlined p-2 text-on-surface-variant hover:bg-surface-container-high transition-colors rounded-full">account_circle</button>
        </div>
    </header>

    <div class="flex">
        <!-- SideNavBar -->
        <aside
            class="hidden md:flex flex-col gap-sm p-md h-screen w-64 fixed left-0 top-0 pt-20 bg-surface-container-low border-r border-outline-variant">
            <div class="flex items-center gap-sm mb-lg px-2">
                <div
                    class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container">
                    <span class="material-symbols-outlined">restaurant</span>
                </div>
                <div>
                    <p class="font-title-sm text-on-surface">NgeKantin Tenant</p>
                    <p class="font-label-md text-on-surface-variant">Ahmad's Kitchen</p>
                </div>
            </div>
            <nav class="flex flex-col gap-1 flex-1 mt-4">
                <a class="flex items-center gap-md p-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors"
                    href="{{ route('tenant.summary') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="font-label-md">Dashboard</span>
                </a>
                <a class="flex items-center gap-md p-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors"
                    href="{{ route('tenant.dashboard') }}">
                    <span class="material-symbols-outlined">receipt_long</span>
                    <span class="font-label-md">Pesanan</span>
                </a>
                <a class="flex items-center gap-md p-3 bg-secondary-container text-on-secondary-container font-bold rounded-lg translate-x-1 transition-transform shadow-sm"
                    href="{{ route('tenant.menu') }}">
                    <span class="material-symbols-outlined">restaurant_menu</span>
                    <span class="font-label-md">Menu</span>
                </a>
            </nav>
            <button
                class="mt-auto bg-primary text-on-primary p-3 rounded-xl font-bold flex items-center justify-center gap-2 hover:opacity-90 active:scale-95 transition-all">
                <span class="material-symbols-outlined">add</span>
                <span>Tambah Menu Baru</span>
            </button>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 md:ml-64 p-md md:p-xl pb-24">
            <div class="max-w-5xl mx-auto">
                <div class="flex justify-between items-center mb-lg">
                    <div>
                        <h1 class="text-headline-md-mobile md:text-headline-md font-bold text-on-surface">Pengelolaan
                            Menu</h1>
                        <p class="text-body-md text-on-surface-variant">Update stok, harga, dan ketersediaan item Anda.
                        </p>
                    </div>
                    <button
                        class="hidden md:flex items-center gap-2 bg-primary text-on-primary px-lg py-3 rounded-full font-bold shadow-md hover:shadow-lg transition-all active:scale-95">
                        <span class="material-symbols-outlined">add_circle</span>
                        <span>Item Baru</span>
                    </button>
                </div>

                <!-- Filters & Search Bar Cluster -->
                <div
                    class="bg-surface-container-lowest p-md rounded-xl border border-outline-variant mb-lg flex flex-col md:flex-row gap-md items-center shadow-sm">
                    <div class="relative w-full md:flex-1">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                        <input
                            class="w-full pl-10 pr-4 py-3 bg-surface border border-outline rounded-lg focus:outline-none focus:border-primary transition-all"
                            placeholder="Cari menu..." type="text" />
                    </div>
                    <div class="flex gap-sm w-full md:w-auto">
                        <select class="flex-1 md:w-40 p-3 bg-surface border border-outline rounded-lg font-label-md">
                            <option>Semua Kategori</option>
                            <option>Makanan Berat</option>
                            <option>Minuman</option>
                            <option>Camilan</option>
                        </select>
                        <select class="flex-1 md:w-40 p-3 bg-surface border border-outline rounded-lg font-label-md">
                            <option>Terbaru</option>
                            <option>Harga Tertinggi</option>
                            <option>Harga Terendah</option>
                        </select>
                    </div>
                </div>

                <!-- Menu Inventory Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-md">
                    <!-- Item 1 -->
                    <div
                        class="bg-surface p-md rounded-xl border border-outline-variant hover:border-primary transition-all flex flex-col sm:flex-row items-center gap-md shadow-sm">
                        <div class="w-full sm:w-24 h-24 rounded-lg overflow-hidden bg-surface-container-high shrink-0">
                            <img alt="Nasi Goreng Spesial" class="w-full h-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBj-fiwnG85stSuLBm7cK_jhfnqFqX-n_VWJdsuM044jyXsrm_3m6Gqhog4ETb_uwYJ_ilqKRdw8ux-nItfaMtStqfc6lT8sLlayl93_m5z0f7qk-b_kQrmPNc6l2lM1PS1wEHDH4zB-tjbuIgBcCjaeR7mmicHY4DwbYVH4PyWrnhUQopM7uo2TjQSH7nW5za4cd5snrLi4p2doddWq7qenG7lTsB_O5OYUeMjgjB_MnnIfEi-4-n3riLRhQNt3EQUYr4sBRBqeB4" />
                        </div>
                        <div class="flex-1 text-center sm:text-left">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 mb-1">
                                <h3 class="text-title-sm font-bold text-on-surface">Nasi Goreng Spesial</h3>
                                <span
                                    class="inline-block px-2 py-0.5 bg-secondary-container text-on-secondary-container text-[10px] font-bold rounded uppercase tracking-wider self-center sm:self-auto">Makanan
                                    Berat</span>
                            </div>
                            <p class="text-primary font-bold text-body-lg">Rp 15.000</p>
                        </div>
                        <div
                            class="flex flex-row sm:flex-col items-center gap-md sm:gap-sm border-t sm:border-t-0 sm:border-l border-outline-variant pt-md sm:pt-0 sm:pl-md w-full sm:w-auto justify-between">
                            <div class="flex items-center gap-sm">
                                <span class="font-label-md text-on-surface-variant">Tersedia</span>
                                <div
                                    class="relative inline-block w-12 h-6 align-middle select-none transition duration-200 ease-in">
                                    <input checked=""
                                        class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer z-10"
                                        id="toggle1" name="toggle" type="checkbox" />
                                    <label
                                        class="toggle-label block overflow-hidden h-6 rounded-full bg-outline-variant cursor-pointer"
                                        for="toggle1"></label>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button
                                    class="material-symbols-outlined p-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors">edit</button>
                                <button
                                    class="material-symbols-outlined p-2 text-error hover:bg-error-container rounded-lg transition-colors">delete</button>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div
                        class="bg-surface p-md rounded-xl border border-outline-variant hover:border-primary transition-all flex flex-col sm:flex-row items-center gap-md shadow-sm">
                        <div
                            class="w-full sm:w-24 h-24 rounded-lg overflow-hidden bg-surface-container-high shrink-0 relative">
                            <img alt="Es Teh Manis" class="w-full h-full object-cover grayscale opacity-60"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAbjpQVhLkYLKTGa8rhuodCYbBYi_pVwdWsyhy1R0-bc1bIOrq0as1SxqJGaGn7Gmc1kmxS1XLBeYoMbLPnxRlDl6UVkcnP1E59md4kJVYx5cxS4RSpVTpUlH7S4wr_kXeV-0_Rif2C-rmmehxcooAz9AQpdkBmmO7Ryg7DAYhcASdg-vJNs1A80ArRYeNJh8TY42UnEZ5mRu2xFmIZBfOjMPQ8f-fyhM4Yv0negAibC-vHtl82KGsHerB7y-Q5AOveDg_3tuOevgI" />
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                <span class="text-white font-bold text-[10px] uppercase">Habis</span>
                            </div>
                        </div>
                        <div class="flex-1 text-center sm:text-left opacity-60">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 mb-1">
                                <h3 class="text-title-sm font-bold text-on-surface">Es Teh Manis</h3>
                                <span
                                    class="inline-block px-2 py-0.5 bg-tertiary-container text-on-tertiary-container text-[10px] font-bold rounded uppercase tracking-wider self-center sm:self-auto">Minuman</span>
                            </div>
                            <p class="text-primary font-bold text-body-lg">Rp 3.000</p>
                        </div>
                        <div
                            class="flex flex-row sm:flex-col items-center gap-md sm:gap-sm border-t sm:border-t-0 sm:border-l border-outline-variant pt-md sm:pt-0 sm:pl-md w-full sm:w-auto justify-between">
                            <div class="flex items-center gap-sm">
                                <span class="font-label-md text-on-surface-variant">Tersedia</span>
                                <div
                                    class="relative inline-block w-12 h-6 align-middle select-none transition duration-200 ease-in">
                                    <input
                                        class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer z-10"
                                        id="toggle2" name="toggle" type="checkbox" />
                                    <label
                                        class="toggle-label block overflow-hidden h-6 rounded-full bg-outline-variant cursor-pointer"
                                        for="toggle2"></label>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button
                                    class="material-symbols-outlined p-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors">edit</button>
                                <button
                                    class="material-symbols-outlined p-2 text-error hover:bg-error-container rounded-lg transition-colors">delete</button>
                            </div>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div
                        class="bg-surface p-md rounded-xl border border-outline-variant hover:border-primary transition-all flex flex-col sm:flex-row items-center gap-md shadow-sm">
                        <div class="w-full sm:w-24 h-24 rounded-lg overflow-hidden bg-surface-container-high shrink-0">
                            <img alt="Ayam Penyet" class="w-full h-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBEMQLm9pg7g5NS0PVn3MKj2K7sJfiwnvZRqclUmOmDZ-49pHBPjZxWDbot7uMFCuhL5safdvwT4Ca-2XHW1kFiD3sjbv7F2objlA0yRuBxKUPcyRBk36QE1iTkCPeCdp-4206jhcFUKd99xbdUTd2iOoB_hWsM4EY1o9JgbZYCp4RQrw1lzrrAJugU5sJZUxHNvROsnof98j34mC-CdfWEOSXGf495vsnVSOv3AKY3rYNmsp6K2D6c8_9If2Y83rbSYiY4YRQK1bs" />
                        </div>
                        <div class="flex-1 text-center sm:text-left">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 mb-1">
                                <h3 class="text-title-sm font-bold text-on-surface">Ayam Penyet UMKT</h3>
                                <span
                                    class="inline-block px-2 py-0.5 bg-secondary-container text-on-secondary-container text-[10px] font-bold rounded uppercase tracking-wider self-center sm:self-auto">Makanan
                                    Berat</span>
                            </div>
                            <p class="text-primary font-bold text-body-lg">Rp 18.000</p>
                        </div>
                        <div
                            class="flex flex-row sm:flex-col items-center gap-md sm:gap-sm border-t sm:border-t-0 sm:border-l border-outline-variant pt-md sm:pt-0 sm:pl-md w-full sm:w-auto justify-between">
                            <div class="flex items-center gap-sm">
                                <span class="font-label-md text-on-surface-variant">Tersedia</span>
                                <div
                                    class="relative inline-block w-12 h-6 align-middle select-none transition duration-200 ease-in">
                                    <input checked=""
                                        class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer z-10"
                                        id="toggle3" name="toggle" type="checkbox" />
                                    <label
                                        class="toggle-label block overflow-hidden h-6 rounded-full bg-outline-variant cursor-pointer"
                                        for="toggle3"></label>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button
                                    class="material-symbols-outlined p-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors">edit</button>
                                <button
                                    class="material-symbols-outlined p-2 text-error hover:bg-error-container rounded-lg transition-colors">delete</button>
                            </div>
                        </div>
                    </div>

                    <!-- Item 4 -->
                    <div
                        class="bg-surface p-md rounded-xl border border-outline-variant hover:border-primary transition-all flex flex-col sm:flex-row items-center gap-md shadow-sm">
                        <div class="w-full sm:w-24 h-24 rounded-lg overflow-hidden bg-surface-container-high shrink-0">
                            <img alt="Gorengan Campur" class="w-full h-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBkQ2Jc4NREKsPRwrENbTcK6FXrYD6hp1Js_qXPlpiW0GrrAQkIPUAKNJjBn4nltczrG9U2QszTXPyZUVB5Ayx1OnlG-H4BjtXgU1AZ_4O1gZYfCSl83QRztUS_HSR9zIPts_nr3unGxlr2SbXW1TZYQToIDjDHcfAWa1XuFwPckEuf1KlCW6jvZQdeGdgvn-Ge5iuMBHycfANzE3Avd17Vh7I7yVrkua7fusRUaZc6FK59nQdFIeVTgfal-Z4Qul7wqTdRaDDO5eY" />
                        </div>
                        <div class="flex-1 text-center sm:text-left">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 mb-1">
                                <h3 class="text-title-sm font-bold text-on-surface">Gorengan Campur (3 pcs)</h3>
                                <span
                                    class="inline-block px-2 py-0.5 bg-outline-variant text-on-surface-variant text-[10px] font-bold rounded uppercase tracking-wider self-center sm:self-auto">Camilan</span>
                            </div>
                            <p class="text-primary font-bold text-body-lg">Rp 5.000</p>
                        </div>
                        <div
                            class="flex flex-row sm:flex-col items-center gap-md sm:gap-sm border-t sm:border-t-0 sm:border-l border-outline-variant pt-md sm:pt-0 sm:pl-md w-full sm:w-auto justify-between">
                            <div class="flex items-center gap-sm">
                                <span class="font-label-md text-on-surface-variant">Tersedia</span>
                                <div
                                    class="relative inline-block w-12 h-6 align-middle select-none transition duration-200 ease-in">
                                    <input checked=""
                                        class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer z-10"
                                        id="toggle4" name="toggle" type="checkbox" />
                                    <label
                                        class="toggle-label block overflow-hidden h-6 rounded-full bg-outline-variant cursor-pointer"
                                        for="toggle4"></label>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button
                                    class="material-symbols-outlined p-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors">edit</button>
                                <button
                                    class="material-symbols-outlined p-2 text-error hover:bg-error-container rounded-lg transition-colors">delete</button>
                            </div>
                        </div>
                    </div>
                </div>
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
        <a class="flex flex-col items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors rounded-xl px-4 py-1"
            href="{{ route('tenant.dashboard') }}">
            <span class="material-symbols-outlined">receipt_long</span>
            <span class="text-label-md font-label-md">Pesanan</span>
        </a>
        <a class="flex flex-col items-center justify-center bg-primary-container text-on-primary-container rounded-full px-4 py-1 scale-90 transition-transform"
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

    <!-- Floating Action Button (Mobile) -->
    <button
        class="md:hidden fixed right-6 bottom-20 w-14 h-14 bg-primary text-on-primary rounded-full shadow-lg flex items-center justify-center active:scale-90 transition-transform z-40">
        <span class="material-symbols-outlined">add</span>
    </button>

    <script>
        // Micro-interactions for toggles and buttons
        document.querySelectorAll('.toggle-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const parentCard = this.closest('.bg-surface');
                if (!this.checked) {
                    parentCard.querySelector('img').classList.add('grayscale', 'opacity-60');
                    parentCard.querySelector('.flex-1').classList.add('opacity-60');
                    // Menambahkan tulisan "Habis" saat dimatikan
                    let imgContainer = parentCard.querySelector('.shrink-0');
                    if (!imgContainer.querySelector('.bg-black\\/40')) {
                        imgContainer.classList.add('relative');
                        imgContainer.innerHTML += `
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center habis-badge">
                                <span class="text-white font-bold text-[10px] uppercase">Habis</span>
                            </div>
                        `;
                    }
                } else {
                    parentCard.querySelector('img').classList.remove('grayscale', 'opacity-60');
                    parentCard.querySelector('.flex-1').classList.remove('opacity-60');
                    // Menghapus tulisan "Habis" saat dinyalakan
                    let badge = parentCard.querySelector('.habis-badge');
                    if (badge) badge.remove();
                }
            });
        });

        // Add item interaction simulation
        const addBtn = document.querySelector('button:has(span:contains("Tambah Menu Baru"))');
        if (addBtn) {
            addBtn.addEventListener('click', () => {
                alert('Membuka formulir penambahan menu baru...');
            });
        }
    </script>
</body>

</html>
