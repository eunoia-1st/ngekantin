<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>KantinKu - {{ $menu->item_name }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .fill-icon {
            font-variation-settings: 'FILL' 1;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #dce2f7;
            border-radius: 10px;
        }

        body {
            min-height: max(884px, 100dvh);
        }
    </style>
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
</head>

<body class="bg-background text-on-surface font-body-lg">
    <!-- TopAppBar -->
    <header class="w-full sticky top-0 z-50 bg-surface shadow-sm flex items-center justify-between px-md py-sm">
        <button class="p-2 rounded-full hover:bg-surface-container transition-colors active:scale-95 duration-150"
            onclick="window.location.href='{{ route('customer.menu') }}'">
            <span class="material-symbols-outlined text-primary">arrow_back</span>
        </button>
        <h1 class="font-headline-md text-headline-md font-bold text-primary">{{ $menu->tenant->tenant_name }}</h1>
        <button class="p-2 rounded-full hover:bg-surface-container transition-colors active:scale-95 duration-150">
            <span class="material-symbols-outlined text-primary">shopping_cart</span>
        </button>
    </header>

    <main class="max-w-4xl mx-auto pb-48">
        <!-- Hero Section -->
        <div class="relative w-full aspect-[4/3] md:aspect-video overflow-hidden md:rounded-b-xl shadow-md">
            <!-- Gambar dinamis placeholder berdasar nama item -->
            <img alt="{{ $menu->item_name }}" class="w-full h-full object-cover"
                src="https://placehold.co/800x600/e9edff/1353d8?text={{ urlencode($menu->item_name) }}" />
            <div class="absolute top-4 right-4">
                <span
                    class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full font-label-bold text-label-bold shadow-sm">
                    Tersedia
                </span>
            </div>
        </div>

        <!-- Content Body -->
        <div class="px-container-margin mt-lg space-y-lg">
            <!-- Header Info -->
            <div class="flex justify-between items-start">
                <div class="space-y-xs">
                    <h2
                        class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-on-surface">
                        {{ $menu->item_name }}</h2>
                    <p class="font-headline-md text-headline-md text-primary font-bold">
                        Rp{{ number_format($menu->price, 0, ',', '.') }}</p>
                </div>
                <button class="p-2 text-primary hover:bg-primary-fixed rounded-full transition-colors">
                    <span class="material-symbols-outlined">favorite</span>
                </button>
            </div>

            <!-- Description -->
            <div class="space-y-sm">
                <h3 class="font-label-bold text-label-bold text-on-surface-variant uppercase tracking-wider">Deskripsi
                    Menu</h3>
                <p class="text-on-surface-variant font-body-lg leading-relaxed">
                    {{ $menu->description ?? 'Hidangan spesial dari ' . $menu->tenant->tenant_name . ' yang disiapkan dengan bahan berkualitas untuk menemani waktu istirahat kelasmu.' }}
                </p>
            </div>

            <hr class="border-outline-variant" />

            <!-- Form Pemesanan Utama -->
            <form action="{{ route('customer.cart.add') }}" method="POST" id="order-form">
                @csrf
                <!-- Ubah nama name menjadi lebih sederhana sesuai Controller Keranjang -->
                <input type="hidden" name="menu_id" value="{{ $menu->id }}">

                <!-- Input ini akan disinkronisasi oleh Javascript -->
                <input type="hidden" name="quantity" id="input-qty" value="1">

                <div class="space-y-lg">
                    <!-- Quantity Selector -->
                    <div
                        class="flex items-center justify-between p-md bg-surface-container-low rounded-xl border border-outline-variant">
                        <span class="font-label-bold text-label-bold text-on-surface">Jumlah Porsi</span>
                        <div class="flex items-center gap-md">
                            <button type="button"
                                class="w-10 h-10 flex items-center justify-center rounded-full border border-primary text-primary hover:bg-primary-fixed transition-colors active:scale-90"
                                id="btn-minus">
                                <span class="material-symbols-outlined">remove</span>
                            </button>
                            <span class="font-headline-md text-headline-md w-8 text-center" id="qty-count">1</span>
                            <button type="button"
                                class="w-10 h-10 flex items-center justify-center rounded-full bg-primary text-on-primary hover:bg-primary-container shadow-md transition-colors active:scale-90"
                                id="btn-plus">
                                <span class="material-symbols-outlined">add</span>
                            </button>
                        </div>
                    </div>

                    <!-- Room Number (Wajib untuk Checkout) -->
                    <div class="space-y-sm">
                        <label class="font-label-bold text-label-bold text-on-surface-variant" for="room_number">Tujuan
                            Pengantaran (Wajib) <span class="text-error">*</span></label>
                        <input type="text" name="room_number" id="room_number" required
                            class="w-full p-md bg-white border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition-all font-body-sm"
                            placeholder="Contoh: Gedung E Ruang 302">
                    </div>

                    <!-- Notes Textarea -->
                    <div class="space-y-sm">
                        <label class="font-label-bold text-label-bold text-on-surface-variant" for="notes">Catatan
                            Tambahan (Opsional)</label>
                        <textarea name="notes" id="notes"
                            class="w-full p-md bg-white border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition-all font-body-sm resize-none"
                            placeholder="Contoh: Tidak pedas, tanpa bawang goreng..." rows="2"></textarea>
                    </div>
                </div>

                <!-- Sticky Bottom Bar -->
                <div
                    class="fixed bottom-0 left-0 w-full bg-surface border-t border-outline-variant p-md md:p-lg z-50 shadow-[0_-8px_24px_rgba(17,24,39,0.08)] flex justify-center">
                    <div class="max-w-4xl w-full flex items-center justify-between gap-md">
                        <div class="hidden md:block">
                            <p class="font-label-bold text-label-bold text-on-surface-variant">Total Bayar</p>
                            <p class="font-headline-md text-headline-md text-primary font-bold" id="total-price">
                                Rp{{ number_format($menu->price, 0, ',', '.') }}</p>
                        </div>
                        <button type="submit" id="submit-btn"
                            class="flex-1 md:flex-none md:min-w-[240px] bg-primary text-on-primary py-4 rounded-xl font-headline-md text-headline-md shadow-lg active:scale-95 transition-all hover:bg-primary-container flex items-center justify-center gap-sm">
                            <span class="material-symbols-outlined">shopping_bag</span>
                            Pesan Sekarang
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script>
        const btnMinus = document.getElementById('btn-minus');
        const btnPlus = document.getElementById('btn-plus');
        const qtyCount = document.getElementById('qty-count');
        const formQty = document.getElementById('input-qty');
        const totalPriceEl = document.getElementById('total-price');
        const submitBtn = document.getElementById('submit-btn');
        const orderForm = document.getElementById('order-form');

        // Ambil harga dari database yang disuntikkan oleh Blade
        const basePrice = {{ $menu->price }};
        let count = 1;

        const updateUI = () => {
            qtyCount.innerText = count;
            formQty.value = count; // Sinkronisasi ke form input hidden
            const total = basePrice * count;
            const formatted = 'Rp' + total.toLocaleString('id-ID');
            if (totalPriceEl) totalPriceEl.innerText = formatted;
        };

        btnMinus.addEventListener('click', () => {
            if (count > 1) {
                count--;
                updateUI();
            }
        });

        btnPlus.addEventListener('click', () => {
            count++;
            updateUI();
        });

        // Feedback animasi sebelum form dikirim
        orderForm.addEventListener('submit', function(e) {
            submitBtn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> Memproses...';
            submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
        });
    </script>
</body>

</html>
