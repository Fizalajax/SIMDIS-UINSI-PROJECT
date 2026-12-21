# Alur Kerja SIMDIS Universitas

Sistem Informasi Manajemen Disposisi — pengelolaan surat masuk, surat keluar,
disposisi berjenjang, dan laporan administrasi persuratan.

---

## 1. Aktor dan Hak Akses

Akses diatur dengan **Spatie Permission** (role → permission), dicek di dua lapis:
middleware `permission:*` pada controller, dan `@can` pada sidebar/menu.

| Permission | Administrator | Admin Persuratan | Rektor | Staf |
|---|:---:|:---:|:---:|:---:|
| `dashboard.view` | ✓ | ✓ | ✓ | ✓ |
| `incoming.view` | ✓ | ✓ | ✓ | ✓ |
| `incoming.create` | ✓ | ✓ | ✓ | ✓ |
| `incoming.edit` / `.delete` | ✓ | ✓ | — | — |
| `outgoing.view` | ✓ | ✓ | ✓ | ✓ |
| `outgoing.create` | ✓ | ✓ | — | — |
| `outgoing.edit` / `.delete` | ✓ | ✓ | — | — |
| `disposition.view` | ✓ | ✓ | ✓ | ✓ |
| `disposition.create` / `.edit` | ✓ | ✓ | — | — |
| `disposition.process` / `.complete` | ✓ | ✓ | ✓ | ✓ |
| `disposition.delete` | ✓ | — | — | — |
| `reports.view` | ✓ | — | ✓ | — |
| `positions.*`, `officials.*`, `users.*` | ✓ | — | — | — |

Catatan tambahan yang tidak tercermin di permission:

- **Daftar & detail disposisi** difilter di controller: Administrator dan Admin
  Persuratan melihat semua; Rektor dan Staf **hanya** disposisi yang ditujukan
  kepadanya.
- **Proses/penyelesaian disposisi** hanya bisa dilakukan oleh penerima disposisi
  itu sendiri (`$recipient->user_id === auth()->id()`), selain permission.
- Hanya Administrator dan Admin Persuratan yang boleh **mengedit/menghapus
  disposisi** (dicek lewat role, bukan permission).

---

## 2. Alur Login

```
Buka /  ──► sudah login? ──ya──► /dashboard
                  └─tidak──► /login
/login  ──► email + password ──► AuthenticatedSessionController
                                  └─► redirect /dashboard
Logout  ──► session dihapus ──► /login
```

- Akun demo: `admin@kampus.ac.id`, `persuratan@kampus.ac.id`,
  `rektor@kampus.ac.id`, `staff@kampus.ac.id` — password `password`.
  Akun ini dibuat oleh `UserSeeder`, **bukan** oleh `DatabaseSeeder`,
  jadi harus dijalankan terpisah setelah `php artisan db:seed`.
- Role user di-assign saat seeding: Administrator, Admin Persuratan, Rektor,
  Staf — satu role per akun.
- Tidak ada rute registrasi mandiri; user dibuat oleh Administrator lewat menu **User**.

---

## 3. Alur Surat Masuk

```
Surat fisik diterima
        │
        ▼
Admin Persuratan / Staf:  Surat Masuk ──► Tambah
        │
        ▼
store():
  ├─ agenda_number otomatis  SM-<tahun>-<urut 6 digit>
  ├─ file PDF diunggah ke disk "local" (storage/app/private/incoming_letters)
  ├─ addressed_to ("Ditujukan") = teks bebas, wajib
  ├─ contact ("Kontak") = nomor HP Indonesia (08/628/+628, maks 15 karakter) atau "-"
  ├─ created_by = user login
  └─ status = "Baru" (default)
        │
        ▼
Status "Baru" ──► boleh edit / hapus / dibuatkan disposisi
```

Aturan:

- **Edit** hanya boleh selama status `Baru`.
- **Hapus** ditolak jika surat sudah punya disposisi.
- **Kontak** divalidasi dua sisi: atribut HTML `maxlength="15"` + `pattern` HP Indonesia,
  dan rule Laravel `max:15|regex:/^(-|(\+62|62|0)8[1-9][0-9]{7,10})$/` di
  `Store/UpdateIncomingLetterRequest`. Di halaman detail, kontak diklik untuk menyalin
  (clipboard + fallback `execCommand`, toast SweetAlert).
