<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tenant - JajanYuk</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --orange: #D97736;
            --orange-dark: #B85C2B;
            --cream: #FFF8EE;
            --cream-soft: #F5E8D5;
            --beige: #EBD7BD;
            --brown-warm: #79543A;
            --brown-dark: #493323;
            --white: #FFFFFF;
            --text-muted: #8C8175;
            --shadow-sm: 0 1px 3px rgba(73,51,35,0.08);
            --shadow-md: 0 4px 16px rgba(73,51,35,0.10);
            --radius-sm: 8px;
            --radius-md: 14px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--cream);
            color: var(--brown-dark);
        }

        /* ===== NAVBAR ===== */
        header {
            background: var(--white);
            padding: 0 7%;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--beige);
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: var(--brown-dark);
            text-decoration: none;
        }
        .logo span { color: var(--orange); }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-back {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            transition: all 0.2s;
        }

        .btn-back:hover {
            color: var(--brown-dark);
            background: var(--cream-soft);
        }

        .btn-cart {
            display: flex;
            align-items: center;
            gap: 7px;
            background: var(--orange);
            color: var(--white);
            border: none;
            padding: 10px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }

        .btn-cart:hover { background: var(--orange-dark); }

        /* ===== TENANT HEADER ===== */
        .tenant-banner {
            background: linear-gradient(135deg, var(--brown-dark) 0%, var(--brown-warm) 100%);
            padding: 44px 7%;
            position: relative;
            overflow: hidden;
        }

        .tenant-banner::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 240px;
            height: 240px;
            background: rgba(217,119,54,0.12);
            border-radius: 50%;
        }

        .tenant-banner-content {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .tenant-breadcrumb {
            font-size: 13px;
            color: rgba(255,248,238,0.6);
            margin-bottom: 12px;
        }

        .tenant-breadcrumb a {
            color: rgba(255,248,238,0.6);
            text-decoration: none;
        }

        .tenant-breadcrumb a:hover { color: var(--cream); }

        .tenant-banner h1 {
            font-size: 32px;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 8px;
        }

        .tenant-banner p {
            color: rgba(255,248,238,0.8);
            font-size: 15px;
        }

        /* ===== CONTENT ===== */
        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 7%;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--brown-dark);
        }

        .menu-count {
            font-size: 13px;
            color: var(--text-muted);
            background: var(--cream-soft);
            padding: 5px 12px;
            border-radius: 50px;
        }

        /* ===== MENU GRID ===== */
        .menus-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .menu-card {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            overflow: hidden;
            transition: all 0.25s;
            box-shadow: var(--shadow-sm);
        }

        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .menu-image {
            height: 160px;
            background: linear-gradient(135deg, var(--cream-soft) 0%, var(--beige) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 52px;
        }

        .menu-content {
            padding: 18px;
        }

        .menu-content h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--brown-dark);
            margin-bottom: 4px;
        }

        .menu-desc {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 16px;
            line-height: 1.5;
        }

        .menu-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price {
            font-size: 18px;
            font-weight: 700;
            color: var(--orange);
        }

        .btn-add {
            border: none;
            background: var(--orange);
            color: var(--white);
            padding: 10px 16px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
        }

        .btn-add:hover { background: var(--orange-dark); }

        .btn-add:active {
            transform: scale(0.97);
        }

        /* ===== TOAST NOTIFICATION ===== */
        .toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: var(--brown-dark);
            color: var(--white);
            padding: 14px 20px;
            border-radius: var(--radius-md);
            font-size: 14px;
            font-weight: 500;
            box-shadow: var(--shadow-md);
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 999;
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 320px;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast-icon {
            font-size: 18px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .menus-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            header { padding: 0 5%; }
            .tenant-banner { padding: 36px 5%; }
            main { padding: 32px 5%; }
        }

        @media (max-width: 480px) {
            .menus-grid { grid-template-columns: 1fr; }
            .tenant-banner h1 { font-size: 26px; }
        }
    </style>
</head>

<body>

