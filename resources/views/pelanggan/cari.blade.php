<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Menu - JajanYuk</title>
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

        main {
            max-width: 1100px;
            margin: 32px auto;
            padding: 0 7%;
        }

        .search-container {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            padding: 20px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 24px;
        }

        .search-box {
            display: flex;
            gap: 12px;
        }

        .search-input-wrap {
            flex: 1;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 14px 20px 14px 44px;
            border: 1.5px solid var(--beige);
            border-radius: var(--radius-sm);
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            color: var(--brown-dark);
            background: var(--cream);
            outline: none;
            transition: all 0.2s;
        }

        .search-box input:focus {
            border-color: var(--orange);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(217,119,54,0.12);
        }

        .search-box input::placeholder {
            color: var(--text-muted);
        }

        .search-icon-inside {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: var(--text-muted);
        }

        .search-box button {
            padding: 0 28px;
            background: var(--orange);
            color: var(--white);
            border: none;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background 0.2s;
            white-space: nowrap;
        }

        .search-box button:hover {
            background: var(--orange-dark);
        }

        .result-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .result-info {
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
        }

        .result-info strong {
            color: var(--brown-dark);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .menu-card {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
        }

        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .menu-card-img {
            height: 140px;
            background: linear-gradient(135deg, var(--cream-soft) 0%, var(--beige) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            position: relative;
        }

        .tenant-badge-tag {
            position: absolute;
            top: 10px;
            left: 10px;
            background: var(--brown-dark);
            color: var(--cream);
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 50px;
        }

        .menu-card-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .menu-card h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--brown-dark);
            margin-bottom: 6px;
        }

        .tenant-name {
            color: var(--text-muted);
            font-size: 13px;
            margin-bottom: 14px;
        }

        .price-row {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 12px;
            border-top: 1px solid var(--cream-soft);
        }

        .price {
            font-size: 17px;
            font-weight: 700;
            color: var(--orange);
        }

        .menu-card a {
            display: inline-block;
            text-align: center;
            background: var(--cream-soft);
            color: var(--brown-warm);
            border: 1px solid var(--beige);
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .menu-card a:hover {
            background: var(--orange);
            color: var(--white);
            border-color: var(--orange);
        }

        .empty-result {
            background: var(--white);
            border: 1px solid var(--beige);
            padding: 60px 20px;
            border-radius: var(--radius-md);
            text-align: center;
            box-shadow: var(--shadow-sm);
        }

        .empty-result-icon {
            font-size: 56px;
            margin-bottom: 16px;
        }

        .empty-result h3 {
            font-size: 20px;
            font-weight: 700;
            color: var(--brown-dark);
            margin-bottom: 8px;
        }

        .empty-result p {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 20px;
        }

        .btn-reset {
            display: inline-block;
            padding: 10px 20px;
            background: var(--orange);
            color: var(--white);
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        @media(max-width: 900px) {
            .menu-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 768px) {
            header { padding: 0 5%; }
            .page-header { padding: 20px 5%; }
            main { padding: 24px 5%; }
        }

        @media(max-width: 540px) {
            .menu-grid { grid-template-columns: 1fr; }
            .search-box { flex-direction: column; }
            .search-box button { padding: 14px; }
        }
    </style>
</head>

<body>

<header>
    <a href="/pelanggan" class="logo">Jajan<span>Yuk.</span></a>
    <a href="/pelanggan" class="btn-back">← Beranda</a>
</header>

<div class="page-header">
    <div class="page-header-inner">
        <h1>🔍 Pencarian Menu</h1>
        <p>Temukan makanan dan minuman lezat dari seluruh tenant kantin sekolah.</p>
    </div>
</div>

<main>
    <div class="search-container">
        <form class="search-box" action="/pelanggan/cari" method="GET">
            <div class="search-input-wrap">
                <span class="search-icon-inside">🔍</span>
                <input
                    type="search"
                    name="q"
                    id="search-input"
                    placeholder="Ketik nama produk yang ingin dicari..."
                    value="{{ request('q') }}"
                >
            </div>
            <button type="submit">Cari Menu</button>
        </form>
    </div>

    <div class="result-bar">
        <p class="result-info">{{ $products->total() }} produk ditemukan{{ $keyword !== '' ? ' untuk “'.$keyword.'”' : '' }}</p>
    </div>

    <div class="menu-grid">
        @forelse($products as $product)
            <article class="menu-card">
                <div class="menu-card-img">
                    @if($product->photo_path)
                        <img src="{{ asset('storage/'.$product->photo_path) }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover">
                    @else
                        <span>🍽️</span>
                    @endif
                    <span class="tenant-badge-tag">{{ $product->tenant->name }}</span>
                </div>
                <div class="menu-card-body">
                    <h3>{{ $product->name }}</h3>
                    <p class="tenant-name">{{ $product->description ?: $product->tenant->name }}</p>
                    <div class="price-row">
                        <span class="price">Rp{{ number_format((float)$product->price, 0, ',', '.') }}</span>
                        <a href="{{ url('/pelanggan/tenant/'.$product->tenant_id) }}">Pesan menu →</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-result" style="grid-column:1/-1;">
                <div class="empty-result-icon">🍽️</div>
                <h3>Produk tidak ditemukan</h3>
                <p>{{ $keyword !== '' ? 'Tidak ada produk aktif yang cocok dengan pencarian ini.' : 'Belum ada produk aktif yang tersedia.' }}</p>
                <a href="/pelanggan/cari" class="btn-reset">Lihat semua produk</a>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</main>

</body>
</html>
