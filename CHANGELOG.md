# Release Notes - Catatan Sederhana

## [v1.1.0] - 2025-11-04 - Testing Implementation

### 🧪 Added - PHPUnit Testing & CI/CD
**Dikerjakan oleh: Rafif Purnomo, Dana, Zidan, Amar, Irji**

#### Testing Infrastructure
- ✅ Implemented PHPUnit testing framework
- ✅ Added GitHub Actions CI/CD workflow (`.github/workflows/tests.yml`)
- ✅ Created comprehensive unit tests (`tests/Unit/CatatanModelTest.php`)
- ✅ Created comprehensive feature tests (`tests/Feature/CatatanFeatureTest.php`)
- ✅ Added test coverage requirement (minimum 80%)

#### Test Cases Added (Total: 15 tests)
**Unit Tests - CatatanModelTest.php:**
1. `test_catatan_model_can_be_created` - Tested by Rafif
2. `test_catatan_has_fillable_attributes` - Tested by Dana
3. `test_catatan_uses_correct_table` - Tested by Zidan
4. `test_catatan_can_be_updated` - Tested by Amar
5. `test_catatan_can_be_deleted` - Tested by Irji
6. `test_catatan_judul_is_required` - Tested by Rafif

**Feature Tests - CatatanFeatureTest.php:**
1. `test_homepage_can_be_accessed` - Tested by Dana
2. `test_can_create_new_catatan` - Tested by Zidan
3. `test_can_read_all_catatan` - Tested by Amar
4. `test_can_update_catatan` - Tested by Irji
5. `test_can_delete_catatan` - Tested by Rafif
6. `test_catatan_has_timestamps` - Tested by Dana
7. `test_can_search_catatan_by_judul` - Tested by Zidan
8. `test_can_create_multiple_catatan` - Tested by Amar
9. `test_catatan_can_be_ordered_by_date` - Tested by Irji

#### Documentation
- ✅ Created `TESTING.md` - Comprehensive testing documentation
- ✅ Created `TESTING_COMMANDS.md` - Quick command reference
- ✅ Updated `README.md` - Added testing badges and info
- ✅ Updated `DOKUMENTASI_KELOMPOK.md` - Added testing section

#### CI/CD Features
- ✅ Automated testing on push to `main` and `develop` branches
- ✅ Automated testing on pull requests
- ✅ Matrix testing on PHP 8.2 and 8.3
- ✅ Separate test runs for Unit and Feature suites
- ✅ Test artifacts upload
- ✅ Team member attribution in workflow

#### Composer Scripts
- ✅ `composer test` - Run all tests
- ✅ `composer test:unit` - Run unit tests only
- ✅ `composer test:feature` - Run feature tests only
- ✅ `composer test:coverage` - Run tests with coverage report

---

## [v1.0.0] - 2025-11-03 - Initial Release

### 🎉 Initial Application Development
**Dikerjakan oleh: Rafif, Amar, Zidan, Dana, Irji**

#### Database & Models (Rafif)
- ✅ Created `catatan` table migration
- ✅ Created `Catatan` model with fillable attributes
- ✅ Setup database relationships and configurations

#### Routing (Rafif)
- ✅ Implemented resource routes for CRUD operations
- ✅ Setup homepage redirect to catatan index

#### READ Features (Amar)
- ✅ Implemented `index()` method - List all catatan
- ✅ Implemented `show()` method - View single catatan
- ✅ Created `index.blade.php` view
- ✅ Created `show.blade.php` view
- ✅ Added modern card-based UI design

#### CREATE Features (Zidan)
- ✅ Implemented `create()` method - Show create form
- ✅ Implemented `store()` method - Save new catatan
- ✅ Created `create.blade.php` view
- ✅ Added input validation

#### UPDATE Features (Dana)
- ✅ Implemented `edit()` method - Show edit form
- ✅ Implemented `update()` method - Update catatan
- ✅ Created `edit.blade.php` view
- ✅ Pre-filled form with existing data

#### DELETE Features (Irji)
- ✅ Implemented `destroy()` method - Delete catatan
- ✅ Added confirmation dialog
- ✅ Success message on deletion

#### UI/UX Enhancements
- ✅ Modern purple gradient theme
- ✅ Responsive card-based layout
- ✅ Hover effects and animations
- ✅ Success/error message displays
- ✅ Clean and intuitive navigation

