# Laporan Tugas Pertemuan 11 — Sistem Autentikasi & Otorisasi Berbasis Role pada *ShopEase*

> **Nama** : Ja'far Abdurrahman Shidiq  
> **NRP** : 5025241208  
> **Mata Kuliah / Kelas** : Pemrograman Berbasis Kerangka Kerja (PBKK) — C 2026  
> **Topik** : Registrasi, Login, Session, Role-Based Access Control, dan Logout (CodeIgniter 4 + MariaDB)

---

## 1. Ringkasan Implementasi

Pada pertemuan ini, aplikasi **ShopEase** dikembangkan dengan modul autentikasi dan kontrol akses berbasis peran (*Role-Based Access Control*) menggunakan **CodeIgniter 4** dan **MariaDB**. Antarmuka formulir *Masuk*, *Daftar*, *Akun Saya*, dan *Pusat Pengelolaan* dirancang responsif dengan tema **biru–navy** (`#0F172A`, `#1E3A8A`, `#2563EB`) serta tipografi **Inter**.

---

## 2. Mekanisme Utama

### 2.1 Registrasi (`/register`)
- Pengguna mengisi *nama*, *email*, *password* (minimal 8 karakter), *konfirmasi password*, serta kolom opsional *nomor telepon* dan *alamat*.
- `ShopService::registerCustomer()` memvalidasi format email, keunikan email di tabel `users`, panjang password, dan kecocokan konfirmasi. Jika terjadi kesalahan, pesan ditampilkan tepat di bawah kolom terkait.
- Password dienkripsi dengan `password_hash(..., PASSWORD_DEFAULT)` sebelum disimpan melalui `UserModel` dengan role default **`customer`**.
- Setelah berhasil, pengguna diarahkan ke `/login` dengan email terisi otomatis (*prefill*) tanpa langsung membuat sesi login.

### 2.2 Login (`/login`) & Pembatasan Percobaan
- `ShopService::attemptLogin()` mencari akun berdasarkan email dan memverifikasi password menggunakan `password_verify()`.
- Untuk mencegah enumerasi akun, baik email tidak terdaftar maupun password salah mengembalikan pesan umum: **“Email atau password salah.”**
- Kombinasi email + alamat IP yang gagal **5 kali** dibatasi (*throttled*) selama **60 detik** menggunakan cache CodeIgniter.
- Seluruh form dilindungi **CSRF Token** (`csrf_field()`). Pada lingkungan pengembangan lokal, tersedia tombol **Customer**, **Operator**, dan **Admin** untuk mengisi kredensial demo secara otomatis.

### 2.3 Manajemen Sesi & *Ingat Saya*
- `AuthSession::login()` memanggil `session()->regenerate(true)` untuk mencegah *session fixation*, lalu menyimpan `id_user`, `nama`, `email`, `role`, tanda tangan hash password (`pw_sig`), `created_at`, dan `last_activity`.
- Setiap permintaan halaman web maupun API (`/api/auth/session`) memverifikasi ulang data akun dari MariaDB: sesi otomatis dihentikan jika melewati batas *idle* **30 menit**, batas maksimal **8 jam**, atau jika password/role akun berubah di database.
- Fitur **Ingat saya** menerbitkan cookie terverifikasi HMAC-SHA256 selama **30 hari** khusus untuk role `customer` selama `encryption.key` aktif.

### 2.4 Hak Akses Berbasis Role (`AuthFilter`)

| Role | Rute Tujuan | Hak Akses |
| --- | --- | --- |
| **Customer** | `/account` | Halaman Akun Saya; data pesanan & alamat dibatasi hanya milik sendiri. |
| **Operator** | `/operator` | Pusat Pengelolaan khusus pesanan dan pengiriman. |
| **Admin** | `/admin` | Pusat Pengelolaan penuh termasuk administrasi produk dan kategori. |

- Tamu tanpa sesi diarahkan ke `/login` (web) atau mendapat status **HTTP 401** (API).
- Pengguna yang mengakses rute di luar izinnya diarahkan kembali ke beranda sesuai rolenya (web) atau mendapat **HTTP 403** (API).

### 2.5 Logout (`POST /logout`)
- Tombol **Keluar** mengirimkan permintaan `POST` beserta token CSRF.
- `AuthSession::logout()` menghapus data sesi, meregenerasi ID sesi, dan menghapus cookie `shopease_remember`. Akses ulang ke halaman terlindungi setelah logout akan meminta login kembali.

---

## 3. Arsitektur Berkas Utama

| Berkas | Peran |
| --- | --- |
| `app/Models/UserModel.php` | Model tabel `users` (`id_user`, `nama`, `email`, `password_hash`, `role`, timestamps). |
| `app/Controllers/AuthController.php` | Menangani rute `/login`, `/register`, `/logout`, `/account`, `/operator`, `/admin`, dan `/api/auth/session`. |
| `app/Services/ShopService.php` | Validasi registrasi, verifikasi login, dan *rate limiting* percobaan gagal. |
| `app/Services/AuthSession.php` | Siklus hidup sesi, timeout, validasi ulang terhadap DB, dan cookie *Ingat saya*. |
| `app/Filters/AuthFilter.php` | Penjaga rute web & API berdasarkan status login dan role. |
| `frontend/ShopEase.tsx` | Komponen antarmuka autentikasi responsif, Akun Demo, dan sinkronisasi sesi saat tab aktif. |
| `database/shopease_auth.sql` | Skema tabel `users` MariaDB beserta 3 akun demo. |

---

## 4. Pengujian Skenario Demo

1. **Registrasi valid**: Akun `customer` tersimpan di MariaDB, diarahkan ke `/login` dengan email terisi otomatis.
2. **Registrasi duplikat / konfirmasi salah**: Pesan error tampil di bawah input terkait.
3. **Login password salah**: Muncul pesan *"Email atau password salah."*, sesi tidak terbentuk; 5x gagal memicu lockout 1 menit.
4. **Login Customer → Operator → Admin**: Setiap role diarahkan ke menu masing-masing setelah melakukan Logout terlebih dahulu.
5. **Customer membuka `/admin`**: Ditolak oleh `AuthFilter` dan diarahkan kembali ke `/account`.
6. **Akses halaman terlindungi setelah Logout**: Diarahkan kembali ke `/login`.

---

## 5. Dokumentasi Tampilan

### Tampilan Website (Desktop)
![Tampilan Website Desktop ShopEase Auth](./Screenshot_Website_Desktop.png)

### Tampilan Handphone (Mobile)
![Tampilan Handphone Mobile ShopEase Auth](./Screenshot_Handphone_Mobile.png)
