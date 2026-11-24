<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - JajanYuk</title>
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

        /* ===== PAGE HEADER ===== */
        .page-header {
            background: var(--white);
            border-bottom: 1px solid var(--beige);
            padding: 24px 7%;
        }

        .page-header-inner {
            max-width: 1100px;
            margin: 0 auto;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 800;
            color: var(--brown-dark);
        }

        .page-header p {
            font-size: 14px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* ===== CONTENT ===== */
        main {
            max-width: 1100px;
            margin: 32px auto;
            padding: 0 7%;
        }

        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
            align-items: start;
        }

        /* ===== CART ITEMS ===== */
        .cart-panel {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .cart-panel-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--beige);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cart-panel-header h2 {
            font-size: 16px;
            font-weight: 700;
            color: var(--brown-dark);
        }

        .tenant-badge {
            font-size: 12px;
            font-weight: 600;
            color: var(--brown-warm);
            background: var(--cream-soft);
            padding: 4px 12px;
            border-radius: 50px;
            border: 1px solid var(--beige);
        }

        .cart-item {
            padding: 20px 24px;
            border-bottom: 1px solid var(--cream-soft);
            display: flex;
            align-items: center;
            gap: 16px;
            transition: background 0.15s;
        }

        .cart-item:hover { background: rgba(245,232,213,0.3); }
        .cart-item:last-child { border-bottom: none; }

        .item-emoji {
            width: 52px;
            height: 52px;
            background: var(--cream-soft);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .item-info {
            flex: 1;
        }

        .item-info h3 {
            font-size: 15px;
            font-weight: 600;
            color: var(--brown-dark);
            margin-bottom: 4px;
        }

        .item-price {
            font-size: 13px;
            color: var(--text-muted);
        }

        .item-subtotal {
            font-size: 14px;
            font-weight: 700;
            color: var(--orange);
        }

        .item-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            border: 1px solid var(--beige);
            background: var(--white);
            color: var(--brown-dark);
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s;
            font-family: 'Inter', sans-serif;
        }

        .qty-btn:hover {
            background: var(--cream-soft);
            border-color: var(--brown-warm);
        }

        .qty-display {
            width: 32px;
            text-align: center;
            font-weight: 700;
            font-size: 15px;
        }

        .btn-remove {
            border: none;
            background: none;
            color: #cc4a4a;
            cursor: pointer;
            font-size: 18px;
            padding: 6px;
            border-radius: var(--radius-sm);
            transition: background 0.15s;
            display: flex;
            align-items: center;
        }

        .btn-remove:hover { background: rgba(204,74,74,0.1); }

        /* ===== SUMMARY PANEL ===== */
        .summary-panel {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 90px;
        }

        .summary-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--beige);
        }

        .summary-header h2 {
            font-size: 16px;
            font-weight: 700;
            color: var(--brown-dark);
        }

        .summary-body {
            padding: 20px 24px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            font-size: 14px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--cream-soft);
        }

        .summary-row:last-of-type { border-bottom: none; }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0 20px;
            border-top: 2px solid var(--beige);
            margin-top: 8px;
        }

        .summary-total span:first-child {
            font-size: 15px;
            font-weight: 700;
            color: var(--brown-dark);
        }

        .total-amount {
            font-size: 22px;
            font-weight: 800;
            color: var(--orange);
        }

        .btn-checkout {
            display: block;
            width: 100%;
            padding: 15px;
            background: var(--orange);
            color: var(--white);
            border: none;
            border-radius: var(--radius-sm);
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background 0.2s;
            text-align: center;
        }

        .btn-checkout:hover { background: var(--orange-dark); }

        .checkout-note {
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 12px;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 64px 20px;
        }

        .empty-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .empty-state h2 {
            font-size: 22px;
            font-weight: 700;
            color: var(--brown-dark);
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 15px;
            color: var(--text-muted);
            margin-bottom: 28px;
        }

        .btn-primary {
            display: inline-block;
            padding: 14px 28px;
            background: var(--orange);
            color: var(--white);
            text-decoration: none;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-primary:hover { background: var(--orange-dark); }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            header { padding: 0 5%; }
            .page-header { padding: 20px 5%; }
            main { padding: 24px 5%; }
            .cart-layout { grid-template-columns: 1fr; }
            .summary-panel { position: static; }
        }

        @media (max-width: 480px) {
            .cart-item { flex-wrap: wrap; gap: 12px; }
        }
    </style>
</head>

<body>

