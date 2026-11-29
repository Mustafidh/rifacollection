**Rifa Collection - Sistem Web Penyewaan Busana Adat dengan Rekomendasi Algoritma Apriori**

Aplikasi web penyewaan busana adat untuk **Rifa Collection** yang mendigitalisasi pencatatan transaksi sekaligus menghadirkan sistem rekomendasi produk adaptif pada fitur keranjang belanja menggunakan **Algoritma Apriori** (*Association Rule Mining*).

**Latar Belakang & Tujuan**

Pencatatan transaksi penyewaan busana adat yang masih dilakukan secara manual membuat riwayat transaksi belum termanfaatkan secara optimal. Aplikasi ini dibangun untuk:
* Mendigitalisasi pengelolaan data produk, inventaris, dan transaksi penyewaan.
* Menganalisis pola kombinasi item busana adat yang sering disewa bersamaan menggunakan **Algoritma Apriori**.
* Memberikan rekomendasi item pelengkap secara otomatis pada halaman keranjang belanja pengguna.

**Fitur Utama**

* **Katalog & Penyewaan Busana Adat:** Menampilkan koleksi busana adat lengkap beserta detail produk dan manajemen keranjang belanja.
* **Rekomendasi Produk Adaptif (Apriori):** Menampilkan rekomendasi pasangan item yang relevan di fitur keranjang berdasarkan pola asosiasi riwayat transaksi (*Support* & *Confidence*).
* **Manajemen Transaksi & Data (Admin):** Pengelolaan katalog produk, pencatatan transaksi penyewaan secara digital, serta pemrosesan aturan asosiasi Apriori.

**Teknologi yang Digunakan**

* **Backend & Framework:** PHP, CodeIgniter 3 (Arsitektur MVC)
* **Frontend:** Bootstrap 5, JavaScript
* **Database:** MySQL
* **Metode & Algoritma:** Data Mining (KDD), Algoritma Apriori, SDLC Waterfall

**Ringkasan Hasil Pengujian & Analisis**

* **Dataset:** 108 data transaksi penyewaan historis (86 data *training* dan 22 data *testing*).
* **Pola Kombinasi Teratas:**
  1. **Jarik & Blangkon** (muncul sebanyak 6 kali dalam rekomendasi).
  2. **Lurik & Kebaya** (muncul sebanyak 3 kali dalam rekomendasi).
* **Pengujian Sistem:** Seluruh fitur pada sisi admin maupun pengguna dinyatakan **valid dan berjalan sesuai kebutuhan** berdasarkan hasil *Black Box Testing*.

**Cara Menjalankan Demo (Lokal)**

1. **Clone repositori ini** ke dalam folder `htdocs` (XAMPP) atau `www` (Laragon):
   ```bash
   git clone https://github.com
   ```
2. **Import Database:**
   * Buka `http://localhost/phpmyadmin`
   * Buat database baru (misalnya `rifa_collection`)
   * Import file `.sql` yang tersedia di dalam folder proyek.
3. **Konfigurasi Koneksi:**
   * Sesuaikan `base_url` pada `application/config/config.php`.
   * Sesuaikan nama database, username, dan password pada `application/config/database.php`.
4. **Jalankan Aplikasi:**
   * Buka browser dan akses `http://localhost/rifa-collection`

---
*Dikembangkan sebagai bagian dari penelitian skripsi penerapan Algoritma Apriori pada Sistem Web Adaptif Rifa Collection.*
