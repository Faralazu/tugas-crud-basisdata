# CRUD Sistem Informasi Perpustakaan (PHP, Python Flask, Node.js + Express)

Implementasi studi kasus **Sistem Informasi Perpustakaan** (`db_perpustakaan`) untuk tugas Mata Kuliah Basis Data menggunakan tiga pendekatan teknologi dengan fitur yang setara:

1. **PHP Native** (`perpus-php/`) — koneksi PDO, *server-side rendering* (SSR)
2. **Python (Flask)** (`perpus-flask/`) — koneksi PyMySQL + template Jinja2, *server-side rendering* (SSR)
3. **JavaScript (Node.js + Express)** (`perpus-js/`) — connection pool `mysql2/promise`, REST API JSON + vanilla JS `fetch()`, *client-side rendering* (CSR)

---

## Struktur Proyek

```text
.
├── db_perpustakaan.sql        # Skrip SQL skema & data awal (InnoDB)
├── .gitignore
├── README.md
├── screenshots/
│   ├── php/                   # Tangkapan layar aplikasi PHP Native
│   ├── flask/                 # Tangkapan layar aplikasi Python Flask
│   └── js/                    # Tangkapan layar aplikasi Node.js + Express
├── perpus-php/                # Implementasi PHP Native (PDO)
├── perpus-flask/              # Implementasi Python (Flask + PyMySQL)
└── perpus-js/                 # Implementasi JavaScript (Express + mysql2)
```

---

## Persiapan Basis Data

1. Pastikan MySQL/MariaDB berjalan, lalu import skrip [db_perpustakaan.sql](db_perpustakaan.sql):

   **PowerShell (Windows):**
   ```powershell
   Get-Content "db_perpustakaan.sql" | mysql -u root -p
   ```

   **Bash / Command Prompt:**
   ```bash
   mysql -u root -p < db_perpustakaan.sql
   ```

2. Konfigurasi koneksi basis data:
   - Secara *default*, ketiga aplikasi menggunakan user `root` tanpa kata sandi (`localhost`, `db_perpustakaan`).
   - Jika MySQL lokal memakai kata sandi atau user khusus, sesuaikan di file konfigurasi lokal (tidak ikut ter-commit ke Git):
     - **PHP:** salin `perpus-php/config/local.php.example` menjadi `perpus-php/config/local.php`
     - **Flask:** salin `perpus-flask/.env.example` menjadi `perpus-flask/.env`
     - **Express:** salin `perpus-js/.env.example` menjadi `perpus-js/.env`

---

## Cara Menjalankan Aplikasi

### 1. PHP Native (`perpus-php/`)

Jika menggunakan **PHP CLI** (bawaan atau portable):
```powershell
php -S localhost:8000 -t perpus-php
```
*(Jika memakai PHP portable tanpa `php.ini` global, aktifkan `pdo_mysql` via flag `-d extension_dir="<path>\ext" -d extension=pdo_mysql`).*

Buka: **http://localhost:8000**

*(Jika dijalankan di Apache XAMPP/Laragon di folder `htdocs/perpus-php`, ubah `BASE_URL` di `perpus-php/config/config.php` menjadi `'/perpus-php'`).*

### 2. Python Flask (`perpus-flask/`)

```powershell
cd perpus-flask
python -m venv venv
venv\Scripts\activate
pip install -r requirements.txt
python app.py
```

Buka: **http://127.0.0.1:5000**

### 3. JavaScript Node.js + Express (`perpus-js/`)

Salin `.env.example` menjadi `.env` (sesuaikan kredensial DB bila perlu), lalu jalankan:
```powershell
cd perpus-js
npm install
npm start
```

Buka: **http://localhost:3000**

---

## Perbandingan Ketiga Pendekatan

| Aspek | PHP Native | Python Flask | JavaScript (Node.js + Express) |
| :--- | :--- | :--- | :--- |
| **Rendering** | Server (HTML) | Server (HTML, Jinja2) | Browser (JSON + JS `fetch()`) |
| **Routing** | Satu URL = satu file `.php` | Dekorator `@bp.route` (Blueprint) | `express.Router()` |
| **Akses DB** | PDO (`ATTR_EMULATE_PREPARES = false`) | PyMySQL (`DictCursor`) | `mysql2/promise` (connection pool) |
| **Placeholder** | `?` atau `:nama` | `%s` | `?` |
| **Escape HTML** | Manual (`htmlspecialchars`) | Otomatis (Jinja2) | Manual (`escapeHtml`) |
| **Transaksi** | `$pdo->beginTransaction()` | `conn.commit()` / `rollback()` | `conn.beginTransaction()` pada pool |
| **Cara Jalankan** | `php -S localhost:8000` / Apache | `python app.py` / `flask run` | `npm start` / `npm run dev` |

---

## Skenario Pengujian (14 Langkah)

