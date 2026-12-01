<p align="center">
  <img src="public/favicon.svg" alt="Starter MVC" width="110">
</p>

<h1 align="center">Starter MVC</h1>

<p align="center">
  <strong>Dashboard web + REST API dalam satu project Laravel</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Inertia-3-9553E9?logo=inertia&logoColor=white" alt="Inertia 3">
  <img src="https://img.shields.io/badge/React-19-61DAFB?logo=react&logoColor=black" alt="React 19">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/license-MIT-22c55e" alt="MIT License">
</p>

<!--
  SCREENSHOT — hapus tanda komentar ini setelah file gambar ada di docs/images/.
  Gambar otomatis mengikuti mode terang/gelap GitHub pembaca.

<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="docs/images/dashboard-dark.png">
    <img src="docs/images/dashboard.png" alt="Tampilan dashboard Starter MVC" width="900">
  </picture>
</p>
-->

---

Starter kit aplikasi yang menyatukan **dashboard web** dan **REST API untuk mobile/integrasi** dalam satu project Laravel. Business logic ditulis sekali (Form Request → Action/QueryService → Model → Resource), lalu dipakai bersama oleh halaman admin dan endpoint `/api/v1`.

Sudah tersedia: autentikasi lengkap (termasuk 2FA dan token multi-device), role & permission yang diatur dari UI, menu dinamis, data table server-side, dan **CRUD generator** yang menghasilkan kode Laravel + React (termasuk REST API-nya) untuk tabel MySQL maupun di database lain.

