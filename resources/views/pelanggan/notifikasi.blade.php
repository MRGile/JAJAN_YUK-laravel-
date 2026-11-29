<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - JajanYuk</title>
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
            max-width: 800px;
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
            max-width: 800px;
            margin: 32px auto;
            padding: 0 7%;
        }

        .notif-card {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            padding: 20px 24px;
            margin-bottom: 16px;
            box-shadow: var(--shadow-sm);
            display: flex;
            gap: 16px;
            align-items: flex-start;
            transition: transform 0.15s, box-shadow 0.15s;
        }

        .notif-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .notif-icon {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .notif-content {
            flex: 1;
        }

        .notif-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 6px;
        }

        .notif-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--brown-dark);
        }

        .notif-time {
            font-size: 12px;
            color: var(--text-muted);
        }

        .notif-message {
            font-size: 14px;
            color: var(--brown-warm);
            margin-bottom: 12px;
        }

        .notif-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-waiting { background: #FFF3E0; color: #D97736; border: 1px solid #FFE0B2; }
        .status-confirmed { background: #E3F2FD; color: #1976D2; border: 1px solid #BBDEFB; }
        .status-processing { background: #F3E5F5; color: #7B1FA2; border: 1px solid #E1BEE7; }
        .status-ready { background: #E8F5E9; color: #2E7D32; border: 1px solid #C8E6C9; }
        .status-completed { background: #E0F2F1; color: #00796B; border: 1px solid #B2DFDB; }
        .status-rejected { background: #FFEBEE; color: #C62828; border: 1px solid #FFCDD2; }

        .btn-view-order {
            font-size: 12px;
            font-weight: 600;
            color: var(--orange);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-view-order:hover {
            color: var(--orange-dark);
        }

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

        .empty-state h3 {
            font-size: 20px;
            font-weight: 700;
            color: var(--brown-dark);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 24px;
        }

        .btn-primary {
            display: inline-block;
            background: var(--orange);
            color: var(--white);
            padding: 12px 24px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        @media(max-width: 600px) {
            header { padding: 0 5%; }
            .page-header { padding: 20px 5%; }
            main { padding: 20px 5%; }
            .notif-card { padding: 16px; gap: 12px; }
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
        <h1>🔔 Notifikasi Pesanan</h1>
        <p>Pemberitahuan terkini mengenai perkembangan pesanan kantin kamu.</p>
    </div>
</div>

<main>
    <div id="notification-list"></div>
</main>

<script>
    function getStatusConfig(status) {
        switch (status) {
            case 'Menunggu Konfirmasi':
                return { cls: 'status-waiting', icon: '⏳', bg: '#FFF3E0' };
            case 'Pesanan Dikonfirmasi':
                return { cls: 'status-confirmed', icon: '👍', bg: '#E3F2FD' };
            case 'Pesanan Sedang Disiapkan':
                return { cls: 'status-processing', icon: '🍳', bg: '#F3E5F5' };
            case 'Pesanan Siap Diambil':
                return { cls: 'status-ready', icon: '🔔', bg: '#E8F5E9' };
            case 'Pesanan Selesai':
                return { cls: 'status-completed', icon: '✨', bg: '#E0F2F1' };
            case 'Pesanan Ditolak':
                return { cls: 'status-rejected', icon: '❌', bg: '#FFEBEE' };
            default:
                return { cls: 'status-waiting', icon: '📦', bg: '#FFF3E0' };
        }
    }

    async function loadNotifications() {
        let orders = JSON.parse(localStorage.getItem('jajanyuk_orders') || '[]');
        orders = await Promise.all(orders.map(async order => {
            try {
                const response = await fetch(`/pelanggan/pesanan/${encodeURIComponent(order.id)}/status`, { headers: { 'Accept': 'application/json' } });
                return response.ok ? { ...order, ...await response.json() } : order;
            } catch (error) {
                return order;
            }
        }));
        localStorage.setItem('jajanyuk_orders', JSON.stringify(orders));

        const container = document.getElementById('notification-list');

        if (orders.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">🔕</div>
                    <h3>Belum Ada Notifikasi</h3>
                    <p>Status terbaru pesananmu akan segera muncul di halaman ini.</p>
                    <a href="/pelanggan" class="btn-primary">Mulai Jajan</a>
                </div>
            `;
            return;
        }

        container.innerHTML = orders
            .slice()
            .reverse()
            .map(order => {
                const messages = {
                    'Menunggu Konfirmasi': 'Pesanan kamu telah terkirim dan sedang menunggu konfirmasi dari kasir kantin.',
                    'Pesanan Dikonfirmasi': 'Kasir telah mengonfirmasi pesananmu. Segera masuk antrean penyiapan.',
                    'Pesanan Sedang Disiapkan': 'Dapur sedang memasak dan menyiapkan pesanan makananmu dengan higienis.',
                    'Pesanan Siap Diambil': 'Hore! Makananmu sudah siap. Silakan ambil pesanan di meja tenant kantin.',
                    'Pesanan Selesai': 'Pesanan telah selesai. Terima kasih sudah jajan di JajanYuk!',
                    'Pesanan Ditolak': 'Mohon maaf, kasir tidak dapat menerima pesanan ini (stok habis/toko tutup).'
                };

                const status = order.status || 'Menunggu Konfirmasi';
                const message = messages[status] ||
                    'Status pesanan kamu telah diperbarui.';
                const conf = getStatusConfig(status);
                const date = order.createdAt ? new Date(order.createdAt) : null;
                const timeString = date && !isNaN(date.getTime())
                    ? date.toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' })
                    : 'Baru saja';

                return `
                    <div class="notif-card">
                        <div class="notif-icon" style="background:${conf.bg};">
                            ${conf.icon}
                        </div>
                        <div class="notif-content">
                            <div class="notif-header">
                                <span class="notif-title">Pesanan ${order.id} • Tenant ${String(order.tenantId).padStart(2, '0')}</span>
                                <span class="notif-time">🕒 ${timeString}</span>
                            </div>
                            <p class="notif-message">${message}</p>
                            <div class="notif-footer">
                                <span class="status-badge ${conf.cls}">● ${status}</span>
                                <a href="/pelanggan/pesanan" class="btn-view-order">Lihat Detail Pesanan →</a>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
    }

    loadNotifications();
</script>

</body>
</html>
