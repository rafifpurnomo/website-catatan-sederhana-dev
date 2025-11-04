# Testing Documentation - Catatan Sederhana

## 📋 Informasi Tim Testing

Testing dilakukan oleh tim berikut:
- **Rafif Purnomo** - Unit & Feature Testing
- **Dana** - Unit & Feature Testing  
- **Zidan** - Unit & Feature Testing
- **Amar** - Unit & Feature Testing
- **Irji** - Unit & Feature Testing

## 🧪 Framework Testing

Aplikasi ini menggunakan **PHPUnit** sebagai framework testing yang merupakan standar untuk testing aplikasi PHP/Laravel.

## 📁 Struktur Testing

```
tests/
├── Feature/
│   ├── ExampleTest.php
│   └── CatatanFeatureTest.php      # Feature tests untuk aplikasi catatan
├── Unit/
│   ├── ExampleTest.php
│   └── CatatanModelTest.php        # Unit tests untuk model Catatan
└── TestCase.php
```

## 🚀 Menjalankan Tests Secara Lokal

### Menjalankan Semua Tests
```bash
php artisan test
```

### Menjalankan Unit Tests Saja
```bash
php artisan test --testsuite=Unit
```

### Menjalankan Feature Tests Saja
```bash
php artisan test --testsuite=Feature
```

### Menjalankan Tests dengan Coverage
```bash
php artisan test --coverage
```

### Menjalankan Tests dengan Coverage Minimum
```bash
php artisan test --coverage --min=80
```

## 🔍 Daftar Test Cases

### Unit Tests (CatatanModelTest.php)

| No | Test Case | Tested By | Deskripsi |
|----|-----------|-----------|-----------|
| 1 | `test_can_create_catatan_model` | Rafif | Memastikan model dapat dibuat (CREATE) |
| 2 | `test_can_read_catatan_model` | Dana | Memastikan model dapat dibaca (READ) |
| 3 | `test_can_update_catatan_model` | Zidan | Memastikan model dapat diupdate (UPDATE) |
| 4 | `test_can_delete_catatan_model` | Amar | Memastikan model dapat dihapus (DELETE) |

### Feature Tests (CatatanFeatureTest.php)

| No | Test Case | Tested By | Deskripsi |
|----|-----------|-----------|-----------|
| 1 | `test_can_create_catatan` | Rafif | Test fitur CREATE catatan |
| 2 | `test_can_read_all_catatan` | Dana | Test fitur READ semua catatan |
| 3 | `test_can_read_single_catatan` | Zidan | Test fitur READ satu catatan |
| 4 | `test_can_update_catatan` | Amar | Test fitur UPDATE catatan |
| 5 | `test_can_delete_catatan` | Irji | Test fitur DELETE catatan |

## 🔄 GitHub Actions CI/CD

### Workflow Configuration

File: `.github/workflows/tests.yml`

Workflow ini akan berjalan secara otomatis ketika:
- Ada push ke branch `main` atau `develop`
- Ada pull request ke branch `main` atau `develop`

### Matrix Testing

Tests akan berjalan pada kombinasi berikut:
- **PHP Versions**: 8.2, 8.3
- **Test Suites**: Unit, Feature

Total: **4 kombinasi** (2 PHP versions × 2 test suites)

**Total Test Cases**: 9 tests (4 Unit + 5 Feature) fokus pada CRUD operations

### Langkah-langkah CI/CD

1. **Checkout code** - Mengambil kode dari repository
2. **Setup PHP** - Install PHP dengan extensions yang diperlukan
3. **Install dependencies** - Install Composer packages
4. **Setup environment** - Copy .env.example dan generate app key
5. **Create database** - Buat SQLite database untuk testing
6. **Run migrations** - Jalankan database migrations
7. **Execute tests** - Jalankan PHPUnit tests dengan coverage
8. **Upload artifacts** - Upload hasil testing

### Coverage Requirement

Tests harus memiliki minimal **80% code coverage** untuk pass.

## ✅ Kriteria Testing Success

Tests dianggap berhasil jika:
1. ✅ Semua test cases passing
2. ✅ Code coverage minimum 80%
3. ✅ Tidak ada error pada semua PHP versions
4. ✅ Tidak ada warning atau deprecation notices

## 📊 Test Report

Setelah tests berjalan, artifacts akan tersedia dengan informasi:
- Test results untuk setiap kombinasi PHP version dan test suite
- Log files dari aplikasi
- Coverage report

## 🛠️ Troubleshooting

### Database Error
Jika ada error terkait database, pastikan:
```bash
touch database/database.sqlite
php artisan migrate --env=testing
```

### Missing Dependencies
Jika ada error missing dependencies:
```bash
composer install
```

### Permission Error
Jika ada error permission pada storage:
```bash
chmod -R 775 storage bootstrap/cache
```

## 📝 Best Practices

1. **Selalu gunakan RefreshDatabase** trait untuk database tests
2. **Beri nama test yang deskriptif** dengan prefix `test_`
3. **Sertakan author/tester** di dalam docblock
4. **Group related tests** dalam satu test class
5. **Mock external services** untuk unit tests
6. **Test happy path dan edge cases**

## 📚 Resources

- [PHPUnit Documentation](https://phpunit.de/documentation.html)
- [Laravel Testing Documentation](https://laravel.com/docs/testing)
- [GitHub Actions Documentation](https://docs.github.com/actions)

---

**Last Updated**: November 4, 2025  
**Repository**: website-catatan-sederhana-dev  
**Branch**: main
