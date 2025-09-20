# Aplikasi Manajemen Pasien

Aplikasi berbasis Laravel untuk mengelola data pasien dengan fitur autentikasi, pengelolaan profil, dan upload avatar.

## Akun Demo

- Email: `admin123@pkuwsb.id`
- Password: `Admin123`
- Catatan: Email wajib menggunakan domain `@pkuwsb.id`.

## Fitur

- Login, Register, Logout
- Profil: ubah nama, email, dan unggah avatar (file gambar)
- Pasien: daftar, tambah, edit, hapus, detail, pencarian & filter sederhana
- UI bersih dengan warna hover konsisten dan sticky footer

## Kebutuhan Sistem

- PHP 8.2+
- Composer
- MySQL
- Node.js (opsional untuk build aset)

## Langkah Instalasi

1) Instal dependensi
```bash
composer install
```

2) Siapkan environment
```bash
cp .env.example .env
php artisan key:generate
```

3) Konfigurasi MySQL di `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=patient_management
DB_USERNAME=root
DB_PASSWORD=your_password
```
Buat database `patient_management` di MySQL sebelum migrasi.

4) Migrasi dan seeding (membuat akun demo di atas)
```bash
php artisan migrate --seed
```

5) Link storage (untuk menampilkan avatar)
```bash
php artisan storage:link
```

6) Jalankan server
```bash
php artisan serve
```
Akses: `http://127.0.0.1:8000`

## Catatan Teknis

- Avatar disimpan di `storage/app/public/avatars` dan diakses via `public/storage/avatars`.
- Setelah update profil, data sesi diperbarui agar tampilan header langsung sinkron.
- Validasi: email harus `@pkuwsb.id`, password minimal 7 karakter mengandung huruf besar, huruf kecil, dan angka.

## Testing
```bash
php artisan test
```

## Upload ke GitHub (Public)
1) Buat repository public di GitHub.
2) Push kode:
```bash
git remote add origin https://github.com/<username>/<repo>.git
git add .
git commit -m "Rilis publik"
git push -u origin main
```
