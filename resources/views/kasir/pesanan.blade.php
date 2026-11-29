<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Pesanan Tenant {{ $tenantId }} - JajanYuk</title>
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

        .refresh-btn {
            background: var(--cream-soft);
            color: var(--brown-warm);
            border: 1px solid var(--beige);
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .refresh-btn:hover {
            background: var(--beige);
        }

        /* Content Area */
        .content-area {
            padding: 32px 36px;
            flex: 1;
            max-width: 1200px;
            width: 100%;
        }

        /* Filter Tab Bar */
        .filter-bar {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
            overflow-x: auto;
            padding-bottom: 4px;
        }

        .filter-btn {
            background: var(--white);
            border: 1px solid var(--beige);
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            color: var(--brown-warm);
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .filter-btn:hover {
            border-color: var(--orange);
            color: var(--orange);
        }

        .filter-btn.active {
            background: var(--orange);
            color: var(--white);
            border-color: var(--orange);
        }

        /* Order Cards */
        .order-card {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-sm);
            transition: box-shadow 0.2s;
        }

        .order-card:hover {
            box-shadow: var(--shadow-md);
        }

        .order-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--cream-soft);
        }

        .order-id-meta {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .order-id-meta h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--brown-dark);
        }

        .order-timestamp {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-waiting { background: #FFF3E0; color: #D97736; border: 1px solid #FFE0B2; }
        .status-confirmed { background: #E3F2FD; color: #1976D2; border: 1px solid #BBDEFB; }
        .status-processing { background: #F3E5F5; color: #7B1FA2; border: 1px solid #E1BEE7; }
        .status-ready { background: #E8F5E9; color: #2E7D32; border: 1px solid #C8E6C9; }
        .status-completed { background: #E0F2F1; color: #00796B; border: 1px solid #B2DFDB; }
        .status-rejected { background: #FFEBEE; color: #C62828; border: 1px solid #FFCDD2; }

        .order-details-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid var(--cream-soft);
            font-size: 13px;
        }

        .detail-item .detail-label {
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .detail-item .detail-val {
            font-weight: 700;
            color: var(--brown-dark);
        }

        .order-note {
            padding: 10px 14px;
            background: rgba(245,232,213,0.4);
            border-left: 3px solid var(--orange);
            border-radius: var(--radius-sm);
            font-size: 13px;
            margin: 14px 0;
            color: var(--brown-warm);
        }

        .menu-items-table {
            margin: 16px 0;
            width: 100%;
        }

        .menu-items-table-header {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .menu-item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            border-bottom: 1px dashed var(--cream-soft);
            font-size: 14px;
        }

        .menu-item-row:last-child {
            border-bottom: none;
        }

        .item-row-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .item-row-qty {
            background: var(--cream-soft);
            color: var(--brown-warm);
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 700;
        }

        .order-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
            border-top: 1.5px solid var(--beige);
            margin-top: 12px;
        }

        .total-price-text {
            font-size: 18px;
            font-weight: 800;
            color: var(--orange);
        }

        /* Action Buttons Toolbar */
        .actions-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding-top: 14px;
            border-top: 1px solid var(--cream-soft);
        }

        .btn-action {
            border: none;
            padding: 9px 15px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-action:hover {
            transform: translateY(-1px);
        }

        .btn-confirm {
            background: #E3F2FD;
            color: #1976D2;
            border: 1px solid #BBDEFB;
        }
        .btn-confirm:hover { background: #1976D2; color: #fff; }

        .btn-prepare {
            background: #FFF3E0;
            color: #D97736;
            border: 1px solid #FFE0B2;
        }
        .btn-prepare:hover { background: #D97736; color: #fff; }

        .btn-ready {
            background: #E8F5E9;
            color: #2E7D32;
            border: 1px solid #C8E6C9;
        }
        .btn-ready:hover { background: #2E7D32; color: #fff; }

        .btn-complete {
            background: #493323;
            color: #FFF8EE;
            border: 1px solid #493323;
        }
        .btn-complete:hover { background: #79543A; }

        .btn-reject {
            background: #FFEBEE;
            color: #C62828;
            border: 1px solid #FFCDD2;
            margin-left: auto;
        }
        .btn-reject:hover { background: #C62828; color: #fff; }

        .empty-orders {
            background: var(--white);
            border: 1px solid var(--beige);
            padding: 60px 20px;
            text-align: center;
            border-radius: var(--radius-md);
            color: var(--text-muted);
            box-shadow: var(--shadow-sm);
        }

        .empty-orders-icon {
            font-size: 56px;
            margin-bottom: 16px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            .order-details-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 800px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .mobile-toggle { display: block; }
            .top-navbar { padding: 16px 20px; }
            .content-area { padding: 20px; }
        }

        @media (max-width: 540px) {
            .order-details-grid { grid-template-columns: 1fr; }
            .btn-reject { margin-left: 0; width: 100%; justify-content: center; }
            .actions-toolbar { flex-direction: column; }
            .btn-action { width: 100%; justify-content: center; }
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
        <a href="/kasir/dashboard/{{ $tenantId }}" class="menu-link">
            <span>📊</span> Dashboard
        </a>
        <a href="/kasir/pesanan/{{ $tenantId }}" class="menu-link active">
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
                <h1>Kelola Pesanan Masuk</h1>
                <p>Ubah status pesanan pelanggan secara langsung dan terkoordinasi.</p>
            </div>
        </div>

        <button class="refresh-btn" onclick="loadOrders()">
            <span>🔄</span> Refresh Data
        </button>
    </header>

    <main class="content-area">
        <!-- FILTER TABS -->
        <div class="filter-bar">
            <button class="filter-btn active" onclick="setFilter('all', this)">Semua Pesanan</button>
            <button class="filter-btn" onclick="setFilter('Menunggu Konfirmasi', this)">⏳ Menunggu</button>
            <button class="filter-btn" onclick="setFilter('Pesanan Dikonfirmasi', this)">👍 Dikonfirmasi</button>
            <button class="filter-btn" onclick="setFilter('Pesanan Sedang Disiapkan', this)">🍳 Disiapkan</button>
            <button class="filter-btn" onclick="setFilter('Pesanan Siap Diambil', this)">🔔 Siap Diambil</button>
            <button class="filter-btn" onclick="setFilter('Pesanan Selesai', this)">✅ Selesai</button>
        </div>

        <div id="orders"></div>
    </main>
</div>

<script>
    const currentTenantId = {{ $tenantId }};
    let serverOrders = @json($orders);
    let currentFilter = 'all';

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
    }

    function setFilter(filter, btn) {
        currentFilter = filter;
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        loadOrders();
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

    function loadOrders() {
        const allOrders = serverOrders;
        let orders = allOrders.filter(order =>
            Number(order.tenantId) === currentTenantId
        );

        if (currentFilter !== 'all') {
            orders = orders.filter(order => order.status === currentFilter);
        }

        const container = document.getElementById('orders');

        if (orders.length === 0) {
            container.innerHTML = `
                <div class="empty-orders">
                    <div class="empty-orders-icon">📭</div>
                    <h3>Belum Ada Pesanan Masuk</h3>
                    <p>Pesanan yang dibuat oleh pelanggan untuk Tenant ${String(currentTenantId).padStart(2, '0')} akan tampil di sini.</p>
                </div>
            `;
            return;
        }

        container.innerHTML = orders.map((order, index) => {
            const status = order.status || 'Menunggu Konfirmasi';
            const statusClass = getStatusClass(status);
            const date = order.createdAt ? new Date(order.createdAt) : null;
            const timeStr = date && !isNaN(date.getTime())
                ? date.toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' })
                : '-';

            return `
                <div class="order-card">
                    <div class="order-card-header">
                        <div>
                            <div class="order-id-meta">
                                <h3>${escapeHTML(order.id)}</h3>
                            </div>
                            <div class="order-timestamp">🕒 ${timeStr}</div>
                        </div>
                        <span class="status-badge ${statusClass}">● ${escapeHTML(status)}</span>
                    </div>

                    <div class="order-details-grid">
                        <div class="detail-item">
                            <div class="detail-label">Pelanggan</div>
                            <div class="detail-val">${escapeHTML(order.studentName)}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Kelas / Jurusan</div>
                            <div class="detail-val">${escapeHTML(order.studentClass)} - ${escapeHTML(order.classDetail)}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Metode Pemesanan</div>
                            <div class="detail-val">
                                ${order.orderMethod === 'kelas' ? '🏫 Pesan dari kelas' : '🏪 Ambil di kantin'}
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Total Pembayaran</div>
                            <div class="detail-val" style="color:var(--orange);">
                                Rp${Number(order.total).toLocaleString('id-ID')}
                            </div>
                        </div>
                    </div>

                    ${order.note ? `
                        <div class="order-note">
                            <strong>Catatan:</strong> ${escapeHTML(order.note)}
                        </div>
                    ` : ''}

                    <div class="menu-items-table">
                        <div class="menu-items-table-header">Daftar Menu Dipesan</div>
                        ${order.items.map(item => `
                            <div class="menu-item-row">
                                <div class="item-row-left">
                                    <span class="item-row-qty">${Number(item.qty)}x</span>
                                    <span>${escapeHTML(item.name)}</span>
                                </div>
                                <strong style="font-size:13px;">Rp${Number(item.price * item.qty).toLocaleString('id-ID')}</strong>
                            </div>
                        `).join('')}
                    </div>

                    <div class="actions-toolbar">
                        <button class="btn-action btn-confirm" onclick="updateStatus(${index}, 'Pesanan Dikonfirmasi')">
                            👍 Konfirmasi
                        </button>

                        <button class="btn-action btn-prepare" onclick="updateStatus(${index}, 'Pesanan Sedang Disiapkan')">
                            🍳 Siapkan
                        </button>

                        <button class="btn-action btn-ready" onclick="updateStatus(${index}, 'Pesanan Siap Diambil')">
                            🔔 Siap Diambil
                        </button>

                        <button class="btn-action btn-complete" onclick="updateStatus(${index}, 'Pesanan Selesai')">
                            ✅ Selesaikan
                        </button>

                        <button class="btn-action btn-reject" onclick="updateStatus(${index}, 'Pesanan Ditolak')">
                            ❌ Tolak
                        </button>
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

    async function updateStatus(index, status) {
        const allOrders = serverOrders;
        let filteredOrders = allOrders.filter(order =>
            Number(order.tenantId) === currentTenantId
        );

        if (currentFilter !== 'all') {
            filteredOrders = filteredOrders.filter(order => order.status === currentFilter);
        }

        const selectedOrder = filteredOrders[index];
        if (!selectedOrder) return;

        try {
            const response = await fetch(`/kasir/pesanan/${currentTenantId}/${selectedOrder.databaseId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ status })
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Status pesanan gagal diperbarui.');
            selectedOrder.status = result.status;
            loadOrders();
        } catch (error) {
            alert(error.message || 'Status pesanan gagal diperbarui.');
        }
    }

    loadOrders();
</script>

</body>
</html>