| No | Langkah | Hasil yang Diharapkan |
| :-: | :--- | :--- |
| 1 | Buka halaman Buku | Tabel menampilkan 7 buku (`B001`–`B007`) |
| 2 | Cari kata kunci `munir` | Tampil 2 buku: `B003` dan `B007` |
| 3 | Tambah buku `B008` *Pemrograman Web Lanjut*, stok `5` | Pesan sukses; `B008` muncul di tabel |
| 4 | Tambah lagi buku dengan ID `B008` | Ditolak: *"ID buku sudah digunakan"* (error `1062`) |
| 5 | Tambah buku dengan ID `X1` | Ditolak validasi: format ID harus `Bxxx` |
| 6 | Edit `B008`, ubah stok menjadi `8` | Pesan sukses; stok `B008 = 8`; ID tidak dapat diubah |
| 7 | Hapus `B008` | Pesan sukses; `B008` hilang dari tabel |
| 8 | Hapus `B001` | Ditolak: buku memiliki riwayat peminjaman (error `1451`) |
| 9 | Buka halaman Peminjaman | Tampil 12 transaksi (`INNER JOIN` anggota & buku) |
| 10 | Pilih filter status `dipinjam` | Hanya transaksi berstatus dipinjam yang tampil |
| 11 | Catat peminjaman: Nadia Putri (`A006`) meminjam `B007` | Transaksi baru `dipinjam`; stok `B007` turun `7 -> 6` |
| 12 | Klik **Kembalikan** pada transaksi no. 11 | Status `kembali`, `tgl_kembali = hari ini`, stok `B007` kembali `7` |
| 13 | Pinjamkan `B006` (stok `2`) dua kali | Stok `B006` menjadi `0` dan hilang dari dropdown buku |
| 14 | Hapus salah satu transaksi `B006` yang masih dipinjam | Transaksi terhapus; stok `B006` bertambah `1` |

---

## Tangkapan Layar (Screenshots)

Seluruh 14 skenario pengujian dijalankan berurutan pada masing-masing aplikasi mulai dari kondisi basis data awal (`db_perpustakaan.sql`).

### Ringkasan Tampilan Utama

| Aplikasi | Halaman Buku | Halaman Peminjaman |
| :--- | :---: | :---: |
| **PHP Native** | ![PHP Buku](screenshots/php/01-daftar-buku.png) | ![PHP Peminjaman](screenshots/php/09-daftar-peminjaman.png) |
| **Python (Flask)** | ![Flask Buku](screenshots/flask/01-daftar-buku.png) | ![Flask Peminjaman](screenshots/flask/09-daftar-peminjaman.png) |
| **Node.js + Express** | ![JS Buku](screenshots/js/01-daftar-buku.png) | ![JS Peminjaman](screenshots/js/09-daftar-peminjaman.png) |

<details>
<summary><strong>1. PHP Native — Seluruh 14 Skenario Pengujian (klik untuk buka)</strong></summary>

1. Daftar Buku awal (B001–B007):  
   ![PHP Skenario 1](screenshots/php/01-daftar-buku.png)
2. Cari kata kunci `munir`:  
   ![PHP Skenario 2](screenshots/php/02-cari-munir.png)
3. Tambah buku `B008` berhasil:  
   ![PHP Skenario 3](screenshots/php/03-tambah-b008.png)
4. Tambah duplikat `B008` ditolak (error `1062`):  
   ![PHP Skenario 4](screenshots/php/04-duplikat-b008.png)
5. Tambah ID `X1` ditolak validasi format `Bxxx`:  
   ![PHP Skenario 5](screenshots/php/05-validasi-x1.png)
6. Edit `B008` stok menjadi `8`:  
   ![PHP Skenario 6](screenshots/php/06-edit-b008.png)
7. Hapus `B008` berhasil:  
   ![PHP Skenario 7](screenshots/php/07-hapus-b008.png)
8. Hapus `B001` ditolak *foreign key* (error `1451`):  
   ![PHP Skenario 8](screenshots/php/08-hapus-b001-ditolak.png)
9. Daftar Peminjaman (`INNER JOIN`, 12 transaksi):  
   ![PHP Skenario 9](screenshots/php/09-daftar-peminjaman.png)
10. Filter status `dipinjam`:  
    ![PHP Skenario 10](screenshots/php/10-filter-dipinjam.png)
11. Catat peminjaman Nadia Putri (`A006`) meminjam `B007`:  
    ![PHP Skenario 11](screenshots/php/11-pinjam-a006-b007.png)
12. Kembalikan transaksi `B007`:  
    ![PHP Skenario 12](screenshots/php/12-kembalikan-b007.png)
13. Pinjam `B006` (stok 2) dua kali hingga hilang dari dropdown:  
    ![PHP Skenario 13](screenshots/php/13-pinjam-b006-habis.png)
14. Hapus salah satu transaksi `B006` yang masih dipinjam (stok +1):  
    ![PHP Skenario 14](screenshots/php/14-hapus-transaksi-b006.png)

</details>

<details>
<summary><strong>2. Python (Flask) — Seluruh 14 Skenario Pengujian (klik untuk buka)</strong></summary>

1. Daftar Buku awal (B001–B007):  
   ![Flask Skenario 1](screenshots/flask/01-daftar-buku.png)
