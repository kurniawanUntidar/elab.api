# ELab API

Backend API untuk **Sistem Informasi Laboratorium Fakultas Teknik Universitas Tidar (ELab FT)**.
Dibangun dengan [CodeIgniter 4](https://codeigniter.com) dan otentikasi berbasis JWT serta
[myth/auth](https://github.com/lonnieezell/myth-auth).

## Stack

- PHP >= 8.2
- CodeIgniter 4
- MySQL
- Composer
- JWT (`firebase/php-jwt`)
- Myth:Auth

## Instalasi

```bash
cd elab.api
composer install
cp env .env
```

Sesuaikan file `.env` dengan konfigurasi database, `baseURL`, dan `ELAB_KEY` untuk JWT.

## Menjalankan Migrasi

```bash
php spark migrate -n Myth\\Auth
php spark migrate
```

## Menjalankan Server

```bash
php -S localhost:8090 -t public vendor/codeigniter4/framework/system/rewrite.php
```

## Endpoint Penting

| Method | Endpoint | Keterangan |
|--------|----------|------------|
| POST   | `/register` | Registrasi pengguna baru |
| POST   | `/login` | Login, mengembalikan JWT |
| GET    | `/me` | Data pengguna yang sedang login |
| GET    | `/` | Daftar berita publik (landing page) |

## Pengaturan Default

Akun admin bawaan tersedia:

- Email: `admin@elab.local`
- Password: `admin123`

> [!WARNING]
> Ubah password admin default sebelum deploy ke production.

## Lisensi

MIT License — ELab FT Untidar 2026.
