<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JajanYuk - Pesan Makanan Favoritmu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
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
            --radius-lg: 20px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--cream);
            color: var(--brown-dark);
            line-height: 1.6;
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
            letter-spacing: -0.5px;
        }

        .logo span { color: var(--orange); }

        nav {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        nav a {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            transition: all 0.2s;
        }

        nav a:hover, nav a.active {
            color: var(--orange);
            background: rgba(217,119,54,0.08);
        }

        .nav-cart {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-cart {
            display: flex;
            align-items: center;
            gap: 7px;
            background: var(--cream-soft);
            color: var(--brown-warm);
            border: 1px solid var(--beige);
            padding: 9px 16px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-cart:hover {
            background: var(--beige);
            border-color: var(--brown-warm);
        }

        .btn-profile {
            width: 38px;
            height: 38px;
            background: var(--brown-dark);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.2s;
        }

        .btn-profile:hover { background: var(--brown-warm); }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 8px;
            background: none;
            border: none;
        }

        .menu-toggle span {
            display: block;
            width: 22px;
            height: 2px;
            background: var(--brown-dark);
            border-radius: 2px;
            transition: all 0.3s;
        }

        .mobile-nav {
            display: none;
            background: var(--white);
            border-top: 1px solid var(--beige);
            padding: 10px 7%;
        }

        .mobile-nav.open { display: block; }

        .mobile-nav a {
            display: block;
            padding: 12px 0;
            font-size: 15px;
            font-weight: 500;
            color: var(--brown-dark);
            text-decoration: none;
            border-bottom: 1px solid var(--cream-soft);
        }

        .mobile-nav a:last-child { border-bottom: none; }

        /* ===== HERO SECTION ===== */
        .hero {
            background: linear-gradient(135deg, var(--brown-dark) 0%, var(--brown-warm) 100%);
            padding: 60px 7%;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 300px;
            height: 300px;
            background: rgba(217,119,54,0.15);
            border-radius: 50%;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -80px;
            right: 25%;
            width: 200px;
            height: 200px;
            background: rgba(255,248,238,0.06);
            border-radius: 50%;
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(217,119,54,0.2);
            color: #F4A261;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 18px;
            border: 1px solid rgba(217,119,54,0.3);
        }

        .hero h1 {
            font-size: clamp(28px, 5vw, 46px);
            font-weight: 800;
            color: var(--white);
            margin-bottom: 14px;
            line-height: 1.2;
        }

        .hero h1 span { color: #F4A261; }

        .hero p {
            color: rgba(255,248,238,0.8);
            font-size: 16px;
            margin-bottom: 32px;
            max-width: 500px;
        }

        .hero-search {
            display: flex;
            gap: 10px;
            max-width: 540px;
        }

        .hero-search input {
            flex: 1;
            padding: 14px 20px;
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 50px;
            background: rgba(255,255,255,0.12);
            color: var(--white);
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.2s;
        }

        .hero-search input::placeholder { color: rgba(255,248,238,0.5); }

        .hero-search input:focus {
            border-color: var(--orange);
            background: rgba(255,255,255,0.18);
        }

        .btn-search {
            padding: 14px 24px;
            background: var(--orange);
            color: var(--white);
            border: none;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background 0.2s;
            white-space: nowrap;
        }

        .btn-search:hover { background: var(--orange-dark); }

        .hero-stats {
            display: flex;
            gap: 30px;
            margin-top: 36px;
        }

        .stat {
            color: rgba(255,248,238,0.9);
        }

        .stat-number {
            font-size: 22px;
            font-weight: 700;
            color: var(--white);
            display: block;
        }

        .stat-label {
            font-size: 12px;
            opacity: 0.7;
        }

        /* ===== MAIN CONTENT ===== */
        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 48px 7%;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--brown-dark);
        }

        .section-subtitle {
            font-size: 14px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .see-all {
            font-size: 13px;
            font-weight: 600;
            color: var(--orange);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .see-all:hover { color: var(--orange-dark); }

        /* ===== TENANT CARDS ===== */
        .tenants-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 56px;
        }

        .tenant-card {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            padding: 24px 20px;
            text-decoration: none;
            color: inherit;
            transition: all 0.25s;
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
        }

        .tenant-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--orange), var(--orange-dark));
            opacity: 0;
            transition: opacity 0.25s;
        }

        .tenant-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            border-color: var(--orange);
        }

        .tenant-card:hover::before { opacity: 1; }

        .tenant-icon {
            width: 50px;
            height: 50px;
            background: var(--cream-soft);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            font-size: 22px;
        }

        .tenant-card h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--brown-dark);
            margin-bottom: 6px;
        }

        .tenant-card p {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 14px;
        }

        .tenant-link {
            font-size: 12px;
            font-weight: 600;
            color: var(--orange);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ===== POPULAR MENU ===== */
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
            height: 170px;
            background: linear-gradient(135deg, var(--cream-soft) 0%, var(--beige) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            position: relative;
            overflow: hidden;
        }

        .menu-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--orange);
            color: var(--white);
            font-size: 10px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 50px;
        }

        .menu-info {
            padding: 18px;
        }

        .menu-info h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--brown-dark);
            margin-bottom: 4px;
        }

        .menu-tenant {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 12px;
        }

        .menu-bottom {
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
            padding: 9px 16px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-add:hover { background: var(--orange-dark); }

        /* ===== FOOTER ===== */
        footer {
            background: var(--brown-dark);
            color: rgba(255,248,238,0.6);
            text-align: center;
            padding: 28px;
            font-size: 13px;
        }

        footer strong { color: var(--cream); }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .tenants-grid { grid-template-columns: repeat(2, 1fr); }
            .menus-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            header { padding: 0 5%; }
            nav { display: none; }
            .nav-cart { display: none; }
            .menu-toggle { display: flex; }

            .hero { padding: 44px 5%; }
            .hero-stats { gap: 20px; }

            main { padding: 36px 5%; }

            .tenants-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 480px) {
            .tenants-grid { grid-template-columns: repeat(2, 1fr); }
            .menus-grid { grid-template-columns: 1fr; }
            .hero h1 { font-size: 26px; }
            .hero-search { flex-direction: column; }
            .hero-stats { flex-wrap: wrap; gap: 16px; }
        }
    </style>
