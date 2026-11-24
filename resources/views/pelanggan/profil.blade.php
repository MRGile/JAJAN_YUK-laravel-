<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - JajanYuk</title>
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
            max-width: 680px;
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
            max-width: 680px;
            margin: 36px auto;
            padding: 0 7%;
        }

        .profile-card {
            background: var(--white);
            border: 1px solid var(--beige);
            border-radius: var(--radius-md);
            padding: 32px;
            box-shadow: var(--shadow-sm);
        }

        .avatar-header {
            display: flex;
            align-items: center;
            gap: 18px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--beige);
            margin-bottom: 24px;
        }

        .avatar-circle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--orange) 0%, var(--orange-dark) 100%);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 800;
            box-shadow: 0 4px 10px rgba(217,119,54,0.25);
            flex-shrink: 0;
        }

        .avatar-info h2 {
            font-size: 18px;
            font-weight: 700;
            color: var(--brown-dark);
        }

        .avatar-info p {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--brown-dark);
            margin-bottom: 8px;
        }

        input, select {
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

        input:focus, select:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(217,119,54,0.12);
        }

        input::placeholder {
            color: var(--text-muted);
        }

        .save-btn {
            width: 100%;
            padding: 14px;
            background: var(--orange);
            color: var(--white);
            border: none;
            border-radius: var(--radius-sm);
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background 0.2s, transform 0.1s;
            margin-top: 8px;
        }

        .save-btn:hover {
            background: var(--orange-dark);
        }

        .save-btn:active {
            transform: scale(0.99);
        }

        .alert-success {
            display: none;
            padding: 14px 18px;
            margin-bottom: 22px;
            background: #E8F5E9;
            color: #2E7D32;
            border: 1px solid #C8E6C9;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 500;
            align-items: center;
            gap: 10px;
        }

        .quick-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--beige);
        }

        .link-item {
            color: var(--orange);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s;
        }

        .link-item:hover {
            color: var(--orange-dark);
        }

        @media(max-width: 600px) {
            header { padding: 0 5%; }
            .page-header { padding: 20px 5%; }
            main { padding: 24px 5%; }
            .profile-card { padding: 22px; }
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
        <h1>👤 Profil Pelanggan</h1>
        <p>Kelola data identitas agar mempermudah pemesanan di kantin.</p>
    </div>
</div>

<main>
    <div class="profile-card">
        <div class="avatar-header">
            <div class="avatar-circle" id="avatar-initial">S</div>
            <div class="avatar-info">
                <h2 id="display-name">Informasi Siswa</h2>
                <p>Data ini otomatis mengisi form checkout pesanan kamu.</p>
            </div>
        </div>

        <div id="message" class="alert-success">
            <span>✅</span> <span id="message-text">Profil berhasil disimpan.</span>
        </div>

        <form id="profile-form">
            <div class="form-group">
                <label for="name">Nama Lengkap Siswa</label>
                <input type="text" id="name"
                    maxlength="100" required
                    placeholder="Contoh: Ahmad Fauzi">
            </div>

            <div class="form-group">
                <label for="class">Tingkat Kelas</label>
                <select id="class" required>
                    <option value="">Pilih Tingkat Kelas</option>
                    <option value="X">Kelas X</option>
                    <option value="XI">Kelas XI</option>
                    <option value="XII">Kelas XII</option>
                </select>
            </div>

            <div class="form-group">
                <label for="class-detail">Jurusan dan Nomor Kelas</label>
                <input type="text" id="class-detail"
                    maxlength="50" required
                    placeholder="Contoh: RPL 1 atau TBSM 2">
            </div>

            <button type="submit" class="save-btn">
                Simpan Perubahan
            </button>
        </form>

        <div class="quick-links">
            <a href="/pelanggan/pesanan" class="link-item">
                📋 Lihat Riwayat Pesanan →
            </a>
            <a href="/pelanggan/notifikasi" class="link-item">
                🔔 Notifikasi →
            </a>
        </div>
    </div>
</main>

<script>
    const PROFILE_KEY = 'jajanyuk_profile';

    const nameInput = document.getElementById('name');
    const classInput = document.getElementById('class');
    const detailInput = document.getElementById('class-detail');
    const message = document.getElementById('message');
    const avatarInitial = document.getElementById('avatar-initial');
    const displayName = document.getElementById('display-name');

    function updateAvatar(name) {
        if (name && name.trim().length > 0) {
            avatarInitial.textContent = name.trim().charAt(0).toUpperCase();
            displayName.textContent = name.trim();
        } else {
            avatarInitial.textContent = 'S';
            displayName.textContent = 'Informasi Siswa';
        }
    }

    function loadProfile() {
        try {
            const profile = JSON.parse(
                localStorage.getItem(PROFILE_KEY) || 'null'
            );

            if (!profile) return;

            nameInput.value = profile.name || '';
            classInput.value = profile.studentClass || '';
            detailInput.value = profile.classDetail || '';
            updateAvatar(profile.name);
        } catch (error) {
            localStorage.removeItem(PROFILE_KEY);
        }
    }

    nameInput.addEventListener('input', function() {
        updateAvatar(this.value);
    });

    document.getElementById('profile-form')
        .addEventListener('submit', function(event) {
            event.preventDefault();

            const profile = {
                name: nameInput.value.trim(),
                studentClass: classInput.value,
                classDetail: detailInput.value.trim()
            };

            if (!profile.name || !profile.studentClass ||
                !profile.classDetail) {
                alert('Mohon lengkapi seluruh informasi.');
                return;
            }

            try {
                localStorage.setItem(
                    PROFILE_KEY,
                    JSON.stringify(profile)
                );

                document.getElementById('message-text').textContent = 'Profil berhasil disimpan dan diperbarui.';
                message.style.display = 'flex';
                updateAvatar(profile.name);

                setTimeout(() => {
                    message.style.display = 'none';
                }, 4000);
            } catch (error) {
                alert('Profil gagal disimpan. Silakan coba kembali.');
            }
        });

    loadProfile();
</script>

</body>
</html>