- File hanya bisa diunduh lewat rute `incoming-letters/{id}/file` (sudah terautentikasi),
  bukan URL publik.
- Data lama: `Baru` → `Didisposisi` → `Selesai` berubah otomatis dari alur disposisi.

### Status surat masuk

| Status | Arti | Pemicu |
|---|---|---|
| `Baru` | belum didisposisi | default saat dibuat; atau disposisi dihapus |
| `Didisposisi` | sudah dibuat disposisi | `DispositionController::store` |
| `Selesai` | semua penerima selesai | `syncDispositionStatus` |

---

## 4. Alur Disposisi (inti sistem)

```
Surat masuk (Baru)
        │  tombol "Buat Disposisi" di detail surat / menu Disposisi
        ▼
DispositionController::store()
  ├─ agenda_number otomatis  DIS-SM-<tahun>-<urut 6 digit>
  ├─ tolak jika surat sudah punya disposisi (1 surat = 1 disposisi utama)
  ├─ wajib pilih official_id (Pejabat yang Mendisposisi, dari officials aktif)
  ├─ wajib pilih recipient_ids minimal 1 user aktif
  ├─ wajib priority (Biasa/Penting/Segera/Rahasia); instruction & note opsional
  ├─ status disposisi = "Baru"
  ├─ tiap penerima dibuat row DispositionRecipient(status = "Baru")
  └─ status surat masuk → "Didisposisi"
        │
        ▼
Detail disposisi juga punya tombol "Cetak" → /dispositions/{id}/print
(permission disposition.view + cek penerima/role, sama seperti show)
        │
        ▼
Penerima membuka detail disposisi
        │
        ├─ "Proses"   Baru ──► Diproses   (isi processed_at)
        │
        └─ "Selesai"  Diproses ──► Selesai (isi completed_at)
                │
                ▼
     syncDispositionStatus()  ──►  status disposisi utama
                                    └─ semua penerima Selesai → surat masuk "Selesai"
```

### Status disposisi (dihitung otomatis)

| Kondisi semua penerima | Status disposisi utama |
|---|---|
| belum ada yang Diproses/Selesai | `Baru` |
| minimal satu `Diproses` | `Diproses` |
| semua `Selesai` | `Selesai` (+ surat masuk → `Selesai`) |

Aturan lain:

- Edit disposisi menghapus semua penerima lama lalu membuat ulang dari pilihan
  terbaru (semua kembali `Baru`), lalu status disinkronkan ulang.
- Disposisi `Selesai` tidak bisa diedit.
- Disposisi yang sudah bukan `Baru` tidak bisa dihapus.
- Hapus disposisi mengembalikan status surat masuk ke `Baru`.
- Nomor agenda disposisi (`DIS-SM-...`) tampil di daftar/disposisi/laporan; data lama
  (`agenda_number` NULL) fallback ke agenda surat masuk. Link agenda di laporan
  disposisi menuju detail disposisi, bukan detail surat masuk.
- Pilihan pejabat (`official_id`) dan penerima (`recipient_ids`) hanya mengambil
  data yang **aktif** (`is_active = true`), diurutkan berdasarkan nama.
- `process` hanya boleh dari status `Baru`; `complete` hanya dari `Diproses`.

---

## 5. Alur Surat Keluar

```
Surat keluar dibuat (Admin Persuratan / Administrator)
        │
        ▼
store(): agenda_number SK-<tahun>-<urut>, file ke disk local, created_by
        │
        ├─ recipient ("Tujuan") = instansi teks bebas, wajib
        ├─ addressed_to ("Kepada") = nama orang teks bebas, wajib
        ▼
Hanya CRUD; TIDAK ada status dan TIDAK masuk alur disposisi.
```

Prioritas surat keluar: `Biasa`, `Penting`, `Segera`, `Rahasia`.

---

## 6. Alur Laporan

```
Menu Laporan (reports.view: Administrator & Rektor)
        │
        ▼
Pilih jenis: semua jenis / surat masuk / surat keluar / disposisi
Filter: rentang tanggal, status (masuk & disposisi), prioritas
        │
        ├─ Tampil di layar     → Reports index
        ├─ Unduh PDF           → DomPDF, A4 landscape
        └─ Unduh Excel         → Maatwebsite Excel (ReportsExport)
```

Catatan filter:

