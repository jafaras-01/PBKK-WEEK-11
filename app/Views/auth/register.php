<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Daftar Akun — ShopEase') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>
<body>
    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
    <header class="se-topbar">
        <a href="<?= base_url('/') ?>" class="se-brand">
            <span class="se-brand-badge">S</span> ShopEase
        </a>
        <a href="<?= base_url('/login') ?>" style="color:#93C5FD;font-weight:600;text-decoration:none;font-size:0.9rem;">Sudah Punya Akun? Masuk</a>
    </header>

    <main class="se-auth-container">
        <div class="se-auth-grid">
            <aside class="se-auth-aside">
                <div>
                    <span class="se-role-badge" style="background:rgba(255,255,255,0.16);color:#FFF;">Registrasi Customer</span>
                    <h2>Buat Akun ShopEase dalam Hitungan Detik</h2>
                    <p>Akun baru otomatis terdaftar dengan role <strong>customer</strong> dan password diamankan menggunakan <code>password_hash()</code>.</p>
                </div>
                <small style="color:rgba(255,255,255,0.6);">ShopEase PBKK C 2026 &bull; CodeIgniter 4 + MariaDB</small>
            </aside>

            <section class="se-auth-form-wrap">
                <h1 class="se-form-title">Daftar Akun Baru</h1>
                <p class="se-form-sub">Lengkapi data di bawah ini. Nomor telepon dan alamat bersifat opsional.</p>

                <form method="post" action="<?= base_url('/register') ?>">
                    <?= csrf_field() ?>
                    <div class="se-field">
                        <label for="nama">Nama Lengkap *</label>
                        <input id="nama" class="se-input" type="text" name="nama" value="<?= esc(old('nama')) ?>" required>
                        <?php if (! empty($errors['nama'])): ?><div class="se-field-error"><?= esc($errors['nama']) ?></div><?php endif; ?>
                    </div>
                    <div class="se-field">
                        <label for="email">Email *</label>
                        <input id="email" class="se-input" type="email" name="email" value="<?= esc(old('email')) ?>" required>
                        <?php if (! empty($errors['email'])): ?><div class="se-field-error"><?= esc($errors['email']) ?></div><?php endif; ?>
                    </div>
                    <div class="se-field">
                        <label for="password">Password (minimal 8 karakter) *</label>
                        <input id="password" class="se-input" type="password" name="password" required minlength="8">
                        <?php if (! empty($errors['password'])): ?><div class="se-field-error"><?= esc($errors['password']) ?></div><?php endif; ?>
                    </div>
                    <div class="se-field">
                        <label for="password_confirm">Konfirmasi Password *</label>
                        <input id="password_confirm" class="se-input" type="password" name="password_confirm" required minlength="8">
                        <?php if (! empty($errors['password_confirm'])): ?><div class="se-field-error"><?= esc($errors['password_confirm']) ?></div><?php endif; ?>
                    </div>
                    <div class="se-field">
                        <label for="telepon">Nomor Telepon (opsional)</label>
                        <input id="telepon" class="se-input" type="text" name="telepon" value="<?= esc(old('telepon')) ?>">
                    </div>
                    <div class="se-field">
                        <label for="alamat">Alamat (opsional)</label>
                        <textarea id="alamat" class="se-input" name="alamat" rows="2"><?= esc(old('alamat')) ?></textarea>
                    </div>
                    <button type="submit" class="se-btn-primary">Daftar Sekarang</button>
                </form>
            </section>
        </div>
    </main>
</body>
</html>
