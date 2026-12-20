# MyUA-WebAudit — Cara mula coding (Laragon)

Semua ahli guna **satu project Laravel** yang PM dah setup. Tak perlu create Laravel project baru, tak perlu download ZIP atau buat migration sendiri. Setiap orang ada branch, MySQL database local sendiri dan fail module sendiri.

## 1. Clone dan pilih branch

Install Laragon (PHP 8.3+, MySQL), Composer, Git dan VS Code terlebih dahulu. Buka Laragon, tekan Start All dan Terminal. Jika repo private, terima invitation collaborator dahulu. Kalau dah clone sebelum ini, skip clone dan gunakan folder clone sedia ada.

```bat
cd C:\laragon\www
git clone https://github.com/anis2142/MyUA-WebAudit.git
cd MyUA-WebAudit
```

Tengok task sendiri dekat GitHub Issues. Jalankan **satu sahaja** daripada command ini mengikut nombor ahli.

| Person | Command |
|---|---|
| 1 – PM | `git switch core-system` |
| 2 | `git switch authentication` |
| 3 | `git switch audit-management` |
| 4 | `git switch benchmarking` |
| 5 | `git switch university-management` |

Semak branch: `git branch --show-current`. Kalau branch dah ada tetapi belum update, run `git pull --ff-only` bila working tree bersih.

## 2. Setup local sekali sahaja

Dalam terminal yang sama, run:

```bat
composer install
copy .env.example .env
php artisan key:generate
mysql -u root -e "CREATE DATABASE IF NOT EXISTS myua_audit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

**Kalau file .env dah ada, jangan copy atau generate key semula.** Buka VS Code dengan `code .`. Semak `.env` (setting contoh Laragon, ubah mengikut MySQL sendiri):

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myua_audit
DB_USERNAME=root
DB_PASSWORD=
```

Kalau MySQL ada password, guna `mysql -u root -p` untuk masukkan password secara interaktif. Jangan share password/APP_KEY.

```bat
php artisan config:clear
php artisan migrate
php artisan serve
```

Buka http://127.0.0.1:8000 dalam Chrome. Bootstrap CDN perlukan internet. Tak perlu npm install untuk layout starter ini. Guna port yang terminal tunjuk jika 8000 sudah digunakan.

Bila ingin semak route: `php artisan route:list`. Untuk test starter: `php artisan test` (test guna session array dan konfigurasi SQLite in-memory seperti phpunit.xml). Update test ikut feature masing-masing bila placeholder digantikan.

**Database masih kosong:** UniversitySeeder sengaja belum diisi; Person 5 kena siapkan 20 universiti. Person lain boleh buat fixture test local sendiri atau tunggu seeder siap. Jangan commit data audit palsu sebagai data sebenar. `php artisan db:seed` baru masukkan data universiti selepas seeder siap.

## 3. Fail mana nak edit?

Klik path dan buka fail dalam VS Code. Semua fail di jadual ini telah disediakan sebagai skeleton (kecuali kerja sebenar yang perlu kau sambung). Setiap module ada controller, route dan Blade sendiri. Semua page gunakan `@extends('layouts.app')`.

| Person | Fail utama | Folder view | Preview page |
|---|---|---|---|
| 1 | `routes/core.php`, `app/Http/Controllers/DashboardController.php`, `RankingController.php`, `app/Services/ScoringService.php`, `RankingService.php` | `resources/views/dashboard/`, `resources/views/rankings/` | /dashboard, /rankings |
| 2 | `routes/auth.php`, `app/Http/Controllers/AuthController.php`, `UserController.php`, `app/Http/Middleware/RoleMiddleware.php` | `resources/views/auth/`, `resources/views/users/` | /login, /register, /users, /users/create, /users/1, /users/1/edit, /profile |
| 3 | `routes/audits.php`, `app/Http/Controllers/AuditController.php` | `resources/views/audits/` | /audits, /audits/create, /audits/1, /audits/1/edit |
| 4 | `routes/benchmarking.php`, `app/Http/Controllers/BenchmarkController.php`, `BenchmarkReportController.php`, `app/Services/BenchmarkService.php` | `resources/views/benchmarking/`, `resources/views/comparison/`, `resources/views/reports/benchmarking.blade.php` | /benchmarking, /comparison |
| 5 | `routes/universities.php`, `app/Http/Controllers/UniversityController.php`, `UniversityReportController.php`, `database/seeders/UniversitySeeder.php` | `resources/views/universities/`, `resources/views/reports/university.blade.php`, `resources/views/layouts/app.blade.php`, `public/css/style.css` | /universities, /universities/create, /universities/1, /universities/1/edit |

Short controller/service names in the same table row refer to the same corresponding directory. Preview record ID 1 is illustrative; no real record is required for starter pages.

PDF routes `/reports/benchmarking/pdf` and `/reports/audits/1/pdf` intentionally return HTTP 501 (not implemented). Person 4/5 coordinate DomPDF installation with PM; do not independently change composer.json and composer.lock.

## 4. Cara sambung module (shared rules)

