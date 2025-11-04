# 🚀 Quick Testing Commands

## Composer Scripts

```bash
# Run all tests
composer test

# Run unit tests only
composer test:unit

# Run feature tests only
composer test:feature

# Run tests with coverage (min 80%)
composer test:coverage
```

## Artisan Commands

```bash
# Basic test run
php artisan test

# Run specific test suite
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Run specific test file
php artisan test tests/Unit/CatatanModelTest.php
php artisan test tests/Feature/CatatanFeatureTest.php

# Run with coverage
php artisan test --coverage
php artisan test --coverage --min=80

# Run tests in parallel (faster)
php artisan test --parallel

# Stop on first failure
php artisan test --stop-on-failure

# Run with detailed output
php artisan test --verbose
```

## PHPUnit Direct Commands

```bash
# Basic PHPUnit
vendor/bin/phpunit

# With specific configuration
vendor/bin/phpunit --configuration phpunit.xml

# Run specific test
vendor/bin/phpunit tests/Unit/CatatanModelTest.php

# With coverage HTML report
vendor/bin/phpunit --coverage-html coverage
```

## Testing Team
- **Rafif Purnomo**
- **Dana**
- **Zidan**
- **Amar**
- **Irji**

---
*Generated for Catatan Sederhana Project*
