<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Akun Saya — ShopEase') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>
<body>
    <header class="se-topbar">
        <a href="<?= base_url('/account') ?>" class="se-brand"><span class="se-brand-badge">S</span> ShopEase</a>
        <div style="display:flex;align-items:center;gap:1rem;">
            <span class="se-role-badge"><?= esc($user['role'] ?? 'customer') ?></span>
            <form method="post" action="<?= base_url('/logout') ?>" style="margin:0;">
                <?= csrf_field() ?>
                <button type="submit" style="background:#EF4444;color:#FFF;border:none;padding:0.45rem 0.9rem;border-radius:8px;font-weight:600;cursor:pointer;">Keluar</button>
            </form>
        </div>
    </header>

    <main class="se-dashboard">
        <div class="se-card">
            <h1 style="margin:0 0 0.25rem;">Akun Saya</h1>
            <p style="color:#64748B;margin:0;">Selamat datang kembali, <strong><?= esc($user['nama'] ?? '') ?></strong> (<?= esc($user['email'] ?? '') ?>)</p>
        </div>

        <div class="se-stat-grid">
            <div class="se-card"><small style="color:#64748B;">Pesanan Aktif</small><h2 style="margin:0.4rem 0 0;">2 Pesanan</h2></div>
            <div class="se-card"><small style="color:#64748B;">Alamat Tersimpan</small><h2 style="margin:0.4rem 0 0;"><?= esc($user['alamat'] ?: 'Belum diatur') ?></h2></div>
            <div class="se-card"><small style="color:#64748B;">Status Sesi</small><h2 style="margin:0.4rem 0 0;color:#059669;">Aktif (Idle 30m)</h2></div>
        </div>
    </main>
</body>
</html>