- **PM jaga shared files:** `routes/web.php`, `app/Models/`, `database/migrations/`, `config/audit.php`, `composer.json` dan `composer.lock`. Bincang dengan PM jika perlu ubah. Person 2 coordinate perubahan `bootstrap/app.php` untuk middleware. Person 5 jaga layout dan CSS; yang lain style page sendiri menggunakan Bootstrap.
- Route preview yang ada sekarang hanya GET. Tambah POST/PUT/PATCH/DELETE dalam route module sendiri bila implement feature; gunakan CSRF dan nama route yang sedia ada. Jangan buat perubahan database melalui GET. Auth/role middleware dan ownership checks wajib sebelum module yang baca atau ubah data sebenar digabungkan. Person 2 menyediakan auth; public signup mesti auditor. Jangan hardcode password/admin account.
- **Database:** `universities`: name, acronym, cluster, location, website_url, logo. `audits`: university_id, user_id, audit_date, overall_score, percentage, performance_tier. `audit_scores`: audit_id, category, score_1, score_2, score_3, average_score, notes. Model relationship: University->audits(), User->audits(), Audit->university(), Audit->user(), Audit->scores(), AuditScore->audit().
- Person 3 guna `config('audit.criteria')` untuk soalan dan **exact key** kategori: ui_ux, mobile, security, performance, content. Setiap audit mesti ada 5 rekod kategori, setiap satu 3 skor integer 1–5. Validate semua data termasuk universiti dan tarikh, cast skor ke int selepas validation dan simpan audit + skor dalam satu DB transaction. Panggil ScoringService::categoryAverage(), overallScore(), percentage(), performanceTier() melalui instance service semasa create/edit; kira overall menggunakan purata kategori yang belum dibundarkan dan simpan hasil, bukan input markah keseluruhan daripada user.
- **Ranking:** Person 1 siapkan RankingService. Guna audit terkini yang lengkap untuk setiap universiti (audit_date DESC, id DESC). Rank ikut overall_score DESC, acronym ASC sebagai tie-break. National dan cluster rank dikira sebelum filter. Dokumentasikan parameter dan output service supaya Person 4/5 boleh reuse.
- **Benchmark:** Person 4 siapkan BenchmarkService berdasarkan audit terkini yang sama; exclude yang belum audit dan kira average setiap kategori dengan berat sama per universiti. Share output dengan Person 3/5 untuk detail page dan PDF. Cluster yang belum audit = N/A, bukan 0.
- Person 3: HTTPS check mesti sahkan HTTPS dan certificate, bukan sekadar prefix URL. Jika buat server-side check, hadkan kepada domain universiti yang diluluskan, tolak private/internal IP, jangan follow redirect ke host yang tidak diluluskan dan gunakan timeout. Jika tak boleh check, minta auditor verify/manual score dan labelkan status. Jangan buat URL checker yang menerima URL arbitrary tanpa perlindungan.
- Person 5: 20 universiti ikut cluster dalam requirement (Research: UM, UKM, USM, UPM, UTM; Comprehensive: UiTM, UIAM, UMS, UNIMAS; Focused: UUM, UPSI, UTHM, UTeM, UMPSA, UniMAP, UMT, UniSZA, UMK, USIM, UPNM); semak domain rasmi dan lokasi. Seeder idempotent (updateOrCreate dengan acronym). Logo upload validate jenis/saiz dan guna storage disk; jangan delete universiti yang ada sejarah audit kerana foreign key sekarang cascade. Individual PDF perlu dapat rekod audit yang user dibenarkan tengok.
- **Design:** layout shared masih basic. Guna Bootstrap 5; JS page-specific boleh letak dalam @push('scripts'), CSS tambahan dalam @push('styles'). Person 5 koordinasi design akhir dengan PM. Chart.js boleh dimasukkan oleh Person 4 dalam page-specific script.

## 5. Upload coding bila dah siap

Semak branch betul dahulu.

```bat
git branch --show-current
git status
git add .
git status
git commit -m "Implement module features"
git push
```

Semak staged files sebelum commit. Jangan commit .env, vendor, node_modules, secret, data pengguna atau database dump. Jangan push terus ke main atau force push.

Buka GitHub → Pull requests → New pull request → base: main, compare: branch sendiri. Terangkan perubahan dan hasil test; link issue Person sendiri. PM semak dan merge bila siap. Tick checklist yang betul-betul selesai sahaja.

Jika PM dah merge module lain dan perlu update branch sendiri, pastikan tiada kerja belum commit; `git fetch origin`, kemudian `git merge origin/main` pada branch sendiri. Jika conflict, berhenti dan bincang dengan PM sebelum resolve. Jangan reset atau force push.

## 6. Masa mula kerja

Semua ahli boleh buka preview page tanpa login hanya untuk development. Page belum baca atau ubah data database. Jangan deploy starter ini. Tiada UI final, data audit, authentication, CRUD, ranking, Chart.js, DomPDF atau university seeding siap lagi. PM perlu semak auth, validation, scoring, PDF dan semua module dengan data sebenar sebelum submission. 
