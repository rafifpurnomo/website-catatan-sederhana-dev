# 📝 Website Catatan Sederhana - Dokumentasi Kelompok

## 👥 Anggota Kelompok
1. **Rafif** - Database & Routes
2. **Amar** - Fitur Read (Tampil & Detail)
3. **Zidan** - Fitur Add (Tambah)
4. **Dana** - Fitur Edit (Update)
5. **Irji** - Fitur Delete (Hapus)

---

## 🗂️ Pembagian Tugas Detail

### 1️⃣ RAFIF - Database & Routing
**File yang dikerjakan:**
- `database/migrations/2025_11_03_122001_create_catatan_table.php`
  - Membuat migration untuk tabel catatan
  - Field: id, judul, deskripsi, timestamps
  
- `app/Models/Catatan.php`
  - Model Eloquent untuk tabel catatan
  - Konfigurasi fillable fields
  
- `routes/web.php`
  - Resource routes untuk CRUD catatan
  - Redirect homepage ke index catatan

**Tanggung jawab:**
- ✅ Struktur database
- ✅ Migration setup
- ✅ Model configuration
- ✅ Routing system

---

### 2️⃣ AMAR - Fitur READ (Tampil & Detail)
**File yang dikerjakan:**
- `app/Http/Controllers/CatatanController.php`
  - Method `index()` - Menampilkan semua catatan
  - Method `show($id)` - Menampilkan detail satu catatan
  
- `resources/views/catatan/index.blade.php`
  - Halaman daftar semua catatan
  - Grid layout dengan card design
  - Alert untuk success messages
  
- `resources/views/catatan/show.blade.php`
  - Halaman detail catatan
  - Menampilkan judul, deskripsi lengkap
  - Informasi created_at dan updated_at

**Tanggung jawab:**
- ✅ Controller methods untuk read data
- ✅ View halaman index (list)
- ✅ View halaman show (detail)
- ✅ Design & styling untuk tampilan data

---

### 3️⃣ ZIDAN - Fitur ADD (Tambah Catatan)
**File yang dikerjakan:**
- `app/Http/Controllers/CatatanController.php`
  - Method `create()` - Menampilkan form tambah
  - Method `store(Request $request)` - Menyimpan data baru
  
- `resources/views/catatan/create.blade.php`
  - Form input untuk catatan baru
  - Validasi input client-side dan server-side
  - Error handling display

**Tanggung jawab:**
- ✅ Controller methods untuk create
- ✅ View form tambah catatan
- ✅ Validasi data input
- ✅ Success/error messaging

---

### 4️⃣ DANA - Fitur EDIT (Update Catatan)
**File yang dikerjakan:**
- `app/Http/Controllers/CatatanController.php`
  - Method `edit($id)` - Menampilkan form edit
  - Method `update(Request $request, $id)` - Update data
  
- `resources/views/catatan/edit.blade.php`
  - Form edit dengan data existing
  - Validasi input
  - Pre-filled form fields

**Tanggung jawab:**
- ✅ Controller methods untuk update
- ✅ View form edit catatan
- ✅ Load existing data ke form
- ✅ Validasi dan update ke database

---

### 5️⃣ IRJI - Fitur DELETE (Hapus Catatan)
**File yang dikerjakan:**
- `app/Http/Controllers/CatatanController.php`
  - Method `destroy($id)` - Menghapus catatan dari database

**Tanggung jawab:**
- ✅ Controller method untuk delete
- ✅ Logic penghapusan data
- ✅ Confirmation dialog (implemented in views)
- ✅ Success message after deletion

---

## 🗄️ Struktur Database

### Tabel: `catatan`
| Field | Type | Description |
|-------|------|-------------|
| id | BIGINT (Primary Key) | ID auto increment |
| judul | VARCHAR(255) | Judul catatan |
| deskripsi | TEXT | Isi/deskripsi catatan |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu terakhir diupdate |

---

## 🎯 Fitur-Fitur Website

### ✅ CRUD Lengkap
1. **CREATE** (Add) - Zidan
   - Form tambah catatan baru
   - Validasi input
   
2. **READ** (View) - Amar
   - Tampilan daftar semua catatan
   - Detail catatan individual
   
3. **UPDATE** (Edit) - Dana
   - Form edit catatan existing
   - Update data ke database
   
4. **DELETE** (Hapus) - Irji
   - Hapus catatan dari database
   - Confirmation dialog

---

## 🚀 Cara Menjalankan Project

### 1. Setup Database
```bash
# Edit .env file, sesuaikan dengan database Anda
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=catatan_sederhana
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Run Migrations
```bash
php artisan migrate
```

### 5. Start Development Server
```bash
php artisan serve
```

### 6. Akses Website
Buka browser dan kunjungi: `http://localhost:8000`

---

## 📁 Struktur File Project

