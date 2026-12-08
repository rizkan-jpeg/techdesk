<?php

return [
    'name' => 'TechDesk',
    'tagline' => 'IT helpdesk untuk kantor',
    'logo' => 'TD',
    'fonts' => 'https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600,700|ibm-plex-mono:400,500,600&display=swap',
    'auth_image' => 'https://images.unsplash.com/photo-1782406747294-10dd7e3bec06?auto=format&fit=crop&w=1400&q=80',
    'auth_quote' => 'Laporkan kendala dalam satu menit. Pantau sampai beres.',

    'admin_nav' => [
        ['Dashboard', 'admin.dashboard', 'grid'],
        ['Antrian tiket', 'admin.tickets.index', 'ticket', 'admin.tickets.*'],
        ['Knowledge base', 'admin.articles.index', 'book', 'admin.articles.*'],
        ['Akun', 'admin.users.index', 'users', 'admin.users.*'],
    ],

    'user_nav' => [
        ['Dashboard', 'dashboard', 'grid'],
        ['Tiket saya', 'tickets.index', 'ticket', 'tickets.index'],
        ['Buat tiket', 'tickets.create', 'plus'],
        ['Panduan', 'kb.index', 'book', 'kb.*'],
    ],

    'demo_notice' => 'Proyek portofolio — kantor, karyawan, dan tiket adalah data contoh fiktif.',
];
