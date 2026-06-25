# Laravel Couriers API

REST API untuk manajemen data Kurir (Courier) berbasis Laravel 13, menggunakan package [`adithwidhiantara/crud`](https://github.com/adith-widhiantara/crud) untuk scaffolding CRUD otomatis.

---

## Requirements

- Docker & Docker Compose (Laravel Sail)
- PHP 8.3+
- MySQL 8.x

---

## Instalasi

```bash
# 1. Clone repositori
git clone <repo-url>
cd laravel-couriers

# 2. Copy environment file
cp .env.example .env

# 3. Install dependencies via Sail
docker run --rm -v $(pwd):/app composer:latest install --ignore-platform-reqs

# 4. Jalankan Sail
./vendor/bin/sail up -d

# 5. Generate application key
./vendor/bin/sail artisan key:generate

# 6. Jalankan migration
./vendor/bin/sail artisan migrate
```

---

## Skema Database

Tabel `couriers`:

| Kolom        | Tipe                      | Keterangan                        |
|--------------|---------------------------|-----------------------------------|
| `id`         | bigint (PK, auto-inc)     | Primary key                       |
| `name`       | varchar(150)              | Nama lengkap kurir                |
| `phone`      | varchar(20), unique       | Nomor telepon                     |
| `email`      | varchar(255), unique      | Alamat email                      |
| `level`      | tinyint unsigned          | Level kurir (1–5)                 |
| `status`     | enum(active, inactive)    | Status aktif, default: `active`   |
| `created_at` | timestamp                 | Tanggal registrasi                |
| `updated_at` | timestamp                 | Tanggal pembaruan terakhir        |

---

## API Endpoints

Base URL: `http://localhost/api`

| Method   | Endpoint            | Deskripsi                    |
|----------|---------------------|------------------------------|
| `GET`    | `/couriers`         | Daftar kurir (paginasi)      |
| `POST`   | `/couriers`         | Tambah kurir baru            |
| `GET`    | `/couriers/{id}`    | Detail kurir                 |
| `PUT`    | `/couriers/{id}`    | Update data kurir            |
| `DELETE` | `/couriers/{id}`    | Hapus kurir                  |

---

## Query Parameters — GET /api/couriers

### Pagination

```
GET /api/couriers?per_page=10&page=1
```

### Sorting

Default sort: **nama (A–Z)**. Override dengan `?sort=`:

```
GET /api/couriers?sort=created_at      # urutkan berdasarkan tanggal registrasi (ASC)
GET /api/couriers?sort=-created_at     # urutkan berdasarkan tanggal registrasi (DESC)
GET /api/couriers?sort=-name           # urutkan nama Z–A
```

Kolom yang bisa di-sort: `name`, `created_at`

### Pencarian

```
GET /api/couriers?search=budi
```

Mencari di kolom `name`, `email`, dan `phone`.

### Filter Level

```
GET /api/couriers?filter[level][]=2&filter[level][]=3
```

Mengembalikan hanya kurir dengan level 2 atau 3.

---

## Request Body — POST & PUT

```json
{
    "name": "Budi Santoso",
    "phone": "081234567890",
    "email": "budi@example.com",
    "level": 2,
    "status": "active"
}
```

| Field    | Wajib | Aturan Validasi                          |
|----------|-------|------------------------------------------|
| `name`   | ✓     | string, max 150 karakter                 |
| `phone`  | ✓     | string, max 20 karakter, unique          |
| `email`  | ✓     | format email valid, max 255 karakter, unique |
| `level`  | ✓     | integer, antara 1–5                      |
| `status` |       | `active` atau `inactive` (default: `active`) |

---

## Menjalankan Tests

```bash
./vendor/bin/sail artisan test
```

Tests menggunakan SQLite in-memory sehingga tidak memerlukan database terpisah.

```
Tests:    16 passed (46 assertions)
```

### Cakupan Test

| Test                                               | Skenario yang Diuji                                  |
|----------------------------------------------------|------------------------------------------------------|
| `test_can_get_list_of_couriers`                    | Index mengembalikan respons 200 dengan struktur data |
| `test_index_returns_paginated_results`             | Paginasi berfungsi sesuai `per_page`                 |
| `test_index_default_sort_by_name`                  | Urutan default adalah nama A–Z                       |
| `test_index_can_sort_by_created_at`                | Override sort ke `created_at`                        |
| `test_index_can_search_courier_by_name`            | Pencarian nama via `?search=`                        |
| `test_index_can_filter_by_level`                   | Filter level via `?filter[level][]=`                 |
| `test_can_store_new_courier`                       | Simpan kurir baru & verifikasi di database           |
| `test_store_validates_required_fields`             | Validasi field wajib                                 |
| `test_store_validates_level_between_1_and_5`       | Validasi level di luar rentang 1–5                   |
| `test_store_validates_unique_email_and_phone`      | Validasi duplikat email & telepon                    |
| `test_can_show_detail_courier`                     | Show mengembalikan data kurir lengkap                |
| `test_can_update_courier`                          | Update & verifikasi perubahan di database            |
| `test_update_allows_same_email_and_phone_for_same_courier` | Update tanpa konflik unique pada data sendiri |
| `test_can_delete_courier`                          | Hapus & verifikasi data hilang dari database         |

---

## Package yang Digunakan

[`adithwidhiantara/crud`](https://github.com/adith-widhiantara/crud) — Laravel CRUD Generator yang menyediakan:

- `BaseCrudController` — abstract controller dengan method `index`, `store`, `show`, `update`, `destroy`, `bulk`
- `BaseCrudService` — service layer dengan dukungan pagination, search, filter, dan sorting dinamis
- `CrudModel` — base model dengan konfigurasi kolom via `filterableColumns()`, `searchableColumns()`, `sortableColumns()`
- Auto-discovery routes — controller yang extend `BaseCrudController` otomatis terdaftar sebagai `apiResource`
