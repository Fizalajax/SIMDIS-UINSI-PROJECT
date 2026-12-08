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
| `positions.*`, `users.*` | ✓ | — | — | — |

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

- Akun: `admin@`, `persuratan@`, `rektor@`, `staff@kampus.ac.id` — password `password`
  (dari `UserSeeder`, bukan `DatabaseSeeder`).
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
  ├─ created_by = user login
  └─ status = "Baru" (default)
        │
        ▼
Status "Baru" ──► boleh edit / hapus / dibuatkan disposisi
```

Aturan:

- **Edit** hanya boleh selama status `Baru`.
- **Hapus** ditolak jika surat sudah punya disposisi.
- File hanya bisa diunduh lewat rute `incoming-letters/{id}/file` (sudah terautentikasi),
  bukan URL publik.
- Data lama: `baru` → `dididposisi` → `selesai` berubah otomatis dari alur disposisi.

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
  ├─ tolak jika surat sudah punya disposisi (1 surat = 1 disposisi utama)
  ├─ status disposisi = "Baru"
  ├─ tiap penerima dibuat row DispositionRecipient(status = "Baru")
  └─ status surat masuk → "Didisposisi"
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

---

## 5. Alur Surat Keluar

```
Surat keluar dibuat (Admin Persuratan / Administrator)
        │
        ▼
store(): agenda_number SK-<tahun>-<urut>, file ke disk local, created_by
        │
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
Pilih jenis: surat masuk / surat keluar / disposisi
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
```

Hapus user dibatasi FK `restrictOnDelete` pada disposisi/surat — user yang sudah
punya riwayat tidak bisa dihapus.

---

## 8. Alur Teknis (request → response)

```
Browser
  │
  ├─ routes/web.php + routes/auth.php     (auth middleware)
  │
  ▼
Controller (Dashboard, Incoming, Outgoing, Disposition, Report, User, Position)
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
| Nomor agenda | `App\Services\NumberGenerator` (prefix `SM`, `SK`, `DSP`) |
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
                 ├──< incoming_letters (created_by)
                 ├──< outgoing_letters (created_by)
                 ├──< dispositions      (created_by)
                 └──< disposition_recipients (user_id)

incoming_letters ──1:1──< dispositions ──1:N──< disposition_recipients
```

- `incoming_letters.status`: `Baru` / `Didisposisi` / `Selesai`
- `dispositions.status`: `Baru` / `Diproses` / `Selesai`
- `disposition_recipients.status`: `Baru` / `Diproses` / `Selesai`
  (+ `processed_at`, `completed_at`)

---

## 10. Menjalankan Aplikasi

### 10.1 Persiapan awal

```bash
composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate

php artisan migrate
php artisan db:seed                   # posisi, role, permission, mapping
php artisan db:seed --class=UserSeeder  # akun demo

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
   php artisan db:seed --class=UserSeeder
   ```

5. Verifikasi:

   ```bash
   php artisan tinker --execute="echo DB::connection()->getDriverName().' '.DB::connection()->getDatabaseName().' users='.App\Models\User::count();"
   # mysql simdis users=4
   ```

Catatan:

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
   migrasi — cukup `php artisan migrate:fresh --seed` seperti langkah 10.2
   poin 4.

Data surat dummy (opsional): `php artisan db:seed --class=IncomingLetterSeeder`
dan `--class=OutgoingLetterSeeder`.

---

## 11. Ringkasan Satu Paragraf

Surat masuk dicatat oleh Staf/Admin Persuratan dengan nomor agenda otomatis dan
file PDF. Surat berstatus `Baru` lalu didisposisikan oleh Admin Persuratan ke satu
atau beberapa penerima; status surat berubah menjadi `Didisposisi`. Setiap penerima
memproses dan menyelesaikan bagiannya, dan ketika semua penerima selesai, disposisi
maupun surat masuk otomatis menjadi `Selesai`. Surat keluar dicatat terpisah tanpa
alur disposisi. Administrator dan Rektor dapat menarik laporan berdasarkan periode,
status, dan prioritas dalam bentuk PDF atau Excel.
