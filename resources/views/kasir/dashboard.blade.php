<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir Tenant {{ $tenantId }} - JajanYuk</title>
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
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            background: var(--brown-dark);
            color: var(--cream);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 248, 238, 0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: var(--orange);
            color: var(--white);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .brand-text h2 {
            font-size: 18px;
            font-weight: 800;
            color: var(--white);
            letter-spacing: -0.3px;
        }

        .brand-text h2 span {
            color: var(--orange);
        }

        .brand-badge {
            font-size: 11px;
            color: rgba(255, 248, 238, 0.6);
            font-weight: 500;
        }

        .tenant-status-pill {
            margin: 16px 20px;
            padding: 10px 14px;
            background: rgba(255, 248, 238, 0.08);
            border-radius: var(--radius-sm);
            border: 1px solid rgba(255, 248, 238, 0.12);
        }

        .tenant-status-pill .label {
            font-size: 11px;
            color: rgba(255, 248, 238, 0.6);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tenant-status-pill .val {
            font-size: 14px;
            font-weight: 700;
            color: var(--cream);
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 2px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #4CAF50;
            display: inline-block;
        }

        .sidebar-menu {
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            color: rgba(255, 248, 238, 0.75);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .menu-link:hover {
            color: var(--white);
            background: rgba(255, 248, 238, 0.08);
        }

        .menu-link.active {
            background: var(--orange);
            color: var(--white);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(217, 119, 54, 0.35);
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 248, 238, 0.1);
        }

        .btn-switch-tenant {
            display: block;
            text-align: center;
            padding: 10px;
            background: rgba(255, 248, 238, 0.08);
            color: var(--cream);
            text-decoration: none;
            border-radius: var(--radius-sm);
            font-size: 12px;
            font-weight: 600;
            border: 1px solid rgba(255, 248, 238, 0.15);
            transition: background 0.2s;
        }

        .btn-switch-tenant:hover {
            background: rgba(255, 248, 238, 0.15);
        }

        /* ===== MAIN WRAPPER ===== */
        .main-wrapper {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .top-navbar {
            background: var(--white);
            padding: 16px 36px;
            border-bottom: 1px solid var(--beige);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--brown-dark);
        }

        .top-title h1 {
            font-size: 20px;
            font-weight: 800;
            color: var(--brown-dark);
        }

        .top-title p {
            font-size: 13px;
            color: var(--text-muted);
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-manage-top {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--orange);
            color: var(--white);
            padding: 10px 18px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(217,119,54,0.25);
            transition: background 0.2s;
        }

        .btn-manage-top:hover {
            background: var(--orange-dark);
        }

        /* Content Area */
        .content-area {
            padding: 32px 36px;
            flex: 1;
            max-width: 1200px;
            width: 100%;
        }

        /* Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            padding: 20px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .stat-icon {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .stat-card p {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: 800;
            color: var(--brown-dark);
            line-height: 1;
        }

        .stat-total .stat-icon { background: var(--cream-soft); color: var(--brown-warm); }
        .stat-waiting .stat-icon { background: #FFF3E0; color: #D97736; }
        .stat-processing .stat-icon { background: #F3E5F5; color: #7B1FA2; }
        .stat-ready .stat-icon { background: #E8F5E9; color: #2E7D32; }
        .stat-completed .stat-icon { background: #E0F2F1; color: #00796B; }

        /* Recent Orders Section */
        .recent-section {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .section-header-box {
            padding: 20px 24px;
            border-bottom: 1px solid var(--beige);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-header-box h2 {
            font-size: 16px;
            font-weight: 700;
            color: var(--brown-dark);
        }

        .btn-link-action {
            font-size: 13px;
            font-weight: 600;
            color: var(--orange);
            text-decoration: none;
        }

        .btn-link-action:hover {
            color: var(--orange-dark);
        }

        .recent-list {
            padding: 8px 24px;
        }

        .recent-item {
            padding: 16px 0;
            border-bottom: 1px solid var(--cream-soft);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .recent-item:last-child {
            border-bottom: none;
        }

        .item-main {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .order-avatar {
            width: 42px;
            height: 42px;
            background: var(--cream-soft);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--brown-warm);
            font-size: 16px;
        }

        .order-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--brown-dark);
        }

        .order-customer {
            font-size: 13px;
            color: var(--text-muted);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-waiting { background: #FFF3E0; color: #D97736; }
        .status-confirmed { background: #E3F2FD; color: #1976D2; }
        .status-processing { background: #F3E5F5; color: #7B1FA2; }
        .status-ready { background: #E8F5E9; color: #2E7D32; }
        .status-completed { background: #E0F2F1; color: #00796B; }
        .status-rejected { background: #FFEBEE; color: #C62828; }

        .empty-recent {
            padding: 48px 20px;
            text-align: center;
            color: var(--text-muted);
            font-size: 14px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1100px) {
            .stats-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 800px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
            .mobile-toggle {
                display: block;
            }
            .top-navbar {
                padding: 16px 20px;
            }
            .content-area {
                padding: 20px;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">🏪</div>
        <div class="brand-text">
            <h2>Jajan<span>Yuk.</span></h2>
            <span class="brand-badge">Panel Kasir Tenant</span>
        </div>
    </div>

    <div class="tenant-status-pill">
        <div class="label">Tenant Aktif</div>
        <div class="val">
            <span class="status-dot"></span>
            Tenant {{ str_pad($tenantId, 2, '0', STR_PAD_LEFT) }}
        </div>
    </div>

    <nav class="sidebar-menu">
        <a href="/kasir/dashboard/{{ $tenantId }}" class="menu-link active">
            <span>📊</span> Dashboard
        </a>
        <a href="/kasir/pesanan/{{ $tenantId }}" class="menu-link">
            <span>📋</span> Kelola Pesanan
        </a>
        <a href="/pelanggan" class="menu-link" target="_blank">
            <span>🛒</span> Halaman Pelanggan
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="/pelanggan" class="btn-switch-tenant">
            ← Kembali ke Beranda
        </a>
    </div>
</aside>

<!-- MAIN WRAPPER -->
<div class="main-wrapper">
    <header class="top-navbar">
        <div style="display:flex;align-items:center;gap:14px;">
            <button class="mobile-toggle" onclick="toggleSidebar()">☰</button>
            <div class="top-title">
                <h1>Dashboard Tenant {{ str_pad($tenantId, 2, '0', STR_PAD_LEFT) }}</h1>
                <p>Pantau pesanan masuk dan kelola status makanan secara real-time.</p>
            </div>
        </div>

        <div class="top-actions">
            <a href="/kasir/pesanan/{{ $tenantId }}" class="btn-manage-top">
                <span>📋</span> Buka Kelola Pesanan
            </a>
        </div>
    </header>

    <main class="content-area">
        <!-- STATS CARDS -->
        <div class="stats-grid">
            <div class="stat-card stat-total">
                <div class="stat-header">
                    <p>Total Pesanan</p>
                    <div class="stat-icon">📦</div>
                </div>
                <div class="number" id="total">0</div>
            </div>

            <div class="stat-card stat-waiting">
                <div class="stat-header">
                    <p>Menunggu</p>
                    <div class="stat-icon">⏳</div>
                </div>
                <div class="number" id="waiting">0</div>
            </div>

            <div class="stat-card stat-processing">
                <div class="stat-header">
                    <p>Diproses</p>
                    <div class="stat-icon">🍳</div>
                </div>
                <div class="number" id="processing">0</div>
            </div>

            <div class="stat-card stat-ready">
                <div class="stat-header">
                    <p>Siap Diambil</p>
                    <div class="stat-icon">🔔</div>
                </div>
                <div class="number" id="ready">0</div>
            </div>

            <div class="stat-card stat-completed">
                <div class="stat-header">
                    <p>Selesai</p>
                    <div class="stat-icon">✅</div>
                </div>
                <div class="number" id="completed">0</div>
            </div>
        </div>

        <!-- RECENT ORDERS SECTION -->
        <div class="recent-section">
            <div class="section-header-box">
                <h2>Pesanan Terbaru Masuk</h2>
                <a href="/kasir/pesanan/{{ $tenantId }}" class="btn-link-action">
                    Lihat Semua Pesanan →
                </a>
            </div>
            <div class="recent-list" id="recent-orders"></div>
        </div>
    </main>
</div>

<script>
    const currentTenantId = {{ $tenantId }};

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
    }

    function getStatusClass(status) {
        switch (status) {
            case 'Menunggu Konfirmasi': return 'status-waiting';
            case 'Pesanan Dikonfirmasi': return 'status-confirmed';
            case 'Pesanan Sedang Disiapkan': return 'status-processing';
            case 'Pesanan Siap Diambil': return 'status-ready';
            case 'Pesanan Selesai': return 'status-completed';
            case 'Pesanan Ditolak': return 'status-rejected';
            default: return 'status-waiting';
        }
    }

    function loadDashboard() {
        const allOrders = JSON.parse(
            localStorage.getItem('jajanyuk_orders') || '[]'
        );

        const orders = allOrders
            .filter(order => Number(order.tenantId) === currentTenantId)
            .sort((a, b) =>
                String(b.createdAt || '').localeCompare(String(a.createdAt || ''))
            );

        document.getElementById('total').textContent = orders.length;

        document.getElementById('waiting').textContent =
            orders.filter(order => order.status === 'Menunggu Konfirmasi').length;

        document.getElementById('processing').textContent =
            orders.filter(order => order.status === 'Pesanan Dikonfirmasi' ||
                order.status === 'Pesanan Sedang Disiapkan').length;

        document.getElementById('ready').textContent =
            orders.filter(order => order.status === 'Pesanan Siap Diambil').length;

        document.getElementById('completed').textContent =
            orders.filter(order => order.status === 'Pesanan Selesai').length;

        const container = document.getElementById('recent-orders');

        if (orders.length === 0) {
            container.innerHTML = '<div class="empty-recent">Belum ada pesanan masuk untuk tenant ini.</div>';
            return;
        }

        container.innerHTML = orders.slice(0, 5).map(order => {
            const status = order.status || 'Menunggu Konfirmasi';
            const statusClass = getStatusClass(status);
            const initial = (order.studentName || 'S').trim().charAt(0).toUpperCase();
            const totalRp = 'Rp' + Number(order.total || 0).toLocaleString('id-ID');

            return `
                <div class="recent-item">
                    <div class="item-main">
                        <div class="order-avatar">${initial}</div>
                        <div>
                            <div class="order-title">${escapeHTML(order.id)} • ${totalRp}</div>
                            <div class="order-customer">${escapeHTML(order.studentName)} (${escapeHTML(order.studentClass || '')} ${escapeHTML(order.classDetail || '')})</div>
                        </div>
                    </div>
                    <div>
                        <span class="status-badge ${statusClass}">● ${escapeHTML(status)}</span>
                    </div>
                </div>
            `;
        }).join('');
    }

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    loadDashboard();
</script>

</body>
</html>