</head>

<body>

<header>
    <a href="/pelanggan" class="logo">Jajan<span>Yuk.</span></a>

    <nav>
        <a href="/pelanggan" class="active">Beranda</a>
        <a href="#tenant">Tenant</a>
        <a href="#menu">Menu</a>
        <a href="/pelanggan/pesanan">Pesanan Saya</a>
        <a href="/pelanggan/notifikasi">Notifikasi</a>
    </nav>

    <div class="nav-cart">
        <a href="/pelanggan/keranjang" class="btn-cart">
            🛒 Keranjang
        </a>
        <a href="/pelanggan/profil" class="btn-profile" title="Profil Saya">P</a>
    </div>

    <button class="menu-toggle" onclick="toggleMobileNav()" aria-label="Menu">
        <span></span>
        <span></span>
        <span></span>
    </button>
</header>

<div class="mobile-nav" id="mobileNav">
    <a href="/pelanggan">🏠 Beranda</a>
    <a href="#tenant">🏪 Tenant</a>
    <a href="#menu">🍜 Menu</a>
    <a href="/pelanggan/keranjang">🛒 Keranjang</a>
    <a href="/pelanggan/pesanan">📋 Pesanan Saya</a>
    <a href="/pelanggan/notifikasi">🔔 Notifikasi</a>
    <a href="/pelanggan/profil">👤 Profil</a>
</div>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-badge">🍽️ Sistem Kantin Sekolah Digital</div>
        <h1>Pesan Makanan<br><span>Tanpa Antre!</span></h1>
        <p>Temukan makanan dan minuman favoritmu dari 4 tenant terbaik kantin sekolah. Cepat, mudah, dan praktis.</p>

        <form class="hero-search" action="/pelanggan/cari" method="GET">
            <input
                type="search"
                name="q"
                placeholder="Cari nasi goreng, mie ayam, es teh..."
            >
            <button type="submit" class="btn-search">🔍 Cari Menu</button>
        </form>

        <div class="hero-stats">
            <div class="stat">
                <span class="stat-number">4</span>
                <span class="stat-label">Tenant Aktif</span>
            </div>
            <div class="stat">
                <span class="stat-number">20+</span>
                <span class="stat-label">Menu Tersedia</span>
            </div>
            <div class="stat">
                <span class="stat-number">Cepat</span>
                <span class="stat-label">Proses Pesanan</span>
            </div>
        </div>
    </div>
