# ShopEase Auth — Tugas Pertemuan 11 PBKK C 2026

Implementasi **Registrasi, Login, Session, Role, dan Logout** pada aplikasi **ShopEase** menggunakan **CodeIgniter 4** dan **MariaDB** dengan tema biru–navy dan font **Inter**.

## Cara Menjalankan

1. Impor skema dan akun demo dari `database/shopease_auth.sql` ke MariaDB/MySQL.
2. Instal dependensi CodeIgniter 4:
   ```bash
   composer install
   ```
3. Salin `env` menjadi `.env` dan sesuaikan kredensial database serta `encryption.key`.
4. Jalankan server lokal:
   ```bash
   php spark serve
   ```
5. Buka `http://localhost:8080/login` atau `http://localhost:8080/register`.
