# TechDesk

**IT helpdesk untuk kantor** — karyawan melaporkan kendala, tim IT menangani lewat antrian berprioritas dengan target waktu (SLA), plus knowledge base untuk solusi mandiri.

![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=flat-square&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS_4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=flat-square&logo=sqlite&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/tests-14_passing-2ea44f?style=flat-square)

> Proyek portofolio. Kantor, karyawan, dan tiket adalah **data contoh fiktif**.

![Landing page](docs/desktop-01-landing.png)
![Dashboard admin](docs/desktop-02-admin-dashboard.png)

## Fitur

| Peran | Fitur |
|---|---|
| **User** (karyawan) | Buat tiket (kategori, lokasi, prioritas), kode tiket otomatis `TD-0001`, lihat petugas dan sisa waktu SLA, balas tim IT, tandai masalah beres |
| | Knowledge base: cari dan baca panduan mandiri |
| **Admin** (tim IT) | Antrian tiket berurut prioritas + deadline SLA, filter status/prioritas/kategori/"milik saya", tiket lewat SLA ditandai merah |
| | Triase: ubah status, prioritas, kategori, tugaskan petugas; balas pelapor atau tulis **catatan internal** yang tidak terlihat pelapor |
| | CRUD artikel knowledge base (slug otomatis, hitungan dibaca) |
| | Dashboard: tiket terbuka, lewat SLA, belum ditugaskan, rata-rata waktu selesai, tiket per kategori, beban agen |

SLA: Darurat ≤ 4 jam · Tinggi ≤ 8 jam · Normal ≤ 24 jam · Rendah ≤ 72 jam.

Keamanan dasar: password di-hash, CSRF di semua form, rate limit login, role dicek di server, karyawan hanya bisa membuka tiket miliknya sendiri, catatan internal disaring di server, validasi semua input.

## Instalasi

```bash
git clone https://github.com/rizkan-jpeg/techdesk.git && cd techdesk
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan serve
```

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin (tim IT) | `admin@demo.test` | `password` |
| User (karyawan) | `user@demo.test` | `password` |

## Tes

```bash
php artisan test   # 14 tes: login, role, tiket & SLA, privasi tiket, catatan internal, triase, CRUD artikel
```

## Struktur

Dibangun di atas starter kit Laravel milik saya sendiri (auth admin/user, middleware role, layout, komponen Blade). File khusus TechDesk: `app/Models/{Ticket,TicketReply,Article}.php`, `app/Http/Controllers/{TicketController,ArticleController,Admin/*}.php`, `routes/project.php`, `resources/views/{tickets,kb,admin,dashboard}`, `resources/css/theme.css`.

## Kredit

Foto dari [Unsplash](https://unsplash.com) (lisensi Unsplash): Compagnons, Madeline Liu. Font: IBM Plex Sans & IBM Plex Mono (Bunny Fonts).

Dikembangkan dengan bantuan AI (Claude): saya menentukan scope, arah desain, dan meninjau serta menguji hasilnya.
