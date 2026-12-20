# Katalog Produk: Login dan Hak Akses di CodeIgniter 4

Tugas mata kuliah **Pemrograman Web II** (Teknik Informatika). Aplikasi katalog produk sederhana yang menerapkan **autentikasi** (login) dan **otorisasi** (hak akses per peran) dengan CodeIgniter 4.

![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7-EF4223)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4)
![Database](https://img.shields.io/badge/MySQL-MariaDB-4479A1)

## Daftar Isi

1. [Fitur](#fitur)
2. [Hak Akses](#hak-akses)
3. [Cara Menjalankan](#cara-menjalankan)
4. [Struktur dan Implementasi](#struktur-dan-implementasi)
5. [Pengaman Tambahan](#pengaman-tambahan)
6. [Pengujian](#pengujian)
7. [Keterbatasan](#keterbatasan)
8. [Catatan Keamanan Repositori](#catatan-keamanan-repositori)

## Fitur

- Tabel `users` lewat migration, password disimpan sebagai **hash** (bcrypt)
- Registrasi, login, dan logout dengan validasi dan pesan error yang jelas
- Halaman produk terkunci, hanya bisa dibuka setelah login
- Tambah, ubah, dan hapus produk **hanya untuk admin**
- Halaman 403 dan menu yang berbeda untuk tiap peran
- Admin dapat mengelola role pengguna (dengan pengaman)
- Pengaman tambahan: **throttling login** (maksimal 5 percobaan per menit per IP)
- Perlindungan **CSRF** pada semua form POST

## Hak Akses

| Fitur / Halaman | Tamu | User | Admin |
|---|---|---|---|
| Registrasi dan login | Boleh | Dialihkan ke dashboard | Dialihkan ke dashboard |
| Logout (POST) | Ditolak, ke login | Boleh | Boleh |
| Dashboard | Ditolak, ke login | Boleh | Boleh |
| Lihat daftar produk | Ditolak, ke login | Boleh | Boleh |
| Tambah, ubah, hapus produk | Ditolak, ke login | 403 | Boleh |
| Kelola pengguna / ubah role | Ditolak, ke login | 403 | Boleh |

Ada dua jenis penolakan:

- **Belum login** → dialihkan ke halaman login (autentikasi)
- **Sudah login tetapi tidak berhak** → halaman 403 (otorisasi)

## Cara Menjalankan

**Kebutuhan:** PHP 8.2+ (ekstensi `intl`, `mbstring`, `mysqlnd`), Composer, MySQL/MariaDB.

```bash
# 1. Pasang dependensi
composer install

# 2. Salin berkas konfigurasi lingkungan, lalu isi sesuai database lokalmu
cp env .env
```

```ini
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = <nama_database>
database.default.username = <user>
database.default.password = <password>
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Buat database kosong dengan nama yang sama, lalu:

```bash
# 3. Buat tabel dan isi data contoh
php spark migrate
php spark db:seed UserSeeder
php spark db:seed ProdukSeeder

# 4. (Opsional) lihat filter yang terpasang pada route
php spark routes

# 5. Jalankan server
php spark serve
```

Buka `http://localhost:8080/login`.

**Akun contoh** dibuat oleh `UserSeeder` (1 admin dan 2 user). Email dan password demo-nya ada di `app/Database/Seeds/UserSeeder.php`. Ubah sesuai keinginan, dan jangan memakai password yang juga kamu pakai di layanan lain.

## Struktur dan Implementasi

```
app/
├── Config/
│   ├── Filters.php          # alias filter: auth, role, guest + CSRF global
│   └── Routes.php           # grup route berfilter
├── Controllers/
│   ├── Auth.php             # register, login, logout
│   ├── Dashboard.php
│   ├── Produk.php           # daftar + CRUD produk
│   └── Admin/Pengguna.php   # kelola pengguna, ubah role
├── Database/
│   ├── Migrations/          # tabel users dan produk
│   └── Seeds/               # UserSeeder, ProdukSeeder
├── Filters/
│   ├── AuthFilter.php
│   ├── RoleFilter.php
│   └── GuestFilter.php
├── Models/
│   ├── UserModel.php
│   └── ProdukModel.php
└── Views/                   # layout, auth, dashboard, produk, admin, errors/html/error_403.php
```

### Tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, auto increment | Primary key |
| nama | VARCHAR(100) | |
| email | VARCHAR(120) | UNIQUE |
| password | VARCHAR(255) | Berisi hash (`$2y$...`), bukan password asli |
| role | VARCHAR(10) | Default `user` (`admin` / `user`) |
| created_at, updated_at | DATETIME | Diisi otomatis oleh model |

### Hashing otomatis di model

`UserModel` memakai callback sehingga controller cukup mengirim password biasa:

```php
protected $beforeInsert = ['hashPassword'];
protected $beforeUpdate = ['hashPassword'];

protected function hashPassword(array $data): array
{
    if (isset($data['data']['password'])) {
        $data['data']['password'] = password_hash(
            $data['data']['password'], PASSWORD_DEFAULT
        );
    }
    return $data;
}
```

> **Jebakan:** `insertBatch()` **tidak** menjalankan callback model, sehingga password tersimpan polos. Seeder memakai `insert()` per baris di dalam `foreach`. Setelah seed, semua password di tabel harus berawalan `$2y$`.

### Alur login (`Auth::attempt`)

1. **Throttling:** maksimal 5 percobaan per menit per IP
2. **Validasi input:** email valid, password wajib diisi
3. **Pencocokan:** cari user berdasarkan email, lalu `password_verify()`. Pesan error **sama** untuk "email tidak terdaftar" dan "password salah", sehingga email yang terdaftar tidak bisa ditebak
4. **Berhasil:** `session()->regenerate()` (cegah *session fixation*), lalu simpan `logged_in`, `user_id`, `nama`, `role` ke session (tanpa password) dan kembalikan pengguna ke halaman tujuan sebelumnya

Pada registrasi, role **dipaksa** `user` di server dan tidak pernah diambil dari input POST.

### Filter

| Filter | Fungsi |
|---|---|
| `AuthFilter` | Belum login → simpan halaman tujuan (khusus GET), alihkan ke `/login` |
| `RoleFilter` | Role tidak cocok → HTTP **403** |
| `GuestFilter` | Sudah login membuka login/register → alihkan ke `/dashboard` |

### Pemasangan filter pada route

```php
// 1) Hanya tamu
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attempt');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::store');
});

// 2) Harus login
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('logout', 'Auth::logout');
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('produk', 'Produk::index');
});

// 3) Harus login DAN admin
$routes->group('', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('produk/tambah', 'Produk::tambah');
    $routes->post('produk/simpan', 'Produk::simpan');
    $routes->get('produk/ubah/(:num)', 'Produk::ubah/$1');
    $routes->post('produk/update/(:num)', 'Produk::update/$1');
    $routes->post('produk/hapus/(:num)', 'Produk::hapus/$1');
    $routes->get('admin/pengguna', 'Admin\Pengguna::index');
    $routes->post('admin/pengguna/(:num)/role', 'Admin\Pengguna::ubahRole/$1');
});
```

> Menyembunyikan tombol hanyalah kenyamanan. **Keamanan ada pada filter di route.** Tombol Hapus tidak tampil untuk user biasa, dan POST langsung ke `/produk/hapus/1` tetap mendapat 403.

### Pengaman pada pengelolaan role

- **Whitelist role:** hanya `admin` atau `user` yang diterima
- Admin **tidak bisa mengubah role dirinya sendiri** (agar tidak terkunci)
- **Role admin dikunci:** halaman ini hanya bisa menaikkan user menjadi admin, tidak bisa menurunkan admin lain. Ini menutup celah ketika admin baru menurunkan admin asli lalu menjadikan dirinya satu-satunya admin

## Pengaman Tambahan

**Throttling login** memakai `service('throttler')` bawaan CodeIgniter 4: maksimal 5 percobaan per menit per alamat IP. Jika terlampaui, pengguna melihat pesan "Terlalu banyak percobaan" beserta sisa waktu tunggu. Fitur ini mempersulit serangan tebak password (*brute force*).

Kekurangannya, pembatasan per IP dapat ikut memblokir pengguna lain yang berbagi IP yang sama (misalnya satu laboratorium). Alternatifnya adalah kunci kombinasi IP + email, tetapi itu memungkinkan seseorang mengunci akun orang lain dengan sengaja.

Catatan teknis: alamat IP lokal bisa terbaca sebagai IPv6 (`::1`) yang mengandung karakter `:`, terlarang pada kunci cache CodeIgniter. Solusinya, IP di-hash dulu agar kunci hanya berisi huruf dan angka:

```php
$throttler->check('login-' . md5($this->request->getIPAddress()), 5, MINUTE);
```

## Pengujian

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Tamu membuka `/dashboard` | Dialihkan ke login dengan pesan |
| 2 | Registrasi: email kembar, password pendek, konfirmasi berbeda | Tiga error validasi sekaligus |
| 3 | Registrasi berhasil | Role otomatis `user`, password berhash |
| 4 | Login: password salah dan email tidak terdaftar | Pesan error identik |
| 5 | Login salah berulang dengan cepat | "Terlalu banyak percobaan" |
| 6 | Login benar | Masuk ke dashboard / halaman tujuan |
| 7 | User membuka `/produk` | Daftar tampil tanpa tombol aksi |
| 8 | User membuka `/admin/pengguna` dan `/produk/tambah` | 403 |
| 9 | User mengirim POST langsung ke `/produk/hapus/1` | 403, produk tidak terhapus |
| 10 | Admin menambah, mengubah, menghapus produk | Berhasil |
| 11 | Admin menaikkan user menjadi admin | Role diperbarui |
| 12 | Admin mengubah role akun admin, diri sendiri, atau nilai role tidak valid | Ditolak |
| 13 | Logout lalu membuka `/dashboard` | Dialihkan ke login |
| 14 | Sudah login lalu membuka `/login` | Dialihkan ke dashboard |

### Cuplikan layar

<table>
  <tr>
    <td width="50%"><img src="docs/img/regis-error.png" alt="Registrasi error" width="100%" /></td>
    <td width="50%"><img src="docs/img/login-gagal.png" alt="Login gagal" width="100%" /></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/img/403.png" alt="Halaman 403" width="100%" /></td>
    <td width="50%"><img src="docs/img/dashboard-admin.png" alt="Dashboard admin" width="100%" /></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/img/kelola-pengguna.png" alt="Kelola pengguna (admin)" width="100%" /></td>
    <td width="50%"><img src="docs/img/spark-routes.png" alt="Hasil php spark routes" width="100%" /></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/img/adminDaftarProduk.png" alt="Daftar produk (admin)" width="100%" /></td>
    <td width="50%"><img src="docs/img/terlaluBanyakPercobaan.png" alt="Terlalu banyak percobaan" width="100%" /></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/img/userStructure.png" alt="Struktur tabel user" width="100%" /></td>
    <td width="50%"><img src="docs/img/userProduk.png" alt="Daftar produk (user)" width="100%" /></td>
  </tr>
</table>

## Keterbatasan

- Role disalin ke session saat login. Jika admin mengubah role seorang user yang sedang login, session user itu masih berisi role lama sampai ia login ulang. Perbaikannya: baca role dari database pada setiap request.
- Throttling per IP dapat memblokir pengguna yang berbagi IP yang sama.
- Role admin hanya bisa diturunkan langsung lewat database.

## Lisensi

Hanya untuk keperluan pembelajaran.