---

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Tampilan & UI](#tampilan--ui)
- [Tech Stack & Library](#tech-stack--library)
- [Arsitektur](#arsitektur)
- [Persyaratan](#persyaratan)
- [Instalasi](#instalasi)
- [Akun Demo](#akun-demo)
- [Perintah yang Sering Dipakai](#perintah-yang-sering-dipakai)
- [REST API](#rest-api)
- [Struktur Folder](#struktur-folder)
- [Testing & Kualitas Kode](#testing--kualitas-kode)

---

## Fitur Utama

### Autentikasi & keamanan

- Login, register, lupa password, verifikasi email, dan **Two-Factor Authentication** (TOTP + recovery code) lewat Laravel Fortify.
- **Token API multi-device** (Sanctum): daftar device aktif, logout per device atau semua device, token otomatis dicabut saat password diganti atau akun dinonaktifkan, token punya masa berlaku, dan ada rate limiting.
- Akun bisa **dinonaktifkan** tanpa dihapus.
- URL admin bersih: filter disimpan di session, dan id memakai **ULID** sehingga tidak bisa ditebak.

### Otorisasi (RBAC)

- Role & permission berbasis `spatie/laravel-permission`, ditegakkan lewat **Policy** di server, bukan sekadar disembunyikan di React.
- **Matriks Access Control** (permission × role) yang langsung tersimpan saat diklik.
- RBAC API memakai permission yang sama dengan web, ditambah `api.access` per role sebagai pintu masuk.

### Menu dinamis

- Menu **sidebar dashboard** dan **navbar website** disimpan di database dan dikelola dari *Administration → Menus*.
- Submenu (2 tingkat), ikon, urutan **drag & drop**, dan visibilitas per role.
- **Pratinjau sidebar per role** ("View as staff") lengkap dengan alasan kenapa sebuah menu tersembunyi.

### CRUD generator

- Membuat migration, Model, Factory, Policy, Form Request, Controller, halaman React, dan feature test, baik dari form menu maupun dari terminal.
- Mendukung **tabel baru** atau **tabel yang sudah ada**.
- **Master–detail**: satu header dengan hingga 5 tabel detail, disimpan dalam satu transaksi.
- Opsi **REST API**: bisa digenerate bersamaan, API saja, atau ditambahkan ke modul yang sudah ada.
- Hasilnya adalah kode biasa yang bisa dibaca, diubah, dan di-commit. Generator hanya aktif di environment development.

### Modul contoh

| Modul | Yang didemonstrasikan |
| --- | --- |
| **Users / Roles / Permissions** | CRUD lengkap dengan pola arsitektur project |
| **Kategori** | Satu business logic, dua interface (web + API) |
| **Produk** | Search, filter, sort, cursor pagination, PATCH, import Excel, ekspor Excel & PDF |
| **Dashboard** | Statistik nyata yang hanya dihitung bila user berhak melihatnya |

---

## Tampilan & UI

UI dengan **shadcn/ui** (komponen Radix UI + Tailwind CSS v4).

<!--
  GALERI — hapus tanda komentar ini setelah file gambar ada di docs/images/.

| Login | Dashboard |
| --- | --- |
| ![Login](docs/images/login.png) | ![Dashboard](docs/images/dashboard.png) |
| **Data table (Produk)** | **Manajemen menu (drag & drop)** |
| ![Produk](docs/images/products.png) | ![Menu](docs/images/menus.png) |
| **Access Control** | **CRUD generator** |
| ![Access Control](docs/images/access-control.png) | ![CRUD generator](docs/images/crud-generator.png) |
-->

### Sistem desain

| Aspek | Detail |
| --- | --- |
| **Warna brand** | Indigo, didefinisikan sebagai *design token* `oklch()` di [`resources/css/app.css`](resources/css/app.css). Ganti satu variabel, maka seluruh aplikasi ikut berubah. |
| **Token status** | `success` (hijau) dan `warning` (kuning), tersedia sebagai class Tailwind (`bg-success`, `text-warning`). |
| **Tema** | Light, Dark, dan System. Bisa diganti dari tombol di header atau dari *Settings → Appearance*. Tidak ada kedipan putih saat halaman dimuat dalam mode gelap. |
| **Ikon** | Lucide (juga dipakai untuk ikon menu dinamis) |
| **Format** | Tanggal dalam format Indonesia (`10 Nov 2026`, `3 hari yang lalu`) |

### Layout

- **Dashboard** 
- **Halaman auth**
- **Website publik**

### Pola halaman admin

Setiap halaman admin memakai komponen yang sama, jadi modul baru (termasuk hasil generator) otomatis tampil seragam:

```
┌──────────────────────────────────────────────────────────┐
│ [ikon] Produk                                            │  ← PageHeader
│        Kelola katalog produk.                            │
├──────────────────────────────────────────────────────────┤
│ [+ Tambah]  [ Cari...        ]  [Filter ▾]  [25 / hal ▾] │  ← toolbar
├────┬───────────────┬──────────┬──────────┬───────────────┤
│ ⋯  │ NAMA ↑        │ KATEGORI │ STATUS   │ DIBUAT        │  ← DataTable
├────┼───────────────┼──────────┼──────────┼───────────────┤
│ ⋯  │ Kopi Arabika  │ Minuman  │ ● Aktif  │ 3 hari lalu   │
├────┴───────────────┴──────────┴──────────┴───────────────┤
│                                  ‹  1  2  3  ›           │  ← Pagination
└──────────────────────────────────────────────────────────┘
```

- Kolom aksi `⋯` ada di paling kiri, dan tombol **Tambah** berada di kiri kolom pencarian.
- Sort, search (dengan debounce), filter, dan pagination diproses **di server** (TanStack Table v9).
- Tersedia komponen siap pakai: `PageHeader`, `DataTable`, `RowActions`, `StatusBadge`, `UserIdentity`/`UserAvatar`, `EmptyState`, `ConfirmDialog`, `Pagination`, serta notifikasi toast (Sonner) dari flash message Laravel.
- Hook `useCan()` untuk menampilkan tombol sesuai permission, yang juga tetap dicek ulang oleh Policy di server.

---

## Tech Stack & Library

### Backend

| Library | Versi | Kegunaan |
| --- | --- | --- |
| [Laravel](https://laravel.com) | 13 | Framework utama |
| PHP | 8.3 | Runtime |
| [Inertia.js (Laravel)](https://inertiajs.com) | 3 | Menghubungkan controller Laravel dengan halaman React tanpa membuat API terpisah |
| [Laravel Fortify](https://laravel.com/docs/fortify) | 1.x | Backend autentikasi web (login, register, 2FA, reset password) |
| [Laravel Sanctum](https://laravel.com/docs/sanctum) | 4 | Session web dan Bearer token untuk API |
| [Laravel Wayfinder](https://github.com/laravel/wayfinder) | 0.1 | Route Laravel di-generate menjadi fungsi TypeScript yang type-safe |
| [spatie/laravel-permission](https://spatie.be/docs/laravel-permission) | 8 | Role & permission |

### Frontend

| Library | Versi | Kegunaan |
| --- | --- | --- |
| [React](https://react.dev) + [TypeScript](https://www.typescriptlang.org) | 19 / 5 | UI, dengan React Compiler aktif |
| [@inertiajs/react](https://inertiajs.com) | 3 | Routing halaman, form, dan shared props |
| [Tailwind CSS](https://tailwindcss.com) | 4 | Styling berbasis utility class dan design token |
| [shadcn/ui](https://ui.shadcn.com) + [Radix UI](https://www.radix-ui.com) | – | Komponen aksesibel (dialog, dropdown, select, sidebar, dll.) |

### Database & tooling

| Komponen | Kegunaan |
| --- | --- |
| **MySQL 8.4** (InnoDB) | Database aplikasi: users, roles, menus, data non-kritikal |
| **SQL Server** (opsional) | butuh ekstensi `pdo_sqlsrv` |
| **pnpm** | Package manager JavaScript |

---

## Arsitektur

```mermaid
flowchart LR
    Browser -->|session| WebRoutes[routes/web.php<br/>routes/admin.php]
    Mobile[Mobile / pihak ketiga] -->|Bearer token| ApiRoutes[routes/api/v1.php]

    WebRoutes --> WebCtrl[Controller Web<br/>Admin/ · Inertia]
    ApiRoutes --> ApiCtrl[Controller API<br/>Api/V1/ · JSON]

    subgraph Shared[Dipakai bersama Web & API]
        Req[Form Request<br/>Index… · Save…<br/>validasi + Policy]
        Query[QueryService<br/>baca: search · sort · paginate]
        Action[Action<br/>tulis: Create · Update · Delete]
        Model[Eloquent Model]
        Res[API Resource<br/>bentuk data]
    end

    WebCtrl --> Req
    ApiCtrl --> Req
    Req --> Query
    Req --> Action
    Query --> Model
    Action --> Model
    Model --> MySQL[(MySQL)]
    Model --> SQLSRV[(SQL Server)]
    Model --> Res

    Res --> Page[Halaman React<br/>via Inertia]
    Res --> Json[Response JSON<br/>format seragam]
```

Alur satu request:

```
Request → Form Request (validasi + Policy) → Controller (tipis)
        → QueryService (baca) / Action (tulis) → Model → Resource → Inertia | JSON
```

- **Satu business logic, dua interface.** Controller Web dan API memakai Form Request, Action, QueryService, dan Resource yang **sama**. Yang berbeda hanya bentuk response: halaman Inertia vs JSON.
- **Controller tipis.** Controller hanya menerima request, memanggil Action/QueryService, lalu memilih bentuk response. Tidak ada query atau aturan bisnis di dalamnya.
- **Form Request** menangani validasi sekaligus otorisasi: `Index<Model>Request` untuk query string daftar (`?search=`, `?sort=`, `?per_page=`), `Save<Model>Request` untuk tambah/ubah.
- **QueryService** (`app/Services/<Model>/`) memegang query baca: kolom pencarian, whitelist sort (`SORTS`), sort bawaan, dan pilihan `per_page`. Menambah filter di sini otomatis berlaku untuk Web dan API.
- **Action** (`app/Actions/<Model>/`) memegang operasi tulis. Untuk master–detail, header dan semua baris detail disimpan dalam **satu transaksi** pada koneksi database model tersebut (MySQL atau SQL Server). Baris detail juga lewat Action detail yang sama dengan halaman detail.
- **Resource** (`app/Http/Resources/V1/`) menentukan kolom yang keluar, baik ke halaman React maupun ke JSON API. Kolom yang tidak ditulis di Resource tidak pernah sampai ke browser.
- **CRUD generator menghasilkan pola yang sama.** Setiap modul hasil generator langsung mendapat Form Request, QueryService, Action, Resource, dan controller tipis. Stub-nya ada di `stubs/crud/`.
- Semua response API memakai format JSON yang seragam, baik untuk sukses maupun error. Error 500 tidak membocorkan detail server.

---

## Persyaratan

- PHP **8.3** dengan ekstensi standar Laravel (`pdo_mysql`, `mbstring`, `openssl`, `gd`, `zip`, …)
- Composer 2
- Node.js 22+ dan **pnpm**
- MySQL 8.4 (konfigurasi default memakai port **3308**, sesuaikan di `.env`)
- *(Opsional)* SQL Server + ekstensi `pdo_sqlsrv`

## Instalasi

```bash
git clone https://github.com/<akun>/starter-mvc.git
cd starter-mvc

# 1. Dependensi
composer install
pnpm install

# 2. Environment
cp .env.example .env
php artisan key:generate
#    → atur DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env

# 3. Database + data demo
php artisan migrate --seed

# 4. Jalankan semua proses development (server Laravel, Vite, dll.) sekaligus
composer dev
```

Buka `http://localhost:8000`.

> Di Windows, pastikan `C:\Windows\System32` ada di `PATH` supaya `composer dev` bisa berjalan.

**Koneksi Database lain (opsional):** isi variabel `SQLSRV_DB_*` di `.env` (dipakai koneksi `sqlserver` di `config/database.php`), lalu cek koneksinya dengan `php artisan sqlserver:check`.

## Akun Demo

Akun berikut dibuat oleh seeder. Password semua akun: `password`.

| Email | Role |
| --- | --- |
| `admin@example.com` | admin |
| `staff@example.com` | staff |
| `customer@example.com` | customer |

> Ganti atau hapus akun demo ini sebelum dipakai di production.

## Perintah yang Sering Dipakai

| Perintah | Fungsi |
| --- | --- |
| `composer dev` | Menjalankan semua proses development |
| `pnpm build` | Build aset production |
| `php artisan make:crud` | CRUD generator dari terminal (`--api`, `--api-only`) |
| `php artisan crud:api <tabel>` | Menambahkan REST API ke modul hasil generator |
| `php artisan crud:remove <tabel>` | Menghapus modul hasil generator |
| `php artisan make:ulid-migration` | Menambahkan kolom ULID ke tabel |
| `php artisan sqlserver:check` | Mengecek koneksi SQL Server (`--table=<nama>` untuk cek izin tabel) |

## REST API

- Base URL: `/api/v1`, dengan autentikasi `Authorization: Bearer <token>`
- Dokumentasi interaktif (OpenAPI, Scramble): **`/docs/api`**
- Token didapat dari `POST /api/v1/auth/login` (dibatasi 5 percobaan per menit untuk tiap kombinasi email + IP). Role user harus memiliki permission `api.access`.

## Struktur Folder

```
app/
├── Actions/<Model>/    Operasi tulis: Create · Update · Delete (dipakai web & API)
├── Console/Commands/   make:crud, crud:api, crud:remove, sqlserver:check, …
├── Enums/              RoleName, PermissionName, MenuLocation
├── Exceptions/         BusinessException + renderer error API
├── Http/
│   ├── Controllers/    Api/V1/ (JSON) · Admin/ & <Fitur>/ (Inertia), tipis
│   ├── Requests/       Form Request: Index… (daftar) · Save… (tambah/ubah)
│   └── Resources/V1/   Resource: bentuk data untuk halaman React & JSON
├── Policies/           Otorisasi per model
└── Services/           <Model>/…QueryService (query baca) · Crud (generator) · Catalog (import/ekspor)
resources/
├── css/app.css         Design token & tema
└── js/
    ├── components/     ui/ (shadcn) · admin/ (form modul) · data-table/
    ├── hooks/          useCan, useAppearance, useTableQuery, …
    ├── layouts/        app (sidebar/header) · auth · settings
    └── pages/          admin/ · auth/ · settings/ · dashboard · welcome
routes/                 web · admin · settings · api/v1 · generated
stubs/crud/             Template kode CRUD generator (controller, action, query-service, …)
```

---

## Fungsi Folder

### Folder di repository

| Folder | Fungsi |
| --- | --- |
| `app/` | Kode utama aplikasi (PHP): Controller, Form Request, Action, QueryService, Model, Policy, Resource, Enum, dan perintah Artisan. Hampir semua business logic ada di sini. |
| `bootstrap/` | Proses awal Laravel saat dijalankan (`app.php`: daftar route, middleware, exception handler). Subfolder `cache/` berisi cache yang dibuat otomatis oleh framework. |
| `config/` | Konfigurasi aplikasi, mis. `database.php` (koneksi MySQL, SQL Server, PostgreSQL) dan `crud.php` (pengaturan CRUD generator). Nilainya diambil dari `.env`. |
| `database/` | `migrations/` (struktur tabel), `seeders/` (data awal & akun demo), `factories/` (data palsu untuk test), `sql/` (skrip SQL mentah, mis. stored procedure). |
| `public/` | Satu-satunya folder yang boleh diakses langsung dari browser: `index.php`, favicon, dan hasil build aset (`build/`). Arahkan *document root* web server ke sini. |
| `resources/` | Kode tampilan: halaman & komponen React/TypeScript (`js/`), style & tema Tailwind (`css/`), gambar yang ikut di-build (`images/`), dan template Blade root untuk Inertia (`views/`). |
| `routes/` | Daftar URL: `web.php`, `admin.php`, `settings.php` (halaman web), `api.php` → `api/v1.php` (REST API), `generated.php` (route modul hasil CRUD generator), dan `console.php` (perintah & jadwal Artisan). |
| `storage/` | File yang dibuat saat aplikasi berjalan: upload, log, cache, session. `storage/app/crud/*.json` adalah catatan modul hasil CRUD generator dan **sengaja ikut di-commit**. |
| `stubs/` | Template kode yang dipakai CRUD generator. `stubs/crud/*.stub` diisi nama tabel & kolom lalu menjadi controller, action, query service, model, halaman React, test, dll. Ubah stub di sini bila ingin semua modul hasil generator berikutnya ikut berubah. |
| `.github/` | Workflow GitHub Actions (menjalankan pengecekan kode setiap push/PR) dan konfigurasi Dependabot. |

### Folder yang tidak ikut repository

Folder berikut dibuat otomatis atau hanya ada di komputer lokal (diatur di `.gitignore`):

| Folder | Fungsi |
| --- | --- |
| `vendor/` | Library PHP, dibuat oleh `composer install`. |
| `node_modules/` | Library JavaScript, dibuat oleh `pnpm install`. |
| `public/build/` | Hasil build aset frontend dari `pnpm build`. |
| `resources/js/actions/`, `resources/js/routes/`, `resources/js/wayfinder/` | Helper route TypeScript yang dibuat otomatis oleh Laravel Wayfinder dari route Laravel. |
| `tests/` | Unit & feature test (Pest). |
| `docs/` | Catatan belajar per fitur (lokal saja). |
| `k6/` | Skenario load test (lokal saja). |

## Testing & Kualitas Kode

```bash
composer test         # Pint (cek format) + PHPStan + Pest
composer lint         # Merapikan format PHP
pnpm check            # Lint & format frontend
pnpm types:check      # Cek tipe TypeScript
composer ci:check     # Semua pengecekan di atas (dipakai GitHub Actions)
```

Test memakai database MySQL terpisah, lihat `phpunit.xml`.

## Lisensi

[MIT](https://opensource.org/licenses/MIT)