# ITC Attendance System (Versi PHP)

Dokumentasi lengkap untuk versi **PHP Native (PDO MySQL & IBM Carbon UI)** dapat dibaca pada [README.md utama di root direktori](../README.md).

### Panduan Cepat Menjalankan `itc-php`:
1. Buat database `itc_db` dan import `schema.sql`:
   ```bash
   mysql -u root -p itc_db < schema.sql
   ```
2. Sesuaikan username dan password database di `config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_PORT', '3306');
   define('DB_NAME', 'itc_db');
   define('DB_USER', 'root');
   define('DB_PASS', 'root');
   ```
3. Jalankan server lokal:
   ```bash
   php -S localhost:8000
   ```
4. Akses melalui browser: `http://localhost:8000` (Login admin: `admin@itc.com` / `admin123`).
