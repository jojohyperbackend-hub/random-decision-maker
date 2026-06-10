# ⚔ Random Decision Maker

> **Tech Stack:** PHP 8.x · MariaDB · HTML + CSS + JS inline · MVC Pattern  
> **Theme:** Neo-Brutalist Pixel Glass (BRUTALGLASS)  
> **Version:** 1.1 — Draft

---

## Daftar Isi

1. [Tentang Project](#tentang-project)
2. [Struktur Folder](#struktur-folder)
3. [Database Schema](#database-schema)
4. [Setup & Instalasi](#setup--instalasi)
5. [Cara Jalankan Query di HeidiSQL](#cara-jalankan-query-di-heidisql)
6. [Flowchart Aplikasi](#flowchart-aplikasi)
7. [UML — Use Case Diagram](#uml--use-case-diagram)
8. [UML — Sequence Diagram](#uml--sequence-diagram)
9. [UML — Class Diagram](#uml--class-diagram)
10. [Routing Reference](#routing-reference)
11. [Fitur](#fitur)

---

## Tentang Project

Random Decision Maker adalah aplikasi web untuk membantu user memilih dari beberapa opsi menggunakan mekanisme roll dadu ala DnD (d6, d20, d100). Setiap keputusan disertai flavor text dramatis dan dicatat di Fate Log. User bisa menyimpan kumpulan opsi sebagai Deck untuk dipakai ulang.

---

## Struktur Folder

```
random-decision-maker/
│
├── db/
│   └── connection.php          ← Koneksi MariaDB via PDO (singleton)
│
├── models/
│   └── DecisionModel.php       ← Semua logic DB + RNG + flavor text
│
├── views/
│   └── index.view.php          ← HTML + CSS inline + JS inline
│
├── controllers/
│   └── DecisionController.php  ← Handle request, validasi, bridge model ↔ view
│
├── index.php                   ← Entry point + router (switch action)
├── .htaccess                   ← Rewrite semua request ke index.php
├── schema.sql                  ← DDL tabel decisions
└── README.md                   ← Dokumentasi ini
```

---

## Database Schema

### Tabel: `decisions`

```sql
CREATE TABLE IF NOT EXISTS `decisions` (
  `id`             INT            NOT NULL AUTO_INCREMENT,
  `deck_name`      VARCHAR(100)   NOT NULL DEFAULT 'one-time',
  `options`        TEXT           NOT NULL,
  `chosen_option`  VARCHAR(255)   NOT NULL DEFAULT '',
  `dice_type`      VARCHAR(10)    NOT NULL DEFAULT 'd20',
  `roll_value`     INT            NOT NULL DEFAULT 0,
  `flavor_text`    TEXT,
  `created_at`     DATETIME       NOT NULL DEFAULT NOW(),

  PRIMARY KEY (`id`),
  INDEX `idx_deck_name`  (`deck_name`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
```

### Penjelasan Kolom

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT AI PK | Primary key auto increment |
| `deck_name` | VARCHAR(100) | Nama deck, default `one-time` kalau tanpa deck |
| `options` | TEXT | Semua opsi disimpan sebagai JSON array string |
| `chosen_option` | VARCHAR(255) | Hasil pilihan RNG. Kosong kalau record adalah placeholder deck |
| `dice_type` | VARCHAR(10) | Jenis dadu: `d6`, `d20`, `d100` |
| `roll_value` | INT | Nilai angka hasil roll dadu |
| `flavor_text` | TEXT | Teks dramatis ala DnD yang muncul saat reveal |
| `created_at` | DATETIME | Timestamp roll dilakukan |

> **Catatan desain:** Tidak ada tabel terpisah untuk Deck. Deck diidentifikasi lewat nilai kolom `deck_name`. Record dengan `chosen_option = ''` adalah placeholder saat deck disimpan tanpa roll.

---

## Setup & Instalasi

### Prasyarat

- PHP 8.1+
- MariaDB / MySQL
- Apache dengan `mod_rewrite` aktif
- Git

---

### Git Clone & Jalankan Lokal

**1. Clone repository**

```bash
https://github.com/jojohyperbackend-hub/random-decision-maker.git
cd random-decision-maker
```

**2. Buat database**

```bash
mysql -u root -p
```

```sql
CREATE DATABASE random_decision_maker
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

EXIT;
```

**3. Import schema**

```bash
mysql -u root -p random_decision_maker < schema.sql
```

**4. Konfigurasi koneksi**

Edit file `db/connection.php`:

```php
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'random_decision_maker');
define('DB_USER', 'root');
define('DB_PASS', '');
```

**5. Jalankan dengan PHP built-in server** *(development)*

```bash
php -S localhost:8000
```

Buka browser → `http://localhost:8000`

**6. Atau pakai XAMPP / Laragon**

Pindahkan folder project ke:
- XAMPP: `C:/xampp/htdocs/random-decision-maker/`
- Laragon: `C:/laragon/www/random-decision-maker/`

Buka browser → `http://localhost/random-decision-maker`

---

## Cara Jalankan Query di HeidiSQL

### Koneksi ke Database

1. Buka **HeidiSQL**
2. Klik **New** di pojok kiri bawah
3. Isi kredensial:
   - **Hostname:** `localhost`
   - **User:** `root`
   - **Password:** *(sesuai instalasimu)*
   - **Port:** `3306`
4. Klik **Open**

---

### Buat Database

1. Di panel kiri, klik kanan area kosong → **Create new** → **Database**
2. Isi nama: `random_decision_maker`
3. Collation: `utf8mb4_unicode_ci`
4. Klik **OK**

---

### Import `schema.sql` via HeidiSQL

**Cara 1 — Import file langsung:**
1. Klik database `random_decision_maker` di panel kiri
2. Menu bar → **File** → **Run SQL file**
3. Pilih file `schema.sql`
4. Klik **Open** → tunggu selesai
5. Refresh panel kiri → tabel `decisions` sudah muncul

**Cara 2 — Copy-paste manual:**
1. Klik database `random_decision_maker` di panel kiri
2. Klik tab **Query** di panel kanan
3. Copy isi `schema.sql` → paste ke editor query
4. Tekan **F9** atau klik tombol **▶ Run**

---

### Script SQL Lengkap untuk HeidiSQL

```sql
-- ============================================================
--  Jalankan script ini di HeidiSQL
--  Pilih database dulu sebelum run, atau uncomment baris USE
-- ============================================================

-- Buat database (skip kalau sudah ada)
CREATE DATABASE IF NOT EXISTS `random_decision_maker`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `random_decision_maker`;

-- Buat tabel decisions
CREATE TABLE IF NOT EXISTS `decisions` (
  `id`             INT            NOT NULL AUTO_INCREMENT,
  `deck_name`      VARCHAR(100)   NOT NULL DEFAULT 'one-time',
  `options`        TEXT           NOT NULL,
  `chosen_option`  VARCHAR(255)   NOT NULL DEFAULT '',
  `dice_type`      VARCHAR(10)    NOT NULL DEFAULT 'd20',
  `roll_value`     INT            NOT NULL DEFAULT 0,
  `flavor_text`    TEXT,
  `created_at`     DATETIME       NOT NULL DEFAULT NOW(),

  PRIMARY KEY (`id`),
  INDEX `idx_deck_name`  (`deck_name`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- Verifikasi tabel berhasil dibuat
SHOW TABLES;
DESCRIBE `decisions`;
```

---

### Query Berguna untuk Development

```sql
-- Lihat semua data
SELECT * FROM decisions ORDER BY created_at DESC;

-- Lihat 10 roll terakhir
SELECT id, deck_name, chosen_option, dice_type, roll_value, created_at
FROM decisions
WHERE chosen_option != ''
ORDER BY created_at DESC
LIMIT 10;

-- Lihat semua deck yang tersimpan
SELECT DISTINCT deck_name
FROM decisions
WHERE deck_name != 'one-time'
ORDER BY deck_name ASC;

-- Hapus deck tertentu
DELETE FROM decisions WHERE deck_name = 'nama_deck_kamu';

-- Reset semua data (hati-hati)
TRUNCATE TABLE decisions;

-- Cek jumlah roll per deck
SELECT deck_name, COUNT(*) as total_roll
FROM decisions
WHERE chosen_option != ''
GROUP BY deck_name
ORDER BY total_roll DESC;
```

---

## Flowchart Aplikasi

```
┌─────────────────────────────────────────────────────────────┐
│                        USER BUKA APP                        │
└─────────────────────┬───────────────────────────────────────┘
                       │
                       ▼
          ┌────────────────────────┐
          │  index.php (Router)    │
          │  GET ?action=index     │
          └────────────┬───────────┘
                       │
                       ▼
          ┌────────────────────────┐
          │  DecisionController    │
          │  ::index()             │
          │  - Load deck names     │
          │  - Load history 10     │
          └────────────┬───────────┘
                       │
                       ▼
          ┌────────────────────────┐
          │   index.view.php       │
          │   Render halaman       │
          └────────────┬───────────┘
                       │
         ┌─────────────┼──────────────┐
         │             │              │
         ▼             ▼              ▼
   [ROLL]        [SAVE DECK]    [LOAD DECK]
     │                │              │
     ▼                ▼              ▼
  POST /roll     POST /saveDeck  GET /loadDeck
     │                │              │
     ▼                ▼              ▼
┌─────────┐    ┌──────────┐   ┌───────────┐
│Validasi │    │Validasi  │   │Cari deck  │
│- min 2  │    │- nama    │   │by name    │
│- max 10 │    │- min 2   │   │di DB      │
│- dice   │    │- duplikat│   └─────┬─────┘
└────┬────┘    └────┬─────┘         │
     │              │               ▼
     ▼              ▼         ┌───────────┐
┌─────────┐    ┌──────────┐   │Return     │
│RNG pilih│    │INSERT    │   │options[]  │
│opsi     │    │record    │   │ke JS      │
│         │    │kosong    │   └───────────┘
│roll dice│    │(placeholder)
│         │    └──────────┘
│flavor   │
│text     │
│INSERT DB│
└────┬────┘
     │
     ▼
┌─────────┐
│Return   │
│JSON:    │
│chosen,  │
│roll,    │
│flavor   │
└────┬────┘
     │
     ▼
┌─────────────────────┐
│  index.view.php JS  │
│  - Animasi dadu     │
│  - Reveal hasil     │
│  - Append Fate Log  │
└─────────────────────┘
```

---

## UML — Use Case Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                    Random Decision Maker                    │
│                                                             │
│                                                             │
│   ┌──────┐    ── Roll One-Time ────────────────────────    │
│   │      │   /                                             │
│   │      │──── Pilih Jenis Dadu (d6/d20/d100) ─────────   │
│   │      │   \                                             │
│   │      │    ── Lihat Flavor Text DnD ────────────────    │
│   │      │                                                 │
│   │ USER │──── Simpan Deck ────────────────────────────    │
│   │      │                                                 │
│   │      │──── Load Deck ──────────────────────────────    │
│   │      │                                                 │
│   │      │──── Hapus Deck ─────────────────────────────    │
│   │      │                                                 │
│   │      │──── Re-Roll ────────────────────────────────    │
│   │      │                                                 │
│   │      │──── Lihat Fate Log ─────────────────────────    │
│   │      │                                                 │
│   └──────┘──── Filter Fate Log by Deck ─────────────────   │
│                                                             │
└─────────────────────────────────────────────────────────────┘

Relasi:
  Roll One-Time ──«include»──▶ Pilih Jenis Dadu
  Roll One-Time ──«include»──▶ Lihat Flavor Text DnD
  Roll One-Time ──«extend»───▶ Simpan Deck
  Load Deck     ──«extend»───▶ Roll One-Time
  Re-Roll       ──«include»──▶ Roll One-Time
  Lihat Fate Log──«extend»───▶ Filter Fate Log by Deck
```

---

## UML — Sequence Diagram

### Skenario: User Roll Dadu

```
User          index.view.php      index.php        DecisionController    DecisionModel        DB
 │                  │                 │                    │                    │               │
 │──[klik ROLL]────▶│                 │                    │                    │               │
 │                  │──[fetch POST]──▶│                    │                    │               │
 │                  │   ?action=roll  │                    │                    │               │
 │                  │                 │──[route: roll()]──▶│                    │               │
 │                  │                 │                    │──[validasi input]  │               │
 │                  │                 │                    │                    │               │
 │                  │                 │                    │──[roll(options,    │               │
 │                  │                 │                    │   diceType,        │               │
 │                  │                 │                    │   deckName)]──────▶│               │
 │                  │                 │                    │                    │──[rollDice()]  │
 │                  │                 │                    │                    │──[array_rand]  │
 │                  │                 │                    │                    │──[flavorText]  │
 │                  │                 │                    │                    │──[INSERT]─────▶│
 │                  │                 │                    │                    │◀──[lastInsertId│
 │                  │                 │                    │◀──[return result]──│               │
 │                  │                 │◀──[return JSON]────│                    │               │
 │                  │◀──[JSON resp.]──│                    │                    │               │
 │                  │                 │                    │                    │               │
 │◀─[animasi dadu]──│                 │                    │                    │               │
 │◀─[reveal chosen]─│                 │                    │                    │               │
 │◀─[append FateLog]│                 │                    │                    │               │
```

### Skenario: User Hapus Deck

```
User          index.view.php      index.php        DecisionController    DecisionModel        DB
 │                  │                 │                    │                    │               │
 │──[klik HAPUS]───▶│                 │                    │                    │               │
 │◀─[modal confirm]─│                 │                    │                    │               │
 │──[klik YA HAPUS]▶│                 │                    │                    │               │
 │                  │──[fetch POST]──▶│                    │                    │               │
 │                  │  ?action=       │                    │                    │               │
 │                  │  deleteDeck     │                    │                    │               │
 │                  │                 │──[route:           │                    │               │
 │                  │                 │  deleteDeck()]────▶│                    │               │
 │                  │                 │                    │──[validasi nama]   │               │
 │                  │                 │                    │──[deleteDeck(name)]│               │
 │                  │                 │                    │                   ▶│──[DELETE]────▶│
 │                  │                 │                    │                    │◀─[rowCount]───│
 │                  │                 │                    │◀──[return count]───│               │
 │                  │                 │◀──[return JSON]────│                    │               │
 │                  │◀──[JSON resp.]──│                    │                    │               │
 │◀─[toast success]─│                 │                    │                    │               │
 │◀─[reload page]───│                 │                    │                    │               │
```

---

## UML — Class Diagram

```
┌─────────────────────────────────────────────────────┐
│                  DecisionController                 │
├─────────────────────────────────────────────────────┤
│ - model: DecisionModel                              │
├─────────────────────────────────────────────────────┤
│ + __construct()                                     │
│ + index(): void                                     │
│ + roll(): void                                      │
│ + saveDeck(): void                                  │
│ + loadDeck(): void                                  │
│ + history(): void                                   │
│ + deleteDeck(): void                                │
│ - setJsonHeader(): void                             │
│ - getJsonBody(): array                              │
│ - jsonSuccess(data: array): void                    │
│ - jsonError(message: string, code: int): void       │
└──────────────────┬──────────────────────────────────┘
                   │ uses
                   ▼
┌─────────────────────────────────────────────────────┐
│                   DecisionModel                     │
├─────────────────────────────────────────────────────┤
│ - pdo: PDO                                          │
│ - flavorTexts: array                                │
├─────────────────────────────────────────────────────┤
│ + __construct()                                     │
│ + roll(options, diceType, deckName): array          │
│ + saveDeck(deckName, options): array                │
│ + loadDeck(deckName): array|false                   │
│ + deleteDeck(deckName): int                         │
│ + getAllDeckNames(): array                           │
│ + getHistory(deckName, limit): array                │
│ - rollDice(diceType: string): int                   │
│ - getRandomFlavorText(): string                     │
└──────────────────┬──────────────────────────────────┘
                   │ uses
                   ▼
┌─────────────────────────────────────────────────────┐
│                  db/connection.php                  │
├─────────────────────────────────────────────────────┤
│ + getConnection(): PDO  (singleton)                 │
└──────────────────┬──────────────────────────────────┘
                   │ connects to
                   ▼
┌─────────────────────────────────────────────────────┐
│               decisions (MariaDB Table)             │
├──────────────┬──────────────────────────────────────┤
│ PK id        │ INT AUTO_INCREMENT                   │
│    deck_name │ VARCHAR(100) DEFAULT 'one-time'       │
│    options   │ TEXT (JSON array)                    │
│    chosen_   │ VARCHAR(255)                         │
│    option    │                                      │
│    dice_type │ VARCHAR(10) DEFAULT 'd20'             │
│    roll_value│ INT                                  │
│    flavor_   │ TEXT                                 │
│    text      │                                      │
│    created_at│ DATETIME DEFAULT NOW()               │
└──────────────┴──────────────────────────────────────┘
```

---

## Routing Reference

| Action | Method | Handler | Keterangan |
|---|---|---|---|
| `index` | GET | `DecisionController::index()` | Load halaman utama |
| `roll` | POST | `DecisionController::roll()` | Proses RNG, simpan ke DB |
| `saveDeck` | POST | `DecisionController::saveDeck()` | Simpan opsi sebagai deck |
| `loadDeck` | GET | `DecisionController::loadDeck()` | Ambil opsi dari deck |
| `history` | GET | `DecisionController::history()` | Ambil 10 roll terakhir |
| `deleteDeck` | POST | `DecisionController::deleteDeck()` | Hapus semua record by deck |

Contoh request:
```
GET  /index.php?action=index
POST /index.php?action=roll        { options[], dice_type, deck_name }
POST /index.php?action=saveDeck    { deck_name, options[] }
GET  /index.php?action=loadDeck    ?deck_name=nama
GET  /index.php?action=history     ?deck_name=nama (opsional)
POST /index.php?action=deleteDeck  { deck_name }
```

---

## Fitur

| ID | Fitur | Status |
|---|---|---|
| F-01 | Roll One-Time | ✅ |
| F-02 | Pilih Jenis Dadu (d6/d20/d100) | ✅ |
| F-03 | Flavor Text DnD | ✅ |
| F-04 | Simpan sebagai Deck | ✅ |
| F-05 | Load Deck | ✅ |
| F-06 | Fate Log (History) | ✅ |
| F-07 | Animasi Dadu | ✅ |
| F-08 | Hapus Deck | ✅ |
| F-09 | Re-Roll | ✅ |
| F-10 | Filter Fate Log by Deck | ✅ |