<header>
    <a href="/pelanggan" class="logo">Jajan<span>Yuk.</span></a>
    <a href="/pelanggan" class="btn-back">← Kembali ke Beranda</a>
</header>

<div class="page-header">
    <div class="page-header-inner">
        <h1>🛒 Keranjang Belanja</h1>
        <p>Periksa pesananmu sebelum checkout</p>
    </div>
</div>

<main>
    <div id="cart-content"></div>
</main>

<script>
    const CART_KEY = 'jajanyuk_cart';

    const emojiMap = {
        'Nasi Goreng': '🍳',
        'Mie Ayam': '🍜',
        'Ayam Geprek': '🍗',
        'Nasi Ayam': '🍚',
        'Es Teh': '🧊',
        'Jus Jeruk': '🍊',
    };

    function getCart() {
        return JSON.parse(localStorage.getItem(CART_KEY)) || {
            tenantId: null,
            items: []
        };
    }

    function saveCart(cart) {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
        renderCart();
    }

    function formatRupiah(number) {
        return 'Rp' + number.toLocaleString('id-ID');
    }

    function getEmoji(name) {
        return emojiMap[name] || '🍽️';
    }

    function renderCart() {
        const cart = getCart();
        const container = document.getElementById('cart-content');

        if (!cart.items || !cart.items.length) {
            container.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">🛒</div>
                    <h2>Keranjang Masih Kosong</h2>
                    <p>Yuk, pilih makanan favoritmu dari tenant kantin!</p>
                    <a href="/pelanggan" class="btn-primary">Jelajahi Menu</a>
                </div>
            `;
            return;
        }

        const subtotal = cart.items.reduce(
            (sum, item) => sum + item.price * item.qty, 0
        );

        const totalQty = cart.items.reduce((sum, item) => sum + item.qty, 0);

        container.innerHTML = `
            <div class="cart-layout">
                <div class="cart-panel">
                    <div class="cart-panel-header">
                        <h2>Item Pesanan</h2>
                        <span class="tenant-badge">Tenant ${String(cart.tenantId).padStart(2, '0')}</span>
                    </div>

                    ${cart.items.map((item, index) => `
                        <div class="cart-item">
                            <div class="item-emoji">${getEmoji(escapeHTML(item.name))}</div>

                            <div class="item-info">
                                <h3>${escapeHTML(item.name)}</h3>
                                <p class="item-price">${formatRupiah(item.price)} / item</p>
                            </div>

                            <div style="text-align:right; min-width:80px;">
                                <div class="item-subtotal">${formatRupiah(item.price * item.qty)}</div>
                            </div>

                            <div class="item-controls">
                                <button class="qty-btn" onclick="changeQty(${index}, -1)">−</button>
                                <span class="qty-display">${item.qty}</span>
                                <button class="qty-btn" onclick="changeQty(${index}, 1)">+</button>
                            </div>

                            <button class="btn-remove" onclick="removeItem(${index})" title="Hapus item">
                                🗑️
                            </button>
                        </div>
                    `).join('')}
                </div>

                <aside class="summary-panel">
                    <div class="summary-header">
                        <h2>Ringkasan Pesanan</h2>
                    </div>
                    <div class="summary-body">
                        <div class="summary-row">
                            <span>Total item</span>
                            <span>${totalQty} item</span>
                        </div>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>${formatRupiah(subtotal)}</span>
                        </div>

                        <div class="summary-total">
                            <span>Total Pembayaran</span>
                            <span class="total-amount">${formatRupiah(subtotal)}</span>
                        </div>

                        <button class="btn-checkout" onclick="checkoutNotice()">
                            Lanjut ke Checkout →
                        </button>

                        <p class="checkout-note">Pesanan akan dikirim ke kasir tenant terpilih</p>
                    </div>
                </aside>
            </div>
        `;
    }

    function escapeHTML(value) {
        const element = document.createElement('div');
        element.textContent = value;
        return element.innerHTML;
    }

    function changeQty(index, amount) {
        const cart = getCart();

        if (!cart.items[index]) return;

        cart.items[index].qty += amount;

        if (cart.items[index].qty <= 0) {
            cart.items.splice(index, 1);
        }

        if (!cart.items.length) cart.tenantId = null;

        saveCart(cart);
    }

    function removeItem(index) {
        const cart = getCart();
        cart.items.splice(index, 1);

        if (!cart.items.length) cart.tenantId = null;

        saveCart(cart);
    }

    function checkoutNotice() {
        window.location.href = "{{ url('/pelanggan/checkout') }}";
    }

    renderCart();
</script>

</body>
</html>