<header>
    <a href="/pelanggan" class="logo">Jajan<span>Yuk.</span></a>

    <div class="header-actions">
        <a href="/pelanggan" class="btn-back">← Beranda</a>
        <a href="/pelanggan/keranjang" class="btn-cart" id="cart-btn">
            🛒 Keranjang
        </a>
    </div>
</header>

<div class="tenant-banner">
    <div class="tenant-banner-content">
        <div class="tenant-breadcrumb">
            <a href="/pelanggan">Beranda</a> / {{ $tenant->name }}
        </div>
        <h1>{{ $tenant->name }}</h1>
        <p>{{ $tenant->is_open ? ($tenant->description ?: 'Pilih menu makanan dan minuman favoritmu.') : 'Tenant sedang tutup. Pesanan belum dapat dibuat.' }}</p>
    </div>
</div>

<main>
    <div class="section-header">
        <h2 class="section-title">Daftar Menu</h2>
        <span class="menu-count">{{ $products->count() }} menu tersedia</span>
    </div>

    <div class="menus-grid">

        @forelse ($products as $product)
            <div class="menu-card">
                <div class="menu-image">@if($product->photo_path)<img src="{{ asset('storage/'.$product->photo_path) }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover">@else 🍽️ @endif</div>

                <div class="menu-content">
                    <h3>{{ $product->name }}</h3>
                    <p class="menu-desc">{{ $product->description }}</p>

                    <div class="menu-footer">
                        <span class="price">
                            Rp{{ number_format((float)$product->price, 0, ',', '.') }}
                        </span>

                        <button
                            type="button"
                            class="btn-add"
                            @disabled(!$tenant->is_open)
                            onclick="addToCart(
                                @js($product->name),
                                {{ (int)$product->price }},
                                {{ $tenantId }},
                                {{ $product->id }}
                            )">
                            + Tambah
                        </button>
                    </div>
                </div>
            </div>

        @empty
            <div style="grid-column:1/-1;padding:36px 20px;text-align:center;color:var(--text-muted);">Tenant belum memiliki produk yang aktif dan tersedia.</div>
        @endforelse

    </div>
</main>

<!-- Toast Notification -->
<div class="toast" id="toast">
    <span class="toast-icon">✅</span>
    <span id="toast-message">Item ditambahkan!</span>
</div>

<script>
function addToCart(name, price, tenantId, productId) {
    const key = 'jajanyuk_cart';

    let cart = JSON.parse(localStorage.getItem(key)) || {
        tenantId: null,
        items: []
    };

    if (cart.tenantId !== null && cart.tenantId !== tenantId) {
        if (!confirm('Keranjang berisi pesanan dari tenant lain. Kosongkan keranjang dan tambah dari tenant ini?')) {
            return;
        }
        cart = { tenantId: null, items: [] };
    }

    cart.tenantId = tenantId;

    const existing = cart.items.find(item => Number(item.productId) === productId);

    if (existing) {
        existing.qty++;
    } else {
        cart.items.push({
            productId: productId,
            name: name,
            price: price,
            qty: 1
        });
    }

    localStorage.setItem(key, JSON.stringify(cart));

    showToast(name + ' ditambahkan ke keranjang!');
    updateCartBtn();
}

function showToast(message) {
    const toast = document.getElementById('toast');
    document.getElementById('toast-message').textContent = message;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}

function updateCartBtn() {
    try {
        const cart = JSON.parse(localStorage.getItem('jajanyuk_cart')) || { items: [] };
        const totalItems = cart.items ? cart.items.reduce((sum, item) => sum + item.qty, 0) : 0;
        const cartBtn = document.getElementById('cart-btn');
        if (cartBtn && totalItems > 0) {
            cartBtn.innerHTML = `🛒 Keranjang <span style="background:rgba(255,255,255,0.3);border-radius:50%;width:22px;height:22px;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;margin-left:4px;">${totalItems}</span>`;
        }
    } catch(e) {}
}

updateCartBtn();
</script>

</body>
</html>