2. Cari kata kunci `munir`:  
   ![Flask Skenario 2](screenshots/flask/02-cari-munir.png)
3. Tambah buku `B008` berhasil:  
   ![Flask Skenario 3](screenshots/flask/03-tambah-b008.png)
4. Tambah duplikat `B008` ditolak (error `1062`):  
   ![Flask Skenario 4](screenshots/flask/04-duplikat-b008.png)
5. Tambah ID `X1` ditolak validasi format `Bxxx`:  
   ![Flask Skenario 5](screenshots/flask/05-validasi-x1.png)
6. Edit `B008` stok menjadi `8`:  
   ![Flask Skenario 6](screenshots/flask/06-edit-b008.png)
7. Hapus `B008` berhasil:  
   ![Flask Skenario 7](screenshots/flask/07-hapus-b008.png)
8. Hapus `B001` ditolak *foreign key* (error `1451`):  
   ![Flask Skenario 8](screenshots/flask/08-hapus-b001-ditolak.png)
9. Daftar Peminjaman (`INNER JOIN`, 12 transaksi):  
   ![Flask Skenario 9](screenshots/flask/09-daftar-peminjaman.png)
10. Filter status `dipinjam`:  
    ![Flask Skenario 10](screenshots/flask/10-filter-dipinjam.png)
11. Catat peminjaman Nadia Putri (`A006`) meminjam `B007`:  
    ![Flask Skenario 11](screenshots/flask/11-pinjam-a006-b007.png)
12. Kembalikan transaksi `B007`:  
    ![Flask Skenario 12](screenshots/flask/12-kembalikan-b007.png)
13. Pinjam `B006` (stok 2) dua kali hingga hilang dari dropdown:  
    ![Flask Skenario 13](screenshots/flask/13-pinjam-b006-habis.png)
14. Hapus salah satu transaksi `B006` yang masih dipinjam (stok +1):  
    ![Flask Skenario 14](screenshots/flask/14-hapus-transaksi-b006.png)

</details>

<details>
<summary><strong>3. JavaScript (Node.js + Express) — Seluruh 14 Skenario Pengujian (klik untuk buka)</strong></summary>

1. Daftar Buku awal (B001–B007):  
   ![JS Skenario 1](screenshots/js/01-daftar-buku.png)
2. Cari kata kunci `munir`:  
   ![JS Skenario 2](screenshots/js/02-cari-munir.png)
3. Tambah buku `B008` berhasil:  
   ![JS Skenario 3](screenshots/js/03-tambah-b008.png)
4. Tambah duplikat `B008` ditolak (HTTP `409 Conflict`):  
   ![JS Skenario 4](screenshots/js/04-duplikat-b008.png)
5. Tambah ID `X1` ditolak validasi (HTTP `422 Unprocessable`):  
   ![JS Skenario 5](screenshots/js/05-validasi-x1.png)
6. Edit `B008` stok menjadi `8`:  
   ![JS Skenario 6](screenshots/js/06-edit-b008.png)
7. Hapus `B008` berhasil:  
   ![JS Skenario 7](screenshots/js/07-hapus-b008.png)
8. Hapus `B001` ditolak *foreign key* (HTTP `409 Conflict`):  
   ![JS Skenario 8](screenshots/js/08-hapus-b001-ditolak.png)
9. Daftar Peminjaman (`INNER JOIN`, 12 transaksi):  
   ![JS Skenario 9](screenshots/js/09-daftar-peminjaman.png)
10. Filter status `dipinjam`:  
    ![JS Skenario 10](screenshots/js/10-filter-dipinjam.png)
11. Catat peminjaman Nadia Putri (`A006`) meminjam `B007`:  
    ![JS Skenario 11](screenshots/js/11-pinjam-a006-b007.png)
12. Kembalikan transaksi `B007`:  
    ![JS Skenario 12](screenshots/js/12-kembalikan-b007.png)
13. Pinjam `B006` (stok 2) dua kali hingga hilang dari dropdown:  
    ![JS Skenario 13](screenshots/js/13-pinjam-b006-habis.png)
14. Hapus salah satu transaksi `B006` yang masih dipinjam (stok +1):  
    ![JS Skenario 14](screenshots/js/14-hapus-transaksi-b006.png)

</details>

### Verifikasi Query MySQL Setelah Skenario 14

```sql
SELECT id_buku, judul, stok FROM buku WHERE id_buku IN ('B006', 'B007');
-- B006 | Kecerdasan Buatan   | stok = 1
-- B007 | Matematika Diskrit  | stok = 7

SELECT * FROM peminjaman ORDER BY id_pinjam DESC LIMIT 5;
-- id_pinjam 14: A001 - B006 (dipinjam)
-- id_pinjam 13: A006 - B007 (kembali, tgl_kembali = 2026-12-02)
-- id_pinjam 12: A004 - B002 (dipinjam)
-- id_pinjam 11: A003 - B006 (dipinjam)
-- id_pinjam 10: A002 - B003 (kembali)
```
