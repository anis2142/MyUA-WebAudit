# MyUA WebAudit — integrated testing branch

This version is in `test-gabungan`. Main and each module branch remain separate.

## Laragon (existing project)

1. Start Laragon (MySQL and web server). In its terminal, enter your existing project folder.
2. Run `git status`; save or commit any local changes before switching or merging branches.
3. Run `git switch test-gabungan`, `git fetch origin`, `git merge --ff-only origin/test-gabungan`.
4. Install dependencies: `composer install`. Then run `composer require dompdf/dompdf:^3.1` once for PDF export. This adds the necessary dependency to your local composer.json and composer.lock; commit those two files only to your testing branch if the team wants to share the generated lock. PDF routes return a clear installation message if the library is absent.
5. Retain your existing .env and back up your database. Run `php artisan migrate` (do not use migrate:fresh with existing data). If the directory is empty, run `php artisan db:seed --class=UniversitySeeder` to seed 20 universities. The seeder uses updateOrCreate so it can also repair the default directory entries.
6. Run `php artisan storage:link` to expose uploaded university logos (if the link already exists, leave it).
7. Run `php artisan optimize:clear` then `php artisan serve`.
8. Open http://127.0.0.1:8000.

## Accounts and publication

Public registration creates an auditor. No preset or shared password. On a local installation without an administrator, log in as Auditor and use **Set up admin** in the sidebar, confirming your current password. Select Admin at login afterwards. The trusted Laragon terminal also supports:

```
php artisan myua:make-admin your-email@example.com
```

Confirm the prompt. Admins can manage users/universities, review all audit records and publish/unpublish completed results.
Auditors manage their own audit records only. Editing an audit makes it private again. Public visitors see published scores only, not auditor identities or notes. Login redirects to dashboard, public homepage redirects to the public dashboard.

## Session policy

Session 1 = January–June; Session 2 = July–December. The session is derived from audit date, so old data remains valid and no redundant session column is needed. Each year targets the 20 seeded universities per session. More than one audit per university can be recorded; coverage counts unique universities. Rankings/benchmarks use only the latest complete qualifying audit per university *within the selected session*. The public version uses latest published qualifying records. Missing audits are omitted, not scored zero. Stars are rounded to the nearest whole number; the original 4 performance tiers are retained.

## National analysis

All universities are ranked nationally. The Analysis page (`/analysis`) displays national averages for the five criteria, leading universities per criterion and performance-tier distribution. The comparison page compares 2–4 individual universities. The removal migration deletes only the obsolete `universities.cluster` column; IDs, audits, scores, users and published status remain. Back up before migration if you may need the former labels.

## Checks

`php artisan test` runs integration tests (PHPUnit uses an in-memory SQLite database, not your actual MySQL data). PHP's SQLite extension must be enabled for tests. Test the survey form, publication, filtering, comparison, PDF downloads and mobile layout in Laragon. Chart.js and Bootstrap currently load over CDN; charts require an internet connection; their exact values are also in tables. HTTPS check requires cURL, network access and a .my host; inconclusive checks must be reviewed manually.

## Data model

Existing normalized tables: users (1) → audits (many), universities (1) → audits (many), audits (1) → audit_scores (five rows, unique audit_id/category). Each audit_score contains three validated item scores, one computed average, and private remarks. The audits table stores overall index, percentage, performance tier, audit date and new nullable published_at. Session is derived from the date. University logos may be uploaded by admins; no third-party logo images are included by default.