- Surat masuk difilter `received_date`; surat keluar `letter_date`; disposisi `created_at`.
- `status` diabaikan untuk laporan surat keluar (memang tidak punya status).

---

## 7. Alur Master Data

```
Jabatan (positions.*)  ──► CRUD jabatan, dipakai sebagai atribut user
User (users.*)         ──► CRUD user + assign 1 role
                            ├─ is_active = false → tidak muncul di pilihan penerima disposisi
                            └─ password di-hash otomatis (cast "hashed")
Pejabat (officials.*)  ──► CRUD pejabat: name, position, is_active
                            ├─ is_active = false → tidak muncul di pilihan pejabat disposisi
                            └─ dihapus → official_id di disposisi jadi NULL (nullOnDelete)
```

Catatan:

- Hapus user: akun yang sedang login tidak bisa dihapus. User yang sudah
  dirujuk `dispositions.created_by` atau `disposition_recipients.user_id`
  ditolak FK `restrictOnDelete`; relasi `incoming_letters`/`outgoing_letters`
  memakai `cascadeOnDelete`.
- Menu **Pejabat** belum ada di sidebar; halaman `/officials` tetap bisa
  diakses Administrator lewat URL langsung (permission `officials.*`).
- `OfficialSeeder` (bagian dari `DatabaseSeeder`) mengisi 4 pejabat contoh
  (Dekan, Wakil Dekan I–III) dengan `firstOrCreate`.

---

## 8. Alur Teknis (request → response)

```
Browser
  │
  ├─ routes/web.php + routes/auth.php     (auth middleware)
  │
  ▼
Controller (Dashboard, Incoming, Outgoing, Disposition, Report, User, Position, Official)
  ├─ implements HasMiddleware → permission:xxx per action
  ├─ FormRequest (Store*/Update*) → validasi
  ├─ Service:
  │     ├─ NumberGenerator → nomor agenda berurutan per tahun
  │     └─ FileUploadService → upload / replace / delete di disk local
  ├─ Model Eloquent → tabel
  └─ return view(...) + flash success/error
        │
        ▼
Blade views (layouts/app + sidebar dengan @can)
```

### Pola kode yang dipakai

| Kebutuhan | Implementasi |
|---|---|
| Nomor agenda | `App\Services\NumberGenerator` (prefix `SM`, `SK`, `DIS-SM`) |
| Upload file | `App\Services\FileUploadService` (disk `local`) |
| UUID | trait `HasUuid` / `booted()` pada model |
| Validasi | `app/Http/Requests/*` |
| Hak akses | permission Spatie + pengecekan role di controller |
| Notifikasi UI | flash `success` / `error` + komponen `alert` |

---

## 9. Struktur Basis Data

```
positions ──< users ──< model_has_roles >── roles ──< role_has_permissions >── permissions
                 │
                 ├──< incoming_letters (created_by, cascade)
                 ├──< outgoing_letters (created_by, cascade)
                 ├──< dispositions      (created_by, restrict)
                 └──< disposition_recipients (user_id, restrict)

officials ──< dispositions (official_id, nullable, nullOnDelete)
incoming_letters ──1:1──< dispositions ──1:N──< disposition_recipients
```

- `incoming_letters.status`: `Baru` / `Didisposisi` / `Selesai`
- `incoming_letters.contact`: nomor HP Indonesia; `outgoing_letters.addressed_to` = "Kepada"
- `dispositions.agenda_number`: `DIS-SM-<tahun>-<urut>` (nullable untuk data lama)
- `dispositions.official_id`: nullable, FK ke `officials` (`nullOnDelete`)
- `dispositions.priority`: `Biasa` / `Penting` / `Segera` / `Rahasia`
- `dispositions.status`: `Baru` / `Diproses` / `Selesai`
- `disposition_recipients.status`: `Baru` / `Diproses` / `Selesai`
  (+ `processed_at`, `completed_at`, `note`); unik per `(disposition_id, user_id)`
- `officials`: `name`, `position`, `is_active` (default true)

---

## 10. Menjalankan Aplikasi

### 10.1 Persiapan awal

```bash
composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate

php artisan migrate
php artisan db:seed                   # posisi, pejabat, role, permission, mapping
php artisan db:seed --class=UserSeeder # 4 akun demo (admin/persuratan/rektor/staff)

php artisan serve                     # http://127.0.0.1:8000
```

