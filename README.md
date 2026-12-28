# Portal Pemerintah Kota Padangsidimpuan

Website Portal Pemerintah Kota Padangsidimpuan merupakan proyek pengembangan dan redesign website berbasis web yang bertujuan meningkatkan kualitas penyajian informasi publik serta mempermudah pengelolaan konten digital pemerintah daerah.

Proyek ini dikembangkan menggunakan Laravel dengan dukungan basis data MySQL dan antarmuka berbasis HTML, CSS, serta JavaScript.

## Fitur Utama

### Halaman Publik

- Halaman utama dengan tampilan yang diperbarui.
- Informasi berita Pemerintah Kota Padangsidimpuan.
- Informasi agenda kegiatan.
- Galeri dokumentasi kegiatan.
- Fitur Lightbox untuk melihat foto.
- Halaman informasi publik.
- Informasi Organisasi Perangkat Daerah (OPD).
- Halaman PPID dan informasi terkait.
- Navigasi dan informasi kontak.

### Halaman Administrator

- Login administrator.
- Dashboard pengelolaan website.
- Pengelolaan berita.
- Pengelolaan agenda kegiatan.
- Pengelolaan galeri foto.
- Pengelolaan informasi publik.
- Pengelolaan data OPD.
- Pengaturan informasi website.
- Validasi data dan pengelolaan unggahan.

## Teknologi yang Digunakan

| Teknologi          | Versi                         |
| ------------------ | ----------------------------- |
| Laravel            | 13.23.0                       |
| PHP                | 8.3.30                        |
| MySQL              | 8.4.3                         |
| Bootstrap Icons    | 1.11.3                        |
| HTML               | HTML5                         |
| CSS                | CSS3                          |
| JavaScript         | ES6+                          |
| Laragon            | Lingkungan pengembangan lokal |
| Visual Studio Code | Code editor                   |

## Struktur Proyek

```text
portal-padangsidimpuan/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── public/
│   └── assets/
│       ├── css/
│       ├── images/
│       └── js/
├── resources/
│   └── views/
│       ├── admin/
│       ├── home/
│       ├── layouts/
│       └── partials/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
└── package.json
```

## Persyaratan Sistem

Sebelum menjalankan proyek, pastikan perangkat telah memiliki:

- PHP 8.3 atau lebih baru yang kompatibel.
- Composer.
- MySQL 8.x.
- Node.js dan NPM.
- Git.

## Instalasi dan Konfigurasi

### 1. Clone Repository

```bash
git clone https://github.com/nw4nnn/portal-pemerintah-kota-padangsidimpuan.git
```

### 2. Masuk ke Folder Proyek

```bash
cd portal-pemerintah-kota-padangsidimpuan
```

### 3. Instal Dependensi Laravel

```bash
composer install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Pada Windows Command Prompt:

```bash
copy .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Konfigurasi Database

Buat database MySQL dengan nama:

```text
portal_padangsidimpuan
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portal_padangsidimpuan
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL pada perangkat masing-masing.

### 7. Jalankan Migration

```bash
php artisan migrate
```

### 8. Buat Storage Link

```bash
php artisan storage:link
```

### 9. Instal Dependensi Frontend

```bash
npm install
```

### 10. Build Frontend

```bash
npm run build
```

### 11. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Catatan

- File `.env` tidak disertakan dalam repository karena berisi konfigurasi lokal dan informasi sensitif.
- Pastikan database sudah dibuat sebelum menjalankan migration.
- File gambar dan dokumen yang diunggah pengguna perlu dikelola melalui mekanisme Laravel Storage.
- Akun administrator harus disiapkan melalui mekanisme pengelolaan akun yang tersedia pada aplikasi.
- Proyek ini menggunakan lingkungan pengembangan lokal dan memerlukan konfigurasi tambahan sebelum diterapkan pada server produksi.

## Pengembang

**Najwan Zuhdi**

Mahasiswa Sistem Informasi  
STT Terpadu Nurul Fikri

Proyek pengembangan website dalam kegiatan magang di Dinas Komunikasi dan Informatika Kota Padangsidimpuan.

## Repository

GitHub:  
https://github.com/nw4nnn/portal-pemerintah-kota-padangsidimpuan