</section>

<main>
    <!-- TENANT SECTION -->
    <section id="tenant" style="margin-bottom: 56px;">
        <div class="section-header">
            <div>
                <h2 class="section-title">Tenant Kantin</h2>
                <p class="section-subtitle">Pilih tenant favoritmu dan jelajahi menunya</p>
            </div>
        </div>

        <div class="tenants-grid">
            @foreach ([
                ['🍛', 'Nasi & Lauk', 'Menu nasi lengkap dan lezat'],
                ['🍜', 'Mie & Bakso', 'Mie dan bakso hangat segar'],
                ['🥤', 'Minuman Segar', 'Berbagai minuman dingin & hangat'],
                ['🍗', 'Ayam & Gorengan', 'Ayam geprek & aneka gorengan'],
            ] as $i => $tenant)
                @php $id = $i + 1; @endphp
                <a href="{{ url('/pelanggan/tenant/' . $id) }}" class="tenant-card">
                    <div class="tenant-icon">{{ $tenant[0] }}</div>
                    <h3>Tenant {{ str_pad($id, 2, '0', STR_PAD_LEFT) }}</h3>
                    <p>{{ $tenant[2] }}</p>
                    <span class="tenant-link">Lihat menu →</span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- POPULAR MENU SECTION -->
    <section id="menu">
        <div class="section-header">
            <div>
                <h2 class="section-title">Menu Populer</h2>
                <p class="section-subtitle">Menu favorit yang paling banyak dipesan</p>
            </div>
            <a href="/pelanggan/cari" class="see-all">Lihat Semua →</a>
        </div>

        <div class="menus-grid">
            @foreach ([
                ['🍳', 'Nasi Goreng', 15000, 'Tenant 01', 'Terlaris'],
                ['🍜', 'Mie Ayam', 12000, 'Tenant 02', null],
                ['🍗', 'Ayam Geprek', 15000, 'Tenant 04', 'Favorit'],
            ] as $menu)
                <div class="menu-card">
                    <div class="menu-image">
                        <span style="font-size:52px;">{{ $menu[0] }}</span>
                        @if($menu[4])
                            <span class="menu-badge">{{ $menu[4] }}</span>
                        @endif
                    </div>

                    <div class="menu-info">
                        <h3>{{ $menu[1] }}</h3>
                        <p class="menu-tenant">{{ $menu[3] }}</p>

                        <div class="menu-bottom">
                            <span class="price">Rp{{ number_format($menu[2], 0, ',', '.') }}</span>
                            <button class="btn-add" type="button" onclick="quickAdd('{{ addslashes($menu[1]) }}', {{ $menu[2] }})">
                                + Tambah
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</main>

<footer>
    © 2026 <strong>JajanYuk</strong>. Sistem Pemesanan Kantin Sekolah Digital.
</footer>

<script>
    // Mobile nav toggle
    function toggleMobileNav() {
        document.getElementById('mobileNav').classList.toggle('open');
    }

    // Close mobile nav on outside click
    document.addEventListener('click', function(e) {
        const nav = document.getElementById('mobileNav');
        const toggle = document.querySelector('.menu-toggle');
        if (!nav.contains(e.target) && !toggle.contains(e.target)) {
            nav.classList.remove('open');
        }
    });

    // Quick add from homepage - redirect to tenant page
    function quickAdd(name, price) {
        // Redirect ke halaman tenant terkait untuk add to cart
        window.location.href = '/pelanggan/tenant/1';
    }

    // Update cart badge
    function updateCartBadge() {
        try {
            const cart = JSON.parse(localStorage.getItem('jajanyuk_cart')) || { items: [] };
            const totalItems = cart.items ? cart.items.reduce((sum, item) => sum + item.qty, 0) : 0;
            const cartBtn = document.querySelector('.btn-cart');
            if (cartBtn && totalItems > 0) {
                cartBtn.innerHTML = `🛒 Keranjang <span style="background:var(--orange);color:white;border-radius:50%;width:20px;height:20px;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;margin-left:4px;">${totalItems}</span>`;
            }
        } catch(e) {}
    }

    updateCartBadge();
</script>

</body>
</html>