Untuk mengembangkan frontend dengan live reload: `npm run dev`.

### 10.2 Konfigurasi database (MySQL / MariaDB via XAMPP)

Aplikasi memakai **MySQL** (XAMPP), bukan SQLite.

1. Buka **XAMPP Control Panel** → **Start MySQL** (pastikan port 3306 tidak
   dipakai servis lain).
2. Buat database `simdis`:

   ```sql
   -- phpMyAdmin: http://localhost/phpmyadmin, atau CLI:
   CREATE DATABASE simdis CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Atur bagian database di `.env`:

   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=simdis
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Isi database:

   ```bash
   php artisan migrate:fresh --seed
   php artisan db:seed --class=UserSeeder   # akun demo
   ```

5. Verifikasi:

   ```bash
   php artisan tinker --execute="echo DB::connection()->getDriverName().' '.DB::connection()->getDatabaseName().' users='.App\Models\User::count();"
   # mysql simdis users=4
   ```

Catatan:

- `DatabaseSeeder` menjalankan `PositionSeeder`, `OfficialSeeder`, `RoleSeeder`,
  `PermissionSeeder`, dan `RolePermissionSeeder`. `UserSeeder` **tidak** dipanggil
  otomatis dari situ, jadi jalankan terpisah untuk mendapat akun demo.
- `PositionSeeder` dan `UserSeeder` memakai `create()` (tidak idempotent) —
  jangan dijalankan dua kali di database yang sama; pakai
  `migrate:fresh --seed` bila perlu reset. `OfficialSeeder`, `RoleSeeder`, dan
  `PermissionSeeder` memakai `firstOrCreate`.
- Kalau `.env` baru diubah, jalankan `php artisan config:clear` supaya Laravel
  tidak memakai config lama.
- `SESSION_DRIVER`, `CACHE_STORE`, dan `QUEUE_CONNECTION` bernilai `database`,
  jadi tabelnya ikut dibuat oleh migration — tidak perlu diubah.
- Error `[2002]` = MySQL di XAMPP belum di-start. `[1045]` = user/password `.env`
  salah. `[1049]` = database `simdis` belum dibuat.

### 10.3 Migrasi data dari SQLite ke MySQL

Dipakai kalau project sebelumnya berjalan di SQLite dan datanya masih ingin
dipertahankan (berisi surat/disposisi nyata, bukan hanya data demo).

1. **Backup dulu** file `database/database.sqlite`.
2. Hentikan aplikasi, lalu siapkan database MySQL seperti langkah 10.2 poin 2–3.
3. Pindahkan data. Karena `sqlite3` dan `mysql` CLI tidak tersedia di PATH,
   cara yang aman adalah lewat package snapshot:

   ```bash
   composer require --dev spatie/laravel-db-snapshots

   # masih memakai .env SQLite:
   php artisan snapshot:create simdis-sqlite

   # ganti .env ke MySQL (langkah 10.2 poin 3), lalu:
   php artisan config:clear
   
   php artisan snapshot:load simdis-sqlite
   ```

4. **Hindari dump SQL manual** (`sqlite3 .dump` → import MySQL): default value,
   index, dan tipe ENUM hasil dump SQLite sering ditolak MySQL.
5. Kalau data SQLite isinya hanya akun seeder/demo (tanpa surat), tidak perlu
   migrasi — cukup `php artisan migrate:fresh --seed` lalu
   `php artisan db:seed --class=UserSeeder` seperti langkah 10.2 poin 4.

Data surat dummy (opsional): `php artisan db:seed --class=IncomingLetterSeeder`
dan `--class=OutgoingLetterSeeder` (jalankan setelah `UserSeeder` karena
mengambil `created_by` dari user yang ada).

---

## 11. Ringkasan Satu Paragraf

Surat masuk dicatat oleh Staf/Admin Persuratan dengan nomor agenda otomatis dan
file PDF. Surat berstatus `Baru` lalu didisposisikan oleh Admin Persuratan ke satu
atau beberapa penerima; status surat berubah menjadi `Didisposisi`. Setiap penerima
memproses dan menyelesaikan bagiannya, dan ketika semua penerima selesai, disposisi
maupun surat masuk otomatis menjadi `Selesai`. Surat keluar dicatat terpisah tanpa
alur disposisi. Administrator dan Rektor dapat menarik laporan berdasarkan periode,
status, dan prioritas dalam bentuk PDF atau Excel.

---

## 12. Menambah Fitur pada Surat Masuk

Titik-titik yang harus disentuh saat menambah kolom/fitur baru di surat masuk,
urut dari data ke tampilan.

### 12.1 Wajib (fitur tidak jalan tanpa ini)

| # | File | Yang diubah |
|---|---|---|
| 1 | [database/migrations/](database/migrations/2026_07_31_020302_create_incoming_letters_table.php) | Migration **lama** (`php artisan migrate:fresh --seed`). |
| 2 | [app/Models/IncomingLetter.php](app/Models/IncomingLetter.php) | Tambah kolom ke `$fillable`; kalau perlu `casts()` (tanggal/angka) atau relasi baru. |
| 3 | [StoreIncomingLetterRequest.php](app/Http/Requests/StoreIncomingLetterRequest.php) | Rule validasi + pesan Indonesia di `messages()`. |
| 4 | [UpdateIncomingLetterRequest.php](app/Http/Requests/UpdateIncomingLetterRequest.php) | Rule yang sama. `update()` memakai `$request->validated()`, jadi kolom yang tidak ada di sini akan **dibuang diam-diam**. |
| 5 | [IncomingLetterController.php](app/Http/Controllers/IncomingLetterController.php) → `store()` | **Wajib**: `store()` mengisi field satu per satu manual (bukan `validated()`), jadi kolom baru tidak tersimpan kalau tidak ditambah di sini. |
| 6 | [_form.blade.php](resources/views/incoming_letters/_form.blade.php) | Input-nya. Satu file ini dipakai form tambah, form edit, **dan** modal di halaman index — tulis sekali, tampil di tiga tempat. |

### 12.2 Kalau perlu tampil / bisa dicari

| # | File | Yang diubah |
|---|---|---|
| 7 | [show.blade.php](resources/views/incoming_letters/show.blade.php) | Satu `x-page.description-row` di *Informasi Surat*. |
| 8 | [index.blade.php](resources/views/incoming_letters/index.blade.php) | Kolom `<th>`/`<td>` **dan** `colspan` baris kosong (saat ini `colspan="11"`) ikut disesuaikan. |
| 9 | [IncomingLetterController.php](app/Http/Controllers/IncomingLetterController.php) → `index()` | `orWhere(...)` di pencarian, atau `with(...)` kalau kolomnya relasi. |
| 10 | [IncomingLetterController.php](app/Http/Controllers/IncomingLetterController.php) → `show()` | Tambah nama relasi di `load([...])` kalau fitur baru berupa relasi. |

### 12.3 Kalau masuk laporan

| # | File | Yang diubah |
|---|---|---|
| 11 | [ReportsExport.php](app/Exports/ReportsExport.php) | Baris `sheet` surat masuk + `headings()`; laporan `type=all` memakai kolom ringkas. |
| 12 | [ReportController.php](app/Http/Controllers/ReportController.php) | Rule filter, query, dan parameter kiriman ke view/export. |
| 13 | [reports/index.blade.php](resources/views/reports/index.blade.php) | Input filter + parameter di link PDF/Excel. |

### 12.4 Kalau perlu data contoh

[database/factories/](database/factories/) (belum ada `IncomingLetterFactory`) dan
[database/seeders/IncomingLetterSeeder.php](database/seeders/IncomingLetterSeeder.php).

### 12.5 Jebakan yang sering terlewat

- **`create()`/`edit()`** baru perlu diubah kalau kolomnya berupa **pilihan**
  (dropdown): kirim datanya lewat `compact(...)` di controller. Untuk input teks,
  cukup edit `_form.blade.php`.
- **`edit()` menolak surat non-`Baru`.** Fitur yang harus bisa diubah setelah
  didisposisi perlu penyesuaian guard di situ.
- **`store()` vs `update()` tidak simetris**: `store()` manual per-field,
  `update()` lewat `validated()`. Kolom baru bisa "hilang" hanya di salah satunya.
- **Status surat** hanya berubah lewat `DispositionController`, bukan dari form
  surat masuk. Jangan menambah input `status` di `_form`.
- **Seeder lama dan data produksi** aman hanya jika kolom baru `nullable()` atau
  punya `default`.
