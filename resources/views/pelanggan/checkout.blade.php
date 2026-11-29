<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - JajanYuk</title>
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

        .logo { font-size: 22px; font-weight: 800; color: var(--brown-dark); text-decoration: none; }
        .logo span { color: var(--orange); }

        .btn-back {
            font-size: 13px; font-weight: 500; color: var(--text-muted);
            text-decoration: none; display: flex; align-items: center; gap: 6px;
            padding: 8px 14px; border-radius: var(--radius-sm); transition: all 0.2s;
        }
        .btn-back:hover { color: var(--brown-dark); background: var(--cream-soft); }

        .page-header {
            background: var(--white);
            border-bottom: 1px solid var(--beige);
            padding: 24px 7%;
        }
        .page-header-inner { max-width: 1100px; margin: 0 auto; }
        .page-header h1 { font-size: 26px; font-weight: 800; color: var(--brown-dark); }
        .page-header p { font-size: 14px; color: var(--text-muted); margin-top: 4px; }

        main { max-width: 1100px; margin: 32px auto; padding: 0 7%; }

        .checkout-layout {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 24px;
            align-items: start;
        }

        .panel {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            margin-bottom: 20px;
        }

        .panel-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--beige);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel-header h2 {
            font-size: 16px;
            font-weight: 700;
            color: var(--brown-dark);
        }

        .panel-icon {
            width: 32px; height: 32px;
            background: var(--cream-soft);
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }

        .panel-body { padding: 24px; }

        .form-group { margin-bottom: 20px; }

        .form-group:last-child { margin-bottom: 0; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--brown-dark);
            margin-bottom: 8px;
        }

        .input-wrapper { position: relative; }

        input, select, textarea {
            width: 100%;
            padding: 13px 16px;
            border: 1.5px solid var(--beige);
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: var(--brown-dark);
            background: var(--white);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(217,119,54,0.12);
        }

        input::placeholder, textarea::placeholder { color: var(--text-muted); }

        textarea { resize: vertical; min-height: 90px; }

        .order-method-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .method-option {
            border: 2px solid var(--beige);
            border-radius: var(--radius-sm);
            padding: 16px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        .method-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0; height: 0;
        }

        .method-option.selected,
        .method-option:has(input:checked) {
            border-color: var(--orange);
            background: rgba(217,119,54,0.06);
        }

        .method-icon { font-size: 24px; margin-bottom: 8px; display: block; }
        .method-title { font-size: 14px; font-weight: 600; color: var(--brown-dark); }
        .method-desc { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

        /* Summary Panel */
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
            padding: 18px 24px;
            border-bottom: 1px solid var(--beige);
        }
        .summary-header h2 { font-size: 16px; font-weight: 700; color: var(--brown-dark); }

        .summary-body { padding: 20px 24px; }

        .tenant-info-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: var(--cream-soft);
            border-radius: var(--radius-sm);
            margin-bottom: 16px;
        }
        .tenant-info-row span:first-child { font-size: 20px; }
        .tenant-info-row strong { font-size: 14px; color: var(--brown-dark); }

        .order-item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--cream-soft);
            font-size: 14px;
        }
        .order-item:last-of-type { border-bottom: none; }
        .order-item-name { color: var(--brown-dark); font-weight: 500; }
        .order-item-qty { font-size: 12px; color: var(--text-muted); }
        .order-item-price { font-weight: 600; color: var(--brown-dark); white-space: nowrap; }

        .summary-divider { border: none; border-top: 2px solid var(--beige); margin: 16px 0; }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            font-size: 14px;
            color: var(--text-muted);
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0 20px;
            border-top: 2px solid var(--beige);
            margin-top: 8px;
        }
        .summary-total span:first-child { font-size: 15px; font-weight: 700; color: var(--brown-dark); }
        .total-amount { font-size: 22px; font-weight: 800; color: var(--orange); }

        .btn-submit {
            display: block; width: 100%;
            padding: 15px;
            background: var(--orange);
            color: var(--white);
            border: none;
            border-radius: var(--radius-sm);
            font-size: 15px; font-weight: 700;
            cursor: pointer; font-family: 'Inter', sans-serif;
            transition: background 0.2s;
        }
        .btn-submit:hover { background: var(--orange-dark); }

        /* Empty & Success */
        .state-box {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            padding: 60px 30px;
            text-align: center;
            box-shadow: var(--shadow-sm);
        }
        .state-icon { font-size: 60px; margin-bottom: 20px; }
        .state-box h2 { font-size: 22px; font-weight: 700; color: var(--brown-dark); margin-bottom: 8px; }
        .state-box p { font-size: 14px; color: var(--text-muted); margin-bottom: 24px; }
        .btn-primary {
            display: inline-block; padding: 13px 28px;
            background: var(--orange); color: var(--white);
            text-decoration: none; border-radius: 50px;
            font-size: 14px; font-weight: 600; transition: background 0.2s;
        }
        .btn-primary:hover { background: var(--orange-dark); }

        @media (max-width: 900px) {
            .checkout-layout { grid-template-columns: 1fr; }
            .summary-panel { position: static; }
        }
        @media (max-width: 768px) {
            header { padding: 0 5%; }
            .page-header { padding: 20px 5%; }
            main { padding: 24px 5%; }
        }
        @media (max-width: 480px) {
            .order-method-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<header>
    <a href="/pelanggan" class="logo">Jajan<span>Yuk.</span></a>
    <a href="/pelanggan/keranjang" class="btn-back">← Kembali ke Keranjang</a>
</header>

<div class="page-header">
    <div class="page-header-inner">
        <h1>📋 Checkout Pesanan</h1>
        <p>Lengkapi informasi pesananmu</p>
    </div>
</div>

<main>
    <div id="empty-message" class="state-box" style="display:none;">
        <div class="state-icon">🛒</div>
        <h2>Keranjang Masih Kosong</h2>
        <p>Silakan pilih makanan terlebih dahulu.</p>
        <a href="/pelanggan" class="btn-primary">Kembali ke Beranda</a>
    </div>

    <div id="success-message" class="state-box" style="display:none;">
        <div class="state-icon">🎉</div>
        <h2>Pesanan Berhasil Dibuat!</h2>
        <p id="success-detail"></p>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="/pelanggan/pesanan" class="btn-primary">Lihat Pesanan Saya</a>
            <a href="/pelanggan" style="display:inline-block;padding:13px 28px;border:1.5px solid var(--beige);color:var(--brown-dark);text-decoration:none;border-radius:50px;font-size:14px;font-weight:600;">Kembali ke Beranda</a>
        </div>
    </div>

    <div id="checkout-content" class="checkout-layout">
        <section>
            <form id="checkout-form">
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-icon">👤</div>
                        <h2>Informasi Pelanggan</h2>
                    </div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label for="student-name">Nama Siswa</label>
                            <input id="student-name" type="text"
                                placeholder="Masukkan nama lengkap"
                                maxlength="100" required>
                        </div>

                        <div class="form-group">
                            <label for="student-class">Tingkat Kelas</label>
                            <select id="student-class" required>
                                <option value="">Pilih kelas</option>
                                <option value="X">X</option>
                                <option value="XI">XI</option>
                                <option value="XII">XII</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="class-detail">Jurusan dan Nomor Kelas</label>
                            <input id="class-detail" type="text"
                                placeholder="Contoh: RPL 1"
                                maxlength="50" required>
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-icon">🏫</div>
                        <h2>Cara Pemesanan</h2>
                    </div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label>Pilih cara pemesanan</label>
                            <div class="order-method-grid">
                                <label class="method-option" id="method-kelas">
                                    <input type="radio" id="order-method-kelas" name="order-method" value="kelas" onchange="selectMethod('kelas')">
                                    <span class="method-icon">🏫</span>
                                    <div class="method-title">Pesan dari Kelas</div>
                                    <div class="method-desc">Diantar ke kelas</div>
                                </label>
                                <label class="method-option" id="method-kantin">
                                    <input type="radio" id="order-method-kantin" name="order-method" value="kantin" onchange="selectMethod('kantin')">
                                    <span class="method-icon">🏪</span>
                                    <div class="method-title">Ambil di Kantin</div>
                                    <div class="method-desc">Langsung di kantin</div>
                                </label>
                            </div>
                            <input type="hidden" id="order-method" required>
                        </div>

                        <div class="form-group">
                            <label for="order-note">Catatan Pesanan <span style="color:var(--text-muted);font-weight:400;">(Opsional)</span></label>
                            <textarea id="order-note"
                                maxlength="500"
                                placeholder="Contoh: Tidak pakai sambal, tambah kecap..."></textarea>
                        </div>
                    </div>
                </div>

                <button class="btn-submit" type="submit">
                    ✅ Konfirmasi Pesanan
                </button>
            </form>
        </section>

        <aside class="summary-panel">
            <div class="summary-header">
                <h2>Ringkasan Pesanan</h2>
            </div>
            <div class="summary-body">
                <div class="tenant-info-row">
                    <span>🏪</span>
                    <strong id="tenant-name"></strong>
                </div>

                <div id="order-items"></div>

                <hr class="summary-divider">

                <div class="summary-row">
                    <span>Total item</span>
                    <span id="total-items">0</span>
                </div>

                <div class="summary-total">
                    <span>Total Pembayaran</span>
                    <span class="total-amount" id="grand-total">Rp0</span>
                </div>
            </div>
        </aside>
    </div>
</main>

<script>
    const CART_KEY = 'jajanyuk_cart';
    const ORDER_KEY = 'jajanyuk_orders';

    let cart = {};
    try {
        cart = JSON.parse(localStorage.getItem(CART_KEY)) || {};
    } catch (error) { cart = {}; }

    const items = Array.isArray(cart.items) ? cart.items : [];

    const validCart =
        Number.isInteger(cart.tenantId) &&
        cart.tenantId > 0 &&
        items.length > 0 &&
        items.every(item =>
            item &&
            Number.isSafeInteger(item.productId) &&
            typeof item.name === 'string' &&
            item.name.trim() !== '' &&
            Number.isSafeInteger(item.price) &&
            item.price >= 0 &&
            Number.isSafeInteger(item.qty) &&
            item.qty > 0
        );

    const formatRupiah = value => 'Rp' + value.toLocaleString('id-ID');

    const escapeHTML = value => {
        const element = document.createElement('div');
        element.textContent = value;
        return element.innerHTML;
    };

    const total = validCart
        ? items.reduce((sum, item) => sum + item.price * item.qty, 0)
        : 0;

    function selectMethod(method) {
        document.getElementById('order-method').value = method;
        document.getElementById('method-kelas').classList.toggle('selected', method === 'kelas');
        document.getElementById('method-kantin').classList.toggle('selected', method === 'kantin');
    }

    function showCheckout() {
        if (!validCart || !Number.isSafeInteger(total)) {
            document.getElementById('checkout-content').style.display = 'none';
            document.getElementById('empty-message').style.display = 'block';
            return;
        }

        document.getElementById('tenant-name').textContent =
            'Tenant ' + String(cart.tenantId).padStart(2, '0');

        document.getElementById('order-items').innerHTML =
            items.map(item => `
                <div class="order-item">
                    <div>
                        <div class="order-item-name">${escapeHTML(item.name)}</div>
                        <div class="order-item-qty">${item.qty} x ${formatRupiah(item.price)}</div>
                    </div>
                    <span class="order-item-price">${formatRupiah(item.qty * item.price)}</span>
                </div>
            `).join('');

        document.getElementById('total-items').textContent =
            items.reduce((sum, item) => sum + item.qty, 0) + ' item';

        document.getElementById('grand-total').textContent = formatRupiah(total);
    }

    document.getElementById('checkout-form').addEventListener('submit', async function(event) {
        event.preventDefault();

        if (!validCart) {
            alert('Keranjang tidak valid. Silakan ulangi pesanan.');
            return;
        }

        const orderMethod = document.getElementById('order-method').value;
        if (!orderMethod) {
            alert('Mohon pilih cara pemesanan terlebih dahulu.');
            return;
        }

        const studentName = document.getElementById('student-name').value.trim();
        const studentClass = document.getElementById('student-class').value;
        const classDetail = document.getElementById('class-detail').value.trim();
        const note = document.getElementById('order-note').value.trim();

        if (!studentName || !studentClass || !classDetail || !orderMethod) {
            alert('Mohon lengkapi seluruh informasi pesanan.');
            return;
        }

        saveCustomerProfile(studentName, studentClass, classDetail);

        const submitButton = this.querySelector('[type="submit"]');
        submitButton.disabled = true;
        try {
            const response = await fetch('/pelanggan/pesanan', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    tenant_id: cart.tenantId,
                    customer_name: studentName,
                    class_name: `${studentClass} ${classDetail}`,
                    order_source: orderMethod === 'kelas' ? 'class' : 'direct',
                    note,
                    items: items.map(item => ({ product_id: item.productId, quantity: item.qty }))
                })
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || Object.values(result.errors || {}).flat()[0] || 'Pesanan tidak dapat disimpan.');

            let orders = [];
            try {
                orders = JSON.parse(localStorage.getItem(ORDER_KEY) || '[]');
                if (!Array.isArray(orders)) orders = [];
            } catch (error) { orders = []; }

            const order = {
            id: result.id,
            tenantId: cart.tenantId,
            studentName,
            studentClass,
            classDetail,
            orderMethod,
            note,
            items: items.map(item => ({
                name: item.name,
                price: item.price,
                qty: item.qty
            })),
            total,
            status: 'Menunggu Konfirmasi',
            createdAt: new Date().toISOString()
            };

        orders.push(order);

        try {
            localStorage.setItem(ORDER_KEY, JSON.stringify(orders));
            localStorage.removeItem(CART_KEY);
        } catch (error) {
            alert(error.message || 'Pesanan gagal disimpan. Silakan coba kembali.');
            submitButton.disabled = false;
            return;
        }

        document.getElementById('checkout-content').style.display = 'none';
        document.getElementById('success-detail').textContent =
            'Nomor pesanan: ' + order.id + '. Pesanan kamu telah masuk dan menunggu konfirmasi kasir.';
        document.getElementById('success-message').style.display = 'block';
    });

    function loadCustomerProfile() {
        try {
            const profile = JSON.parse(localStorage.getItem('jajanyuk_profile') || 'null');
            if (!profile) return;
            document.getElementById('student-name').value = profile.name || '';
            document.getElementById('student-class').value = profile.studentClass || '';
            document.getElementById('class-detail').value = profile.classDetail || '';
        } catch (error) {
            console.error('Gagal membaca profil pelanggan:', error);
        }
    }

    function saveCustomerProfile(name, studentClass, classDetail) {
        const profile = { name, studentClass, classDetail };
        localStorage.setItem('jajanyuk_profile', JSON.stringify(profile));
    }

    loadCustomerProfile();
    showCheckout();
</script>

</body>
</html>
