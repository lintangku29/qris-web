# 🚀 TUTORIAL LENGKAP: QRIS Dashboard
## Cara Membuka & Menjalankan Web

---

## 📁 STRUKTUR FOLDER

```
qris-web/
├── assets/
│   ├── css/
│   │   └── style.css           ← Semua styling custom
│   ├── js/
│   │   └── main.js             ← JavaScript sidebar, utils
│   └── img/
│       └── background.jpg      ← ⚠️ GANTI file ini dengan foto backgroundmu!
├── includes/
│   ├── koneksi.php             ← Konfigurasi database MySQL
│   ├── session.php             ← Cek login/session
│   └── sidebar.php             ← Komponen navigasi sidebar
├── login.php                   ← Halaman login
├── dashboard.php               ← Halaman utama (statistik + grafik)
├── tambah.php                  ← Tambah transaksi baru (CREATE)
├── riwayat.php                 ← Daftar semua transaksi (READ + DELETE)
├── edit.php                    ← Edit transaksi (UPDATE)
├── logout.php                  ← Proses logout
├── database.sql                ← File database (import ini dulu!)
└── README.md                   ← File ini
```

---

## ✅ LANGKAH 1: Install XAMPP

1. Download XAMPP di: https://www.apachefriends.org/download.html
2. Install XAMPP (pilih versi PHP 8.x)
3. Buka **XAMPP Control Panel**
4. Klik **Start** pada **Apache** → tunggu sampai hijau
5. Klik **Start** pada **MySQL** → tunggu sampai hijau

---

## ✅ LANGKAH 2: Copy File Project

1. Buka folder `C:\xampp\htdocs\` (Windows) atau `/Applications/XAMPP/htdocs/` (Mac)
2. Copy seluruh folder `qris-web` ke sana
3. Hasilnya: `C:\xampp\htdocs\qris-web\`

---

## ✅ LANGKAH 3: Import Database

### Cara A – Pakai phpMyAdmin (Mudah):
1. Buka browser, ketik: `http://localhost/phpmyadmin`
2. Klik **"New"** di sidebar kiri → buat database baru
3. Nama database: `qris_transaksi` → klik **Create**
4. Klik database `qris_transaksi` yang baru dibuat
5. Klik tab **"Import"** di menu atas
6. Klik **"Choose File"** → pilih file `database.sql` dari folder project
7. Klik tombol **"Import"** di bawah
8. Tunggu sebentar → muncul pesan **"Import has been successfully finished"**

### Cara B – Pakai MySQL Command Line:
```bash
mysql -u root -p
# (tekan Enter jika tidak ada password)
CREATE DATABASE qris_transaksi;
USE qris_transaksi;
SOURCE C:/xampp/htdocs/qris-web/database.sql;
```

---

## ✅ LANGKAH 4: Konfigurasi Koneksi Database

Buka file `includes/koneksi.php` dengan teks editor (Notepad++, VS Code, dll):

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // ← Username MySQL kamu (biasanya 'root')
define('DB_PASS', '');        // ← Password MySQL kamu (kosongkan jika tidak ada)
define('DB_NAME', 'qris_transaksi');
```

**Catatan:**
- Di XAMPP bawaan, username = `root` dan password = kosong
- Jika pakai Laragon: username = `root`, password = `root`
- Jika pakai WAMP: username = `root`, password = kosong

---

## ✅ LANGKAH 5: Ganti Background Image

1. Siapkan foto/gambar yang ingin dijadikan background
2. **Rename foto tersebut** menjadi: `background.jpg`
3. **Letakkan** di folder: `qris-web/assets/img/background.jpg`
4. Selesai! Background akan otomatis tampil

**Tips memilih background:**
- Gunakan foto gelap atau foto yang bisa ditimpa overlay biru
- Resolusi minimal 1920×1080 (Full HD)
- Format: JPG, PNG, atau WebP (rename saja ke .jpg)
- Contoh: foto kota malam, gedung, abstrak, dll

---

## ✅ LANGKAH 6: Buka di Browser

1. Buka browser (Chrome, Firefox, Edge)
2. Ketik di address bar: `http://localhost/qris-web/login.php`
3. Tekan Enter

