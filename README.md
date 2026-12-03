# Sistem Penentuan Harga Jual Cabai Berbasis Logika Fuzzy (Mamdani)

Aplikasi web Sistem Pendukung Keputusan (SPK) untuk menentukan harga jual hasil panen cabai berdasarkan ukuran panjang, tingkat kesegaran, dan persentase cacat menggunakan metode Fuzzy Mamdani (PHP + MySQL).

## Prasyarat Instalasi
- PHP >= 8.1 dengan ekstensi `pdo`, `pdo_mysql`, dan `mbstring`
- MySQL / MariaDB >= 10.4 (WampServer / XAMPP)

## Cara Menjalankan
1. Impor berkas `database/schema_mysql.sql` ke MySQL / phpMyAdmin.
2. Sesuaikan kredensial database pada `config/config.php` jika diperlukan.
3. Jalankan melalui browser: `http://localhost/logika_fuzzy3/public/`.
4. Untuk menjalankan pengujian otomatis CLI: `php tests/run_tests.php`.

## Interpretasi Keputusan
- **Murah (Rp 15.000 – Rp 25.000/kg):** Kualitas rendah (layu, cacat banyak, atau kecil). Jual cepat ke pasar grosir/olahan.
- **Sedang (Rp 22.000 – Rp 38.000/kg):** Kualitas menengah. Jual di pasar normal segera sebelum kesegaran menurun.
- **Mahal (Rp 35.000 – Rp 50.000/kg):** Kualitas prima. Tawarkan ke pasar premium atau supermarket.