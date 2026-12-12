<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Pusat Pengelolaan — ShopEase') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>
<body>
    <header class="se-topbar">
        <a href="<?= base_url('/admin') ?>" class="se-brand"><span class="se-brand-badge">S</span> ShopEase Management</a>
        <div style="display:flex;align-items:center;gap:1rem;">
            <span class="se-role-badge"><?= esc($user['role'] ?? 'admin') ?></span>
            <form method="post" action="<?= base_url('/logout') ?>" style="margin:0;">
                <?= csrf_field() ?>
                <button type="submit" style="background:#EF4444;color:#FFF;border:none;padding:0.45rem 0.9rem;border-radius:8px;font-weight:600;cursor:pointer;">Keluar</button>
            </form>
        </div>
    </header>

    <main class="se-dashboard">
        <div class="se-card">
            <h1 style="margin:0 0 0.25rem;">Pusat Pengelolaan ShopEase</h1>
            <p style="color:#64748B;margin:0;">Masuk sebagai <strong><?= esc($user['nama'] ?? '') ?></strong> &bull; Hak akses: <strong><?= esc(strtoupper($user['role'] ?? 'admin')) ?></strong></p>
        </div>

        <div class="se-stat-grid">
            <div class="se-card"><small style="color:#64748B;">Pesanan &amp; Pengiriman</small><h2 style="margin:0.4rem 0 0;">18 Menunggu</h2><p style="color:#64748B;font-size:0.85rem;">Dapat diakses Operator &amp; Admin</p></div>
            <div class="se-card"><small style="color:#64748B;">Produk &amp; Kategori</small><h2 style="margin:0.4rem 0 0;">42 Produk</h2><p style="color:#64748B;font-size:0.85rem;"><?= ($user['role'] ?? '') === 'admin' ? 'Akses penuh Admin aktif' : 'Hanya dapat dilihat (khusus Admin)' ?></p></div>
            <div class="se-card"><small style="color:#64748B;">Keamanan Role</small><h2 style="margin:0.4rem 0 0;color:#2563EB;">AuthFilter Aktif</h2><p style="color:#64748B;font-size:0.85rem;">Web redirect / API 401 &amp; 403</p></div>
        </div>
    </main>
</body>
</html>