### Login dengan akun demo:
| Username | Password | Role  |
|----------|----------|-------|
| admin    | admin123 | Admin |
| kasir1   | admin123 | Kasir |

---

## 🔧 TROUBLESHOOTING

### ❌ Error "Koneksi Database Gagal"
- Pastikan MySQL di XAMPP sudah **Start** (lampu hijau)
- Cek username & password di `koneksi.php`
- Pastikan database `qris_transaksi` sudah dibuat dan diimport

### ❌ Halaman tidak bisa dibuka / 404
- Pastikan nama foldernya `qris-web` (bukan `qris-web-main` dll)
- Pastikan Apache di XAMPP sudah **Start**
- URL yang benar: `http://localhost/qris-web/login.php`

### ❌ Background tidak muncul
- Pastikan file bernama persis `background.jpg` (bukan `background (1).jpg`)
- Pastikan ada di folder `assets/img/`
- Coba refresh paksa: Ctrl+Shift+R

### ❌ Grafik tidak muncul
- Pastikan koneksi internet aktif (Chart.js dimuat dari CDN)
- Atau download Chart.js dan simpan lokal

### ❌ Password salah saat login
- Password dummy sudah diatur sebagai: `admin123`
- Jika tetap gagal, update password langsung di database:
  ```sql
  UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE username = 'admin';
  ```
  (Hash di atas = `password`, lalu gunakan password: `password`)
  
- Atau reset password dengan hash baru via PHP:
  ```php
  echo password_hash('admin123', PASSWORD_DEFAULT);
  ```

---

## 📱 FITUR WEB

| Halaman | URL | Fungsi |
|---------|-----|--------|
| Login | `/login.php` | Autentikasi user |
| Dashboard | `/dashboard.php` | Statistik & grafik transaksi |
| Tambah | `/tambah.php` | Form input transaksi baru |
| Riwayat | `/riwayat.php` | Tabel semua transaksi + filter + CRUD |
| Edit | `/edit.php?id=X` | Form edit transaksi |
| Logout | `/logout.php` | Keluar sesi |

---

## 🗄️ STRUKTUR DATABASE

### Tabel `users`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT | Primary key auto increment |
| nama | VARCHAR(100) | Nama lengkap |
| username | VARCHAR(50) | Username unik |
| password | VARCHAR(255) | Password ter-hash (bcrypt) |
| role | ENUM | admin / kasir |

### Tabel `transaksi`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT | Primary key auto increment |
| kode_transaksi | VARCHAR(20) | Kode unik (TRX-2025-001) |
| tanggal | DATE | Tanggal transaksi |
| waktu | TIME | Jam transaksi |
| jenis | ENUM | masuk / keluar / refund |
| metode | ENUM | QRIS, GoPay, OVO, dll |
| nominal | DECIMAL(15,2) | Jumlah uang |
| keterangan | VARCHAR(255) | Deskripsi transaksi |
| status | ENUM | sukses / pending / gagal |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu terakhir diubah |

---

## 💡 TEKNOLOGI YANG DIGUNAKAN

| Teknologi | Versi | Fungsi |
|-----------|-------|--------|
| PHP | 8.x | Backend & server-side logic |
| MySQL | 8.x | Database |
| Bootstrap | 5.3.2 | CSS Framework |
| Bootstrap Icons | 1.11.3 | Icon library |
| Chart.js | 4.4.2 | Grafik & visualisasi data |
| Google Fonts | - | Typography (Plus Jakarta Sans) |

---

*QRIS Dashboard — Sistem Rekap Transaksi Digital*
*Dibuat dengan PHP + MySQL + Bootstrap 5*
