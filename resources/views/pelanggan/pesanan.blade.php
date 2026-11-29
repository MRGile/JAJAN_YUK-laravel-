<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - JajanYuk</title>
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
            max-width: 900px;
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
            max-width: 900px;
            margin: 32px auto;
            padding: 0 7%;
        }

        .order-card {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .order-card:hover {
            box-shadow: var(--shadow-md);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 14px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--beige);
        }

        .order-id-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .order-id {
            font-size: 16px;
            font-weight: 800;
            color: var(--brown-dark);
            letter-spacing: -0.3px;
        }

        .tenant-pill {
            background: var(--cream-soft);
            color: var(--brown-warm);
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid var(--beige);
        }

        .order-date {
            color: var(--text-muted);
            font-size: 12px;
            margin-top: 4px;
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-waiting {
            background: #FFF3E0;
            color: #D97736;
            border: 1px solid #FFE0B2;
        }

        .status-confirmed {
            background: #E3F2FD;
            color: #1976D2;
            border: 1px solid #BBDEFB;
        }

        .status-processing {
            background: #F3E5F5;
            color: #7B1FA2;
            border: 1px solid #E1BEE7;
        }

        .status-ready {
            background: #E8F5E9;
            color: #2E7D32;
            border: 1px solid #C8E6C9;
        }

        .status-completed {
            background: #E0F2F1;
            color: #00796B;
            border: 1px solid #B2DFDB;
        }

        .status-rejected {
            background: #FFEBEE;
            color: #C62828;
            border: 1px solid #FFCDD2;
        }

        /* Timeline Step Tracker */
        .order-timeline {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 22px 0 16px;
            padding: 0 10px;
        }

        .order-timeline::before {
            content: '';
            position: absolute;
            top: 14px;
            left: 24px;
            right: 24px;
            height: 2px;
            background: var(--cream-soft);
            z-index: 1;
        }

        .timeline-step {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }

        .step-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--white);
            border: 2px solid var(--beige);
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 6px;
            font-size: 11px;
            font-weight: 700;
            transition: all 0.3s;
        }

        .timeline-step.active .step-icon {
            background: var(--orange);
            border-color: var(--orange);
            color: var(--white);
            box-shadow: 0 0 0 4px rgba(217,119,54,0.18);
        }

        .timeline-step.completed .step-icon {
            background: var(--brown-warm);
            border-color: var(--brown-warm);
            color: var(--white);
        }

        .step-label {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .timeline-step.active .step-label {
            color: var(--orange-dark);
            font-weight: 700;
        }

        /* Order Info Grid */
        .order-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            background: var(--cream);
            border-radius: var(--radius-sm);
            padding: 16px;
            margin: 18px 0;
            border: 1px solid var(--beige);
        }

        .info-col .info-label {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 2px;
        }

        .info-col strong {
            font-size: 13px;
            color: var(--brown-dark);
        }

        /* Order Items */
        .order-items {
            padding-top: 10px;
        }

        .order-items-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--brown-dark);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px dashed var(--beige);
            font-size: 14px;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item-name {
            color: var(--brown-dark);
            font-weight: 500;
        }

        .item-qty-tag {
            background: var(--cream-soft);
            color: var(--brown-warm);
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 6px;
        }

        .item-total-price {
            font-weight: 600;
            color: var(--brown-dark);
        }

        .order-note-box {
            margin-top: 14px;
            padding: 10px 14px;
            background: rgba(245,232,213,0.5);
            border-radius: var(--radius-sm);
            font-size: 13px;
            color: var(--brown-warm);
            border-left: 3px solid var(--orange);
        }

        .order-total-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 2px solid var(--beige);
            padding-top: 16px;
            margin-top: 16px;
        }

        .order-total-label {
            font-size: 14px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .order-total-value {
            font-size: 20px;
            font-weight: 800;
            color: var(--orange);
        }

        /* Empty State */
        .empty-state {
            background: var(--white);
            border: 1px solid var(--beige);
            padding: 60px 20px;
            text-align: center;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
        }

        .empty-icon {
            font-size: 56px;
            margin-bottom: 16px;
        }

        .empty-state h2 {
            font-size: 22px;
            font-weight: 700;
            color: var(--brown-dark);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 24px;
        }

        .btn-order-now {
            display: inline-block;
            background: var(--orange);
            color: var(--white);
            padding: 13px 28px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-order-now:hover {
            background: var(--orange-dark);
        }

        @media(max-width: 700px) {
            header { padding: 0 5%; }
            .page-header { padding: 20px 5%; }
            main { padding: 24px 5%; }
            .order-info { grid-template-columns: 1fr 1fr; }
            .order-timeline { display: none; }
        }

        @media(max-width: 480px) {
            .order-info { grid-template-columns: 1fr; }
            .order-header { flex-direction: column; }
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
        <h1>📋 Pesanan Saya</h1>
        <p>Pantau riwayat dan status proses makananmu secara realtime.</p>
    </div>
</div>

<main>
    <div id="order-list"></div>
</main>

<script>
    const ORDER_KEY = 'jajanyuk_orders';

    const formatRupiah = value =>
        'Rp' + Number(value).toLocaleString('id-ID');

    const escapeHTML = value => {
        const element = document.createElement('div');
        element.textContent = String(value ?? '');
        return element.innerHTML;
    };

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

    function getTimelineHTML(status) {
        if (status === 'Pesanan Ditolak') {
            return `
                <div style="background:#FFEBEE;color:#C62828;border-radius:8px;padding:10px 14px;font-size:13px;font-weight:600;margin:16px 0;display:flex;align-items:center;gap:8px;">
                    <span>❌</span> Pesanan ini telah ditolak oleh kasir.
                </div>
            `;
        }

        const steps = [
            { id: 1, label: 'Menunggu', match: ['Menunggu Konfirmasi'] },
            { id: 2, label: 'Dikonfirmasi', match: ['Pesanan Dikonfirmasi'] },
            { id: 3, label: 'Disiapkan', match: ['Pesanan Sedang Disiapkan'] },
            { id: 4, label: 'Siap Diambil', match: ['Pesanan Siap Diambil'] },
            { id: 5, label: 'Selesai', match: ['Pesanan Selesai'] }
        ];

        let activeStepIndex = 1;
        if (status === 'Pesanan Dikonfirmasi') activeStepIndex = 2;
        else if (status === 'Pesanan Sedang Disiapkan') activeStepIndex = 3;
        else if (status === 'Pesanan Siap Diambil') activeStepIndex = 4;
        else if (status === 'Pesanan Selesai') activeStepIndex = 5;

        return `
            <div class="order-timeline">
                ${steps.map(step => {
                    let stepClass = '';
                    if (step.id < activeStepIndex) stepClass = 'completed';
                    else if (step.id === activeStepIndex) stepClass = 'active';

                    return `
                        <div class="timeline-step ${stepClass}">
                            <div class="step-icon">${step.id < activeStepIndex ? '✓' : step.id}</div>
                            <div class="step-label">${step.label}</div>
                        </div>
                    `;
                }).join('')}
            </div>
        `;
    }

    async function loadOrders() {
        let orders = [];

        try {
            orders = JSON.parse(
                localStorage.getItem(ORDER_KEY) || '[]'
            );

            if (!Array.isArray(orders)) orders = [];
        } catch (error) {
            orders = [];
        }

        orders = await Promise.all(orders.map(async order => {
            try {
                const response = await fetch(`/pelanggan/pesanan/${encodeURIComponent(order.id)}/status`, { headers: { 'Accept': 'application/json' } });
                if (!response.ok) return order;
                return { ...order, ...await response.json() };
            } catch (error) {
                return order;
            }
        }));
        localStorage.setItem(ORDER_KEY, JSON.stringify(orders));

        const container = document.getElementById('order-list');

        if (orders.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">🍽️</div>
                    <h2>Belum Ada Riwayat Pesanan</h2>
                    <p>Pesanan yang kamu buat di JajanYuk akan tercatat dan dapat dipantau di sini.</p>
                    <a class="btn-order-now" href="/pelanggan">Mulai Pesan Sekarang</a>
                </div>
            `;
            return;
        }

        orders.sort((a, b) =>
            new Date(b.createdAt) - new Date(a.createdAt)
        );

        container.innerHTML = orders.map(order => {
            const items = Array.isArray(order.items) ? order.items : [];
            const date = new Date(order.createdAt);
            const status = order.status || 'Menunggu Konfirmasi';
            const statusClass = getStatusClass(status);

            const itemHTML = items.map(item => `
                <div class="item">
                    <div class="item-name">
                        ${escapeHTML(item.name)}
                        <span class="item-qty-tag">x${Number(item.qty)}</span>
                    </div>
                    <div class="item-total-price">
                        ${formatRupiah(Number(item.price) * Number(item.qty))}
                    </div>
                </div>
            `).join('');

            return `
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <div class="order-id-group">
                                <span class="order-id">${escapeHTML(order.id)}</span>
                                <span class="tenant-pill">Tenant ${String(order.tenantId).padStart(2, '0')}</span>
                            </div>
                            <div class="order-date">
                                🕒 ${isNaN(date.getTime()) ? '-' : date.toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' })}
                            </div>
                        </div>

                        <span class="status-badge ${statusClass}">
                            ● ${escapeHTML(status)}
                        </span>
                    </div>

                    ${getTimelineHTML(status)}

                    <div class="order-info">
                        <div class="info-col">
                            <div class="info-label">Nama Siswa</div>
                            <strong>${escapeHTML(order.studentName)}</strong>
                        </div>

                        <div class="info-col">
                            <div class="info-label">Kelas & Jurusan</div>
                            <strong>
                                ${escapeHTML(order.studentClass)} - ${escapeHTML(order.classDetail)}
                            </strong>
                        </div>

                        <div class="info-col">
                            <div class="info-label">Metode Pemesanan</div>
                            <strong>
                                ${order.orderMethod === 'kelas'
                                    ? '🏫 Pesan dari kelas'
                                    : '🏪 Pesan langsung di kantin'}
                            </strong>
                        </div>
                    </div>

                    <div class="order-items">
                        <div class="order-items-title">Rincian Menu</div>
                        ${itemHTML}
                    </div>

                    ${order.note ? `
                        <div class="order-note-box">
                            <strong>Catatan:</strong> ${escapeHTML(order.note)}
                        </div>
                    ` : ''}

                    <div class="order-total-bar">
                        <span class="order-total-label">Total Pembayaran</span>
                        <span class="order-total-value">${formatRupiah(Number(order.total) || 0)}</span>
                    </div>
                </div>
            `;
        }).join('');
    }

    loadOrders();
</script>

</body>
</html>
