<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Keranjang - KantinKu</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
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
                        "outline": "#737686"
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
                        "headline-md": ["Inter"],
                        "body-sm": ["Inter"]
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            -webkit-tap-highlight-color: transparent;
            min-height: 100dvh;
            background-color: #f9f9ff;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .custom-shadow {
            box-shadow: 0px 4px 12px rgba(17, 24, 39, 0.05);
        }
    </style>
</head>

<body class="text-[#141b2b] pb-40 relative">

    <!-- TopAppBar -->
    <header
        class="w-full sticky top-0 z-50 bg-[#f9f9ff] shadow-sm flex items-center justify-between px-4 py-2 transition-all duration-300"
        id="header">
        <div class="flex items-center gap-2">
            <button onclick="window.history.back()"
                class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-surface-container transition-colors active:scale-95 duration-150">
                <span class="material-symbols-outlined text-primary">arrow_back</span>
            </button>
            <h1 class="font-bold text-xl text-primary">Keranjang</h1>
        </div>
    </header>

    <main class="px-4 py-6 space-y-6 max-w-md mx-auto">

        @if (session('success'))
            <div
                class="p-3 bg-secondary-container text-on-secondary-container rounded-lg font-bold text-sm text-center">
                {{ session('success') }}
            </div>
        @endif

        @if (empty($cart))
            <div class="text-center py-12">
                <span class="material-symbols-outlined text-outline" style="font-size: 64px;">shopping_cart</span>
                <p class="mt-4 text-on-surface-variant font-medium">Keranjang kamu masih kosong.</p>
                <a href="{{ route('customer.menu') }}"
                    class="mt-4 inline-block bg-primary text-white px-6 py-2 rounded-full font-bold">Pilih Makanan</a>
            </div>
        @else
            <!-- Form Utama Checkout -->
            <form action="{{ route('customer.cart.checkout') }}" method="POST" id="checkout-form">
                @csrf

                <!-- Delivery Location Input -->
                <section class="space-y-2 mb-6">
                    <h2 class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Lokasi Pengantaran
                    </h2>
                    <div class="bg-white p-4 rounded-xl border border-primary-fixed custom-shadow">
                        <div class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-primary mt-1">location_on</span>
                            <div class="flex-1 space-y-1">
                                <label class="block text-xs font-bold text-primary" for="room-number">Nomor
                                    Ruangan/Kelas (Wajib)</label>
                                <input name="room_number" id="room-number" required type="text"
                                    placeholder="Contoh: Gedung A, Ruang 3.02"
                                    class="w-full bg-transparent border-none p-0 text-base focus:ring-0 placeholder:text-outline-variant font-medium" />
                                <p class="text-[10px] text-on-surface-variant">Pastikan nomor ruangan spesifik untuk
                                    kurir.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Cart Items List -->
                <section class="space-y-2 mb-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Pesanan Kamu</h2>
                        <a href="{{ route('customer.menu') }}" class="text-primary text-sm font-semibold">+ Tambah
                            Menu</a>
                    </div>

                    <div class="space-y-3">
                        @foreach ($cart as $id => $item)
                            <div class="cart-item flex items-center gap-4 bg-white p-2 rounded-xl custom-shadow border border-gray-100"
                                data-id="{{ $id }}">
                                <div class="w-20 h-20 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container">
                                    <img class="w-full h-full object-cover"
                                        src="https://placehold.co/400x400/e9edff/003fb1?text={{ urlencode(substr($item['name'], 0, 3)) }}" />
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-base font-bold">{{ $item['name'] }}</h3>
                                    <p class="text-on-surface-variant text-xs">{{ $item['tenant_name'] }}
                                        {!! $item['notes'] ? '<br>Catatan: ' . $item['notes'] : '' !!}</p>
                                    <div class="flex items-center justify-between mt-1">
                                        <span
                                            class="text-primary font-bold text-sm">Rp{{ number_format($item['price'], 0, ',', '.') }}</span>
                                        <div
                                            class="flex items-center gap-2 bg-surface-container rounded-full px-2 py-1">
                                            <button type="button"
                                                class="btn-minus w-6 h-6 flex items-center justify-center text-primary font-bold active:scale-90">-</button>

                                            <!-- Hidden Input untuk dikirim via form -->
                                            <input type="hidden" name="items[{{ $id }}][quantity]"
                                                class="qty-input" value="{{ $item['quantity'] }}">
                                            <span class="qty-display text-xs font-bold">{{ $item['quantity'] }}</span>

                                            <button type="button"
                                                class="btn-plus w-6 h-6 flex items-center justify-center text-primary font-bold active:scale-90">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Payment Method -->
                <section class="space-y-2 mb-6">
                    <h2 class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Metode Pembayaran
                    </h2>
                    <div
                        class="flex items-center justify-between bg-surface-container-low p-4 rounded-xl border border-outline-variant">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-secondary-container rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-on-secondary-container">payments</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold">Bayar Tunai ke Kurir</p>
                                <p class="text-xs text-on-surface-variant">Sesuai ketentuan MVP</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Price Breakdown -->
                <section class="bg-surface-container-highest/30 p-4 rounded-2xl space-y-2">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-on-surface-variant">Subtotal</span>
                        <span class="font-medium" id="subtotal-display">Rp0</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-on-surface-variant">Ongkir (Delivery)</span>
                        <span class="font-medium">Rp2.000</span>
                    </div>
                    <div class="border-t border-dashed border-outline-variant my-2"></div>
                    <div class="flex justify-between items-center text-base font-bold">
                        <span>Total Tagihan</span>
                        <span class="text-primary" id="total-display">Rp0</span>
                    </div>
                </section>

                <!-- Footer Action -->
                <div
                    class="fixed bottom-0 left-0 w-full bg-white z-50 p-4 border-t border-outline-variant shadow-lg md:max-w-md md:mx-auto md:left-1/2 md:-translate-x-1/2">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex flex-col">
                            <span class="text-xs text-on-surface-variant">Total Pembayaran</span>
                            <span class="text-xl font-bold text-primary" id="sticky-total">Rp0</span>
                        </div>
                        <div class="flex items-center gap-1 text-secondary font-bold">
                            <span class="material-symbols-outlined text-sm">verified_user</span>
                            <span class="text-[10px]">Aman & Terjamin</span>
                        </div>
                    </div>
                    <button type="submit" id="submit-btn"
                        class="w-full bg-primary text-white font-bold py-4 rounded-2xl flex items-center justify-center gap-2 active:scale-95 transition-transform">
                        <span id="btn-text">Pesan Sekarang</span>
                        <span class="material-symbols-outlined" id="btn-icon">shopping_cart_checkout</span>
                    </button>
                </div>
            </form>
        @endif
    </main>

    <!-- Background Subtle Glow -->
    <div class="fixed inset-0 pointer-events-none -z-10 overflow-hidden">
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-primary/5 blur-[100px] rounded-full"></div>
        <div class="absolute top-1/2 -left-32 w-80 h-80 bg-secondary-container/10 blur-[120px] rounded-full"></div>
    </div>

    @if (!empty($cart))
        <script>
            // Data Harga dari Server (Blade)
            const itemPrices = {
                @foreach ($cart as $id => $item)
                    "{{ $id }}": {{ $item['price'] }},
                @endforeach
            };
            const ongkir = 2000;

            // Fungsi Update UI Harga secara Real-time
            function updateTotal() {
                let subtotal = 0;
                document.querySelectorAll('.cart-item').forEach(el => {
                    const id = el.dataset.id;
                    const qty = parseInt(el.querySelector('.qty-input').value);
                    subtotal += qty * itemPrices[id];
                });

                let finalTotal = subtotal > 0 ? subtotal + ongkir : 0;

                document.getElementById('subtotal-display').innerText = 'Rp' + subtotal.toLocaleString('id-ID');
                document.getElementById('total-display').innerText = 'Rp' + finalTotal.toLocaleString('id-ID');
                document.getElementById('sticky-total').innerText = 'Rp' + finalTotal.toLocaleString('id-ID');
            }

            // Event Listener Tombol Minus
            document.querySelectorAll('.btn-minus').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const parent = this.parentElement;
                    const input = parent.querySelector('.qty-input');
                    const span = parent.querySelector('.qty-display');
                    let val = parseInt(input.value);
                    if (val > 0) { // Jika turun ke 0, akan otomatis disaring/dihapus saat checkout
                        val--;
                        input.value = val;
                        span.innerText = val;
                        updateTotal();
                    }
                });
            });

            // Event Listener Tombol Plus
            document.querySelectorAll('.btn-plus').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const parent = this.parentElement;
                    const input = parent.querySelector('.qty-input');
                    const span = parent.querySelector('.qty-display');
                    let val = parseInt(input.value);
                    val++;
                    input.value = val;
                    span.innerText = val;
                    updateTotal();
                });
            });

            // Animasi Submit Form
            document.getElementById('checkout-form').addEventListener('submit', function() {
                const btn = document.getElementById('submit-btn');
                document.getElementById('btn-text').innerText = 'Memproses...';
                document.getElementById('btn-icon').innerText = 'sync';
                document.getElementById('btn-icon').classList.add('animate-spin');
                btn.classList.add('opacity-80', 'cursor-not-allowed');
            });

            // Panggil perhitungan pertama kali
            updateTotal();

            // Efek transparan Header saat scroll
            window.addEventListener('scroll', () => {
                const header = document.getElementById('header');
                if (window.scrollY > 20) {
                    header.classList.add('shadow-md', 'bg-white/90', 'backdrop-blur-md');
                } else {
                    header.classList.remove('shadow-md', 'bg-white/90', 'backdrop-blur-md');
                }
            });
        </script>
    @endif
</body>

</html>
