<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Masuk — ShopEase') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>
<body>
    <header class="se-topbar">
        <a href="<?= base_url('/') ?>" class="se-brand">
            <span class="se-brand-badge">S</span> ShopEase
        </a>
        <a href="<?= base_url('/register') ?>" style="color:#93C5FD;font-weight:600;text-decoration:none;font-size:0.9rem;">Daftar Akun</a>
    </header>

    <main class="se-auth-container">
        <div class="se-auth-grid">
            <aside class="se-auth-aside">
                <div>
                    <span class="se-role-badge" style="background:rgba(255,255,255,0.16);color:#FFF;">CodeIgniter 4 Auth</span>
                    <h2>Belanja Elektronik Lebih Aman dengan ShopEase</h2>
                    <p>Masuk untuk mengelola pesanan, alamat pengiriman, atau membuka Pusat Pengelolaan sesuai peran akun Anda.</p>
                    <ul class="se-feature-list">
                        <li>&#10003; Proteksi CSRF &amp; pembatasan percobaan login</li>
                        <li>&#10003; Sesi otomatis tervalidasi terhadap database</li>
                        <li>&#10003; Hak akses berbasis role (Customer, Operator, Admin)</li>
                    </ul>
                </div>
                <small style="color:rgba(255,255,255,0.6);">ShopEase PBKK C 2026 &bull; Tema Biru–Navy</small>
            </aside>

            <section class="se-auth-form-wrap">
                <h1 class="se-form-title">Masuk ke Akun</h1>
                <p class="se-form-sub">Gunakan email dan password yang terdaftar di ShopEase.</p>

                <?php if ($msg = session()->getFlashdata('error')): ?>
                    <div class="se-alert se-alert-error"><?= esc($msg) ?></div>
                <?php endif; ?>
                <?php if ($msg = session()->getFlashdata('success')): ?>
                    <div class="se-alert se-alert-success"><?= esc($msg) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('/login') ?>">
                    <?= csrf_field() ?>
                    <div class="se-field">
                        <label for="email">Email</label>
                        <input id="email" class="se-input" type="email" name="email" value="<?= esc($prefillEmail ?? '') ?>" required placeholder="nama@email.com">
                    </div>
                    <div class="se-field">
                        <label for="password">Password</label>
                        <input id="password" class="se-input" type="password" name="password" required placeholder="Masukkan password">
                    </div>
                    <div class="se-field" style="display:flex;align-items:center;justify-content:space-between;font-size:0.85rem;">
                        <label style="display:inline-flex;align-items:center;gap:0.45rem;margin:0;font-weight:500;">
                            <input type="checkbox" name="remember" value="1"> Ingat saya (hingga 30 hari)
                        </label>
                    </div>
                    <button type="submit" class="se-btn-primary">Masuk</button>
                </form>

                <?php if (! empty($isDemoLocalEnv)): ?>
                    <div class="se-demo-box">
                        <small>Akun Demo Lokal (isi otomatis, lalu klik Masuk):</small>
                        <div class="se-demo-buttons">
                            <button type="button" class="se-demo-btn" onclick="fillDemo('customer@shopease.id')">Customer</button>
                            <button type="button" class="se-demo-btn" onclick="fillDemo('operator@shopease.id')">Operator</button>
                            <button type="button" class="se-demo-btn" onclick="fillDemo('admin@shopease.id')">Admin</button>
                        </div>
                    </div>
                <?php endif; ?>

                <p style="margin-top:1.25rem;font-size:0.88rem;color:#64748B;text-align:center;">
                    Belum punya akun? <a href="<?= base_url('/register') ?>" style="color:#2563EB;font-weight:600;text-decoration:none;">Daftar sekarang</a>
                </p>
            </section>
        </div>
    </main>

    <script>
        function fillDemo(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'Password123!';
        }
    </script>
</body>
</html>
