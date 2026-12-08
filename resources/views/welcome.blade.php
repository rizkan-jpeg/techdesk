<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechDesk — IT helpdesk untuk kantor</title>
    <meta name="description" content="TechDesk: tiket kendala IT, antrian dengan SLA, dan knowledge base. Proyek portofolio dengan data contoh.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="{{ config('kit.fonts') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper">
<div class="bg-side text-side-ink">
    <p class="border-b border-white/10 px-4 py-2 text-center font-mono text-[11px] text-white/55">{{ config('kit.demo_notice') }}</p>
    <header class="mx-auto flex max-w-[1200px] items-center justify-between px-6 py-5">
        <a href="/" class="flex items-center gap-2.5"><span class="grid size-8 place-items-center rounded bg-signal font-mono text-xs font-bold text-side">TD</span><span class="text-lg font-semibold">TechDesk</span></a>
        <nav class="hidden gap-8 text-sm text-white/60 md:flex"><a href="#alur" class="hover:text-white">Alur</a><a href="#sla" class="hover:text-white">SLA</a><a href="#peran" class="hover:text-white">Peran</a></nav>
        @auth
            <a href="{{ route(auth()->user()->homeRoute()) }}" class="btn bg-white text-side">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn border border-white/20 text-white hover:bg-white/10">Masuk</a>
        @endauth
    </header>

    <section class="mx-auto grid max-w-[1200px] gap-12 px-6 pt-10 pb-20 lg:grid-cols-[1.05fr_1fr] lg:items-center lg:pt-16 lg:pb-28">
        <div class="fade-up">
            <p class="mb-6 font-mono text-xs text-signal">// helpdesk internal · tiket · SLA · panduan</p>
            <h1 class="text-[44px] font-semibold leading-[1.04] tracking-[-0.025em] sm:text-[62px]">Printer macet, Wi-Fi putus, lupa password. Lapor sekali, pantau sampai beres.</h1>
            <p class="mt-6 max-w-lg text-lg leading-relaxed text-white/65">TechDesk mengubah pesan WhatsApp “Mas, laptop saya error” jadi tiket yang punya prioritas, petugas, dan target waktu respons.</p>
            <div class="mt-9 flex flex-wrap items-center gap-4">
                <a href="{{ route('login') }}" class="btn bg-signal px-6 py-3 text-side hover:brightness-105">Masuk ke demo <x-icon name="arrow" /></a>
                <span class="font-mono text-xs text-white/50">user@demo.test / password</span>
            </div>
        </div>
        <div class="relative fade-up" style="animation-delay:.1s">
            <img src="https://images.unsplash.com/photo-1598970434795-0c54fe7c0648?auto=format&fit=crop&w=1000&h=820&q=78" alt="Petugas support memakai headset di depan komputer" class="aspect-[10/8.2] w-full rounded-md object-cover opacity-90">
            {{-- Ticket feed, drawn in HTML --}}
            <div class="absolute -bottom-10 left-4 right-4 rounded-md border border-white/10 bg-[#0f2231]/95 p-4 font-mono text-[12px] shadow-2xl backdrop-blur sm:-left-10 sm:right-auto sm:w-[380px]">
                <p class="mb-3 text-white/45">antrian · prioritas ↓</p>
                @foreach ([['TD-0042', 'VPN tidak tersambung', 'DARURAT', 'text-[#ff8a80]', '1j 12m'], ['TD-0041', 'Printer Lt. 3 paper jam', 'TINGGI', 'text-[#ffc46b]', '5j 40m'], ['TD-0039', 'Akses folder Keuangan', 'NORMAL', 'text-white/60', '19j']] as [$c, $s, $p, $tone, $sla])
                    <div class="grid grid-cols-[62px_1fr_auto] gap-3 border-t border-white/10 py-2 text-white/85"><span class="text-white/45">{{ $c }}</span><span class="truncate">{{ $s }}</span><span class="{{ $tone }}">{{ $p }} · {{ $sla }}</span></div>
                @endforeach
            </div>
        </div>
    </section>
</div>

<main>
    <section id="alur" class="mx-auto max-w-[1200px] px-6 pt-28 pb-20">
        <h2 class="max-w-xl text-3xl font-semibold tracking-tight sm:text-4xl">Tiga langkah, tanpa tiket yang hilang di chat.</h2>
        <ol class="mt-12 grid gap-10 md:grid-cols-3">
            @foreach ([['01', 'Lapor', 'Karyawan memilih kategori, lokasi, dan prioritas. Sistem langsung menghitung target respons.'], ['02', 'Triase', 'Tim IT melihat antrian berurut prioritas dan SLA, lalu menugaskan petugas dan mencatat catatan internal.'], ['03', 'Beres', 'Pelapor bisa membalas, menandai masalah selesai, atau mencoba panduan mandiri lebih dulu.']] as [$n, $t, $d])
                <li class="border-t-2 border-ink pt-5"><span class="font-mono text-sm text-brand">{{ $n }}</span><h3 class="mt-3 text-xl font-semibold">{{ $t }}</h3><p class="mt-2 leading-relaxed text-muted">{{ $d }}</p></li>
            @endforeach
        </ol>
    </section>

    <section id="sla" class="border-y border-line bg-surface">
        <div class="mx-auto grid max-w-[1200px] gap-12 px-6 py-20 lg:grid-cols-[1fr_1.1fr] lg:items-center">
            <div>
                <p class="eyebrow mb-3">Service level</p>
                <h2 class="text-3xl font-semibold tracking-tight sm:text-4xl">Setiap prioritas punya batas waktu.</h2>
                <p class="mt-4 max-w-md leading-relaxed text-muted">Tiket yang melewati target ditandai merah di antrian dan dashboard, jadi tidak ada yang terlupa sampai besok.</p>
            </div>
            <table class="w-full text-left text-sm">
                <thead><tr class="border-b-2 border-ink"><th class="py-3 font-semibold">Prioritas</th><th class="py-3 font-semibold">Contoh</th><th class="py-3 text-right font-semibold">Respons</th></tr></thead>
                <tbody class="divide-y divide-line">
                    @foreach ([['Darurat', 'Server/VPN mati, satu divisi tidak bisa kerja', 4, 'text-danger'], ['Tinggi', 'Printer divisi rusak, laptop tidak menyala', 8, 'text-warn'], ['Normal', 'Instal aplikasi, akses folder', 24, ''], ['Rendah', 'Permintaan perangkat baru', 72, 'text-muted']] as [$p, $e, $h, $tone])
                        <tr><td class="py-3.5 font-semibold {{ $tone }}">{{ $p }}</td><td class="py-3.5 text-muted">{{ $e }}</td><td class="py-3.5 text-right font-mono">≤ {{ $h }} jam</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section id="peran" class="mx-auto grid max-w-[1200px] gap-10 px-6 py-20 md:grid-cols-2">
        <div class="rounded-md bg-side p-8 text-side-ink sm:p-10">
            <p class="font-mono text-xs text-signal">role:admin · Tim IT</p>
            <h3 class="mt-4 text-2xl font-semibold">Antrian, triase, knowledge base.</h3>
            <p class="mt-3 leading-relaxed text-white/65">Filter tiket, tugaskan petugas, ubah status dan prioritas, balas pelapor atau tulis catatan internal, kelola artikel panduan dan akun.</p>
        </div>
        <div class="rounded-md border border-line bg-surface p-8 sm:p-10">
            <p class="font-mono text-xs text-brand">role:user · Karyawan</p>
            <h3 class="mt-4 text-2xl font-semibold">Lapor, pantau, selesai.</h3>
            <p class="mt-3 leading-relaxed text-muted">Buat tiket, lihat siapa yang menangani dan sisa waktu SLA, balas tim IT, dan baca panduan mandiri. Hanya tiket miliknya sendiri yang terlihat.</p>
        </div>
    </section>
</main>

<footer class="border-t border-line">
    <div class="mx-auto flex max-w-[1200px] flex-wrap justify-between gap-4 px-6 py-8 text-xs text-muted">
        <p>TechDesk — proyek portofolio Rizkan Aziz. Laravel · Blade · Tailwind CSS · SQLite.</p>
        <p>Foto: Compagnons, Madeline Liu / Unsplash</p>
    </div>
</footer>
</body>
</html>