#### Documentation
- ✅ Created `DOKUMENTASI_KELOMPOK.md`
- ✅ Created `README.md`
- ✅ Detailed task distribution documentation

---

## Testing Team Credits
All automated testing implemented by:
- **Rafif Purnomo**
- **Dana**
- **Zidan**
- **Amar**
- **Irji**

---

# Laravel Framework Release Notes

## [Unreleased](https://github.com/laravel/laravel/compare/v12.9.0...12.x)

## [v12.9.0](https://github.com/laravel/laravel/compare/v12.8.0...v12.9.0) - 2025-10-21

**Full Changelog**: https://github.com/laravel/laravel/compare/v12.8.0...v12.9.0

## [v12.8.0](https://github.com/laravel/laravel/compare/v12.7.1...v12.8.0) - 2025-10-20

* [12.x] Makes test suite using broadcast's `null` driver by [@nunomaduro](https://github.com/nunomaduro) in https://github.com/laravel/laravel/pull/6691

## [v12.7.1](https://github.com/laravel/laravel/compare/v12.7.0...v12.7.1) - 2025-10-15

* Added `failover` driver to the `queue` config comment.  by [@sajjadhossainshohag](https://github.com/sajjadhossainshohag) in https://github.com/laravel/laravel/pull/6688

## [v12.7.0](https://github.com/laravel/laravel/compare/v12.6.0...v12.7.0) - 2025-10-14

**Full Changelog**: https://github.com/laravel/laravel/compare/v12.6.0...v12.7.0

## [v12.6.0](https://github.com/laravel/laravel/compare/v12.5.0...v12.6.0) - 2025-10-02

* Fix setup script by [@goldmont](https://github.com/goldmont) in https://github.com/laravel/laravel/pull/6682

## [v12.5.0](https://github.com/laravel/laravel/compare/v12.4.0...v12.5.0) - 2025-09-30

* [12.x] Fix type casting for environment variables in config files by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6670
* Fix CVEs affecting vite by [@faissaloux](https://github.com/faissaloux) in https://github.com/laravel/laravel/pull/6672
* Update .editorconfig to target compose.yaml by [@fredikaputra](https://github.com/fredikaputra) in https://github.com/laravel/laravel/pull/6679
* Add pre-package-uninstall script to composer.json by [@cosmastech](https://github.com/cosmastech) in https://github.com/laravel/laravel/pull/6681

## [v12.4.0](https://github.com/laravel/laravel/compare/v12.3.1...v12.4.0) - 2025-08-29

* [12.x] Add default Redis retry configuration by [@mateusjatenee](https://github.com/mateusjatenee) in https://github.com/laravel/laravel/pull/6666

## [v12.3.1](https://github.com/laravel/laravel/compare/v12.3.0...v12.3.1) - 2025-08-21

* [12.x] Bump Pint version by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6653
* [12.x] Making sure all related processed are closed when terminating the currently command by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6654
* [12.x] Use application name from configuration by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6655
* Bring back postAutoloadDump script by [@jasonvarga](https://github.com/jasonvarga) in https://github.com/laravel/laravel/pull/6662

## [v12.3.0](https://github.com/laravel/laravel/compare/v12.2.0...v12.3.0) - 2025-08-03

* Fix Critical Security Vulnerability in form-data Dependency by [@izzygld](https://github.com/izzygld) in https://github.com/laravel/laravel/pull/6645
* Revert "fix" by [@RobertBoes](https://github.com/RobertBoes) in https://github.com/laravel/laravel/pull/6646
* Change composer post-autoload-dump script to Artisan command by [@lmjhs](https://github.com/lmjhs) in https://github.com/laravel/laravel/pull/6647

## [v12.2.0](https://github.com/laravel/laravel/compare/v12.1.0...v12.2.0) - 2025-07-11

* Add Vite 7 support by [@timacdonald](https://github.com/timacdonald) in https://github.com/laravel/laravel/pull/6639

## [v12.1.0](https://github.com/laravel/laravel/compare/v12.0.11...v12.1.0) - 2025-07-03

* [12.x] Disable nightwatch in testing by [@laserhybiz](https://github.com/laserhybiz) in https://github.com/laravel/laravel/pull/6632
* [12.x] Reorder environment variables in phpunit.xml for logical grouping by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6634
* Change to hyphenate prefixes and cookie names by [@u01jmg3](https://github.com/u01jmg3) in https://github.com/laravel/laravel/pull/6636
* [12.x] Fix type casting for environment variables in config files by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6637

## [v12.0.11](https://github.com/laravel/laravel/compare/v12.0.10...v12.0.11) - 2025-06-10

**Full Changelog**: https://github.com/laravel/laravel/compare/v12.0.10...v12.0.11

## [v12.0.10](https://github.com/laravel/laravel/compare/v12.0.9...v12.0.10) - 2025-06-09

* fix alphabetical order by [@Khuthaily](https://github.com/Khuthaily) in https://github.com/laravel/laravel/pull/6627
* [12.x] Reduce redundancy and keeps the .gitignore file cleaner by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6629
* [12.x] Fix: Add void return type to satisfy Rector analysis by [@Aluisio-Pires](https://github.com/Aluisio-Pires) in https://github.com/laravel/laravel/pull/6628

## [v12.0.9](https://github.com/laravel/laravel/compare/v12.0.8...v12.0.9) - 2025-05-26

* [12.x] Remove apc by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6611
* [12.x] Add JSON Schema to package.json by [@martinbean](https://github.com/martinbean) in https://github.com/laravel/laravel/pull/6613
* Minor language update by [@woganmay](https://github.com/woganmay) in https://github.com/laravel/laravel/pull/6615
* Enhance .gitignore to exclude common OS and log files by [@mohammadRezaei1380](https://github.com/mohammadRezaei1380) in https://github.com/laravel/laravel/pull/6619

## [v12.0.8](https://github.com/laravel/laravel/compare/v12.0.7...v12.0.8) - 2025-05-12

* [12.x] Clean up URL formatting in README by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6601

## [v12.0.7](https://github.com/laravel/laravel/compare/v12.0.6...v12.0.7) - 2025-04-15

* Add `composer run test` command by [@crynobone](https://github.com/crynobone) in https://github.com/laravel/laravel/pull/6598
* Partner Directory Changes in ReadME by [@joshcirre](https://github.com/joshcirre) in https://github.com/laravel/laravel/pull/6599

## [v12.0.6](https://github.com/laravel/laravel/compare/v12.0.5...v12.0.6) - 2025-04-08

**Full Changelog**: https://github.com/laravel/laravel/compare/v12.0.5...v12.0.6

## [v12.0.5](https://github.com/laravel/laravel/compare/v12.0.4...v12.0.5) - 2025-04-02

* [12.x] Update `config/mail.php` to match the latest core configuration by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6594

## [v12.0.4](https://github.com/laravel/laravel/compare/v12.0.3...v12.0.4) - 2025-03-31

* Bump vite from 6.0.11 to 6.2.3 - Vulnerability patch by [@abdel-aouby](https://github.com/abdel-aouby) in https://github.com/laravel/laravel/pull/6586
* Bump vite from 6.2.3 to 6.2.4 by [@thinkverse](https://github.com/thinkverse) in https://github.com/laravel/laravel/pull/6590

## [v12.0.3](https://github.com/laravel/laravel/compare/v12.0.2...v12.0.3) - 2025-03-17

* Remove reverted change from CHANGELOG.md by [@AJenbo](https://github.com/AJenbo) in https://github.com/laravel/laravel/pull/6565
* Improves clarity in app.css file by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6569
* [12.x] Refactor: Structural improvement for clarity by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6574
* Bump axios from 1.7.9 to 1.8.2 - Vulnerability patch by [@abdel-aouby](https://github.com/abdel-aouby) in https://github.com/laravel/laravel/pull/6572
* [12.x] Remove Unnecessarily [@source](https://github.com/source) by [@AhmedAlaa4611](https://github.com/AhmedAlaa4611) in https://github.com/laravel/laravel/pull/6584

## [v12.0.2](https://github.com/laravel/laravel/compare/v12.0.1...v12.0.2) - 2025-03-04

* Make the github test action run out of the box independent of the choice of testing framework by [@ndeblauw](https://github.com/ndeblauw) in https://github.com/laravel/laravel/pull/6555

## [v12.0.1](https://github.com/laravel/laravel/compare/v12.0.0...v12.0.1) - 2025-02-24

* [12.x] prefer stable stability by [@pataar](https://github.com/pataar) in https://github.com/laravel/laravel/pull/6548

## [v12.0.0 (2025-??-??)](https://github.com/laravel/laravel/compare/v11.0.2...v12.0.0)

Laravel 12 includes a variety of changes to the application skeleton. Please consult the diff to see what's new.
