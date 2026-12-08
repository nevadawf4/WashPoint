# LaundryKu - Aplikasi Pemesanan Laundry (PHP MVC)

Aplikasi sederhana dengan arsitektur MVC native PHP (tanpa framework), 2 role: **admin** dan **pelanggan**, login satu pintu.

## Cara Menjalankan
1. Taruh folder di `htdocs` (XAMPP) atau web root lain, aktifkan `mod_rewrite`.
2. Import `database/schema.sql` ke MySQL.
3. Sesuaikan kredensial di `app/config/config.php`.
4. Buka `http://localhost/laundry/`.

Admin default: `admin@laundry.test` / `password` (ganti segera).

Tanpa Apache: `cd public && php -S localhost:8000 index.php` lalu buka `http://localhost:8000/`.

Sudah terlanjur import `schema.sql` versi lama? Jalankan `database/migrations/001_auth_upgrade.sql` (jangan import ulang, data lama aman).

## Struktur
- `public/` : front controller (`index.php`), CSS
- `app/core/` : router (App), Controller dasar, Database (PDO)
- `app/models/` : User, Service, Order
- `app/controllers/` : Home, Auth, Customer, Admin
- `app/views/` : tampilan per fitur

## Ide Pengembangan
CSRF token, CRUD layanan oleh admin, input berat aktual, riwayat/detail pesanan, notifikasi WhatsApp, laporan pendapatan.

## Autentikasi (US-01 Login Multi Role, US-03 Register)

**Alur**
- Satu halaman login untuk semua role (`/auth/login`). Setelah berhasil, pengguna diarahkan sesuai role lewat `ROLE_HOME` di `app/config/config.php`. Menambah role baru = tambah satu baris di `ROLE_HOME` + nilai ENUM `users.role`.
- Login dengan **email atau nomor WhatsApp** (`0812...`, `+62 812...`, `62812...` semuanya dikenali).
- Register (`/auth/register`) hanya membuat role `pelanggan`. Admin dibuat lewat seed/DB.
- Proteksi halaman per role: `$this->requireRole('admin')` atau `$this->requireRole(['admin','kasir'])` di constructor controller.
- Di controller/view lain: `Auth::check()`, `Auth::user()`, `Auth::id()`.

**Kontrak form untuk Front End** (nama field harus persis, semua form POST wajib menyertakan `<?= csrf_field() ?>`)

| Form | POST ke | Field |
|---|---|---|
| Login | `/auth/login` | `identifier`, `password`, `remember` (checkbox, opsional) |
| Register | `/auth/register` | `nama`, `phone`, `email`, `password`, `password_confirm`, `terms` (checkbox, wajib) |

Di view: `old('nama')` untuk mengisi ulang input, `<?= field_error('email') ?>` untuk pesan error per field. Pesan umum tampil lewat flash (sudah ada di header layout).

**Aturan validasi register**: nama 2-100 karakter; nomor seluler Indonesia (disimpan `62xxxxxxxxxx`, unik); email valid & unik; password 8-72 karakter dan harus sama dengan konfirmasi; ToS wajib dicentang.

**Keamanan**: password bcrypt, CSRF token, session ID diganti saat login, cookie sesi HttpOnly + SameSite, kunci 15 menit setelah 5x gagal (per akun + IP), "ingat perangkat" memakai token acak sekali pakai yang disimpan sebagai hash.

**Uji otomatis**: jalankan server (`php -S`) lalu `bash tests/auth_smoke.sh http://localhost:8000`.

**Belum dikerjakan**: Continue with Google dan Lupa Password (tampil di desain tetapi di luar US-01/US-03).