```
catatan-sederhana-dev/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── CatatanController.php (Semua anggota)
│   └── Models/
│       └── Catatan.php (Rafif)
├── database/
│   └── migrations/
│       └── 2025_11_03_122001_create_catatan_table.php (Rafif)
├── resources/
│   └── views/
│       └── catatan/
│           ├── index.blade.php (Amar)
│           ├── create.blade.php (Zidan)
│           ├── edit.blade.php (Dana)
│           └── show.blade.php (Amar)
└── routes/
    └── web.php (Rafif)
```

---

## 🎨 Design & UI Features

### Styling
- Modern gradient background (Purple theme)
- Card-based layout
- Responsive design
- Hover effects & animations
- Clean and intuitive interface

### User Experience
- Confirmation dialog untuk delete
- Success messages setelah action
- Error handling & validation
- Easy navigation between pages

---

## 📝 Routes yang Tersedia

| Method | URI | Action | Deskripsi |
|--------|-----|--------|-----------|
| GET | `/` | Redirect | Redirect ke daftar catatan |
| GET | `/catatan` | index | Tampilkan semua catatan |
| GET | `/catatan/create` | create | Form tambah catatan |
| POST | `/catatan` | store | Simpan catatan baru |
| GET | `/catatan/{id}` | show | Detail catatan |
| GET | `/catatan/{id}/edit` | edit | Form edit catatan |
| PUT | `/catatan/{id}` | update | Update catatan |
| DELETE | `/catatan/{id}` | destroy | Hapus catatan |

---

## ✨ Fitur Tambahan

- ✅ Timestamps otomatis (created_at, updated_at)
- ✅ Validation untuk semua input
- ✅ Success/Error messages
- ✅ Responsive design
- ✅ Modern UI/UX
- ✅ Confirmation sebelum delete
- ✅ Text preview di list (max 100 karakter)

---

## 🧪 Testing & Quality Assurance

### PHPUnit Testing Implementation
Semua anggota tim berkontribusi dalam pembuatan automated testing menggunakan **PHPUnit**.

**Testing Team:**
- **Rafif Purnomo** - Unit & Feature Tests
- **Dana** - Unit & Feature Tests
- **Zidan** - Unit & Feature Tests
- **Amar** - Unit & Feature Tests
- **Irji** - Unit & Feature Tests

### Test Coverage

#### Unit Tests (`tests/Unit/CatatanModelTest.php`)
- ✅ Model creation test (Rafif)
- ✅ Fillable attributes test (Dana)
- ✅ Table name validation (Zidan)
- ✅ Update functionality test (Amar)
- ✅ Delete functionality test (Irji)
- ✅ Required field validation (Rafif)

#### Feature Tests (`tests/Feature/CatatanFeatureTest.php`)
- ✅ Homepage access test (Dana)
- ✅ Create new catatan test (Zidan)
- ✅ Read all catatan test (Amar)
- ✅ Update catatan test (Irji)
- ✅ Delete catatan test (Rafif)
- ✅ Timestamps test (Dana)
- ✅ Search functionality test (Zidan)
- ✅ Multiple creation test (Amar)
- ✅ Ordering test (Irji)

### CI/CD dengan GitHub Actions

**Workflow File:** `.github/workflows/tests.yml`

**Automated Testing pada:**
- Push ke branch `main` atau `develop`
- Pull Request ke branch `main` atau `develop`

**Testing Matrix:**
- PHP Versions: 8.2, 8.3
- Test Suites: Unit, Feature
- Total Kombinasi: 4 test runs

**Quality Requirements:**
- ✅ All tests must pass
- ✅ Minimum 80% code coverage
- ✅ No errors on all PHP versions

### Menjalankan Tests

```bash
# Semua tests
php artisan test

# Unit tests saja
php artisan test --testsuite=Unit

# Feature tests saja
php artisan test --testsuite=Feature

# Dengan coverage report
php artisan test --coverage --min=80
```

📖 **Dokumentasi Testing Lengkap:** [TESTING.md](TESTING.md)

---

## 🎓 Teknologi yang Digunakan

- **Framework:** Laravel 12.x
- **Database:** MySQL
- **Frontend:** Blade Templates + Custom CSS
- **Backend:** PHP 8.x
- **Testing:** PHPUnit
- **CI/CD:** GitHub Actions
- **Design:** Custom CSS (No framework dependencies)

---

## 👨‍💻 Kontribusi Setiap Anggota

### Rafif - Foundation
Membangun fondasi aplikasi dengan database schema, model, dan routing system.

### Amar - Data Display
Menampilkan data dengan design yang menarik dan user-friendly.

### Zidan - Data Input
Membuat sistem input data baru dengan validasi lengkap.

### Dana - Data Modification
Implementasi fitur edit/update data existing.

### Irji - Data Management
Mengelola penghapusan data dengan konfirmasi keamanan.

---

**🎉 Project Selesai Dikerjakan oleh Kelompok:**
**Rafif, Amar, Zidan, Dana, Irji**

**📅 Tanggal Pengembangan:** 3 November 2025  
**📅 Tanggal Testing Implementation:** 4 November 2025
