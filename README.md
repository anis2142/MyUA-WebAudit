# MyUA-WebAudit

IMS566 — Malaysian Public University (Universiti Awam) Website Audit & Benchmarking System.

Laravel 12 / PHP 8.3+ / MySQL / Bootstrap 5. This repository is a **starter project**, not a finished audit system. The database migrations, models, existing scoring service and new module preview pages are ready for development. Authentication, CRUD, real rankings/charts, university seeding and PDF exports still need to be implemented by the assigned team members.

## Mula dekat sini

1. Baca [TEAM_GUIDE.md](TEAM_GUIDE.md) untuk cara clone, setup Laragon, pilih branch dan run website.
2. Buka [Issues](https://github.com/anis2142/MyUA-WebAudit/issues) untuk task checklist setiap orang.
3. Edit fail module sendiri, test dan buat pull request ke `main`.

| Ahli | Branch | Checklist |
|---|---|---|
| Anis (PM) | `core-system` | [#1 Core & Dashboard](https://github.com/anis2142/MyUA-WebAudit/issues/1) |
| Person 2 | `authentication` | [#2 Authentication](https://github.com/anis2142/MyUA-WebAudit/issues/2) |
| Person 3 | `audit-management` | [#3 Audit](https://github.com/anis2142/MyUA-WebAudit/issues/3) |
| Person 4 | `benchmarking` | [#4 Benchmarking](https://github.com/anis2142/MyUA-WebAudit/issues/4) |
| Person 5 | `university-management` | [#5 Universities](https://github.com/anis2142/MyUA-WebAudit/issues/5) |

Jangan upload `.env`, password, application key, data pengguna sebenar atau fail database. Jangan terus push perubahan module ke `main`. Preview pages belum ada auth dan tidak mengandungi data sebenar; jangan deploy starter ini sebagai sistem production.

Laravel framework: MIT license. Documentation: https://laravel.com/docs/12.x
