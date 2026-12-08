<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Fictional office "PT Contoh Sejahtera". Times are relative to now so SLA states stay realistic. */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        User::where('email', 'admin@demo.test')->update(['name' => 'Bima Santoso']);
        User::where('email', 'user@demo.test')->update(['name' => 'Ayu Kartika']);
        $agents = collect([User::firstWhere('email', 'admin@demo.test'), User::create(['name' => 'Rina Wulandari', 'email' => 'rina@demo.test', 'password' => 'password', 'role' => 'admin'])]);
        $staff = collect(['Hendra Gunawan', 'Siti Nurhaliza', 'Agus Setiawan', 'Lina Marlina', 'Teguh Wibowo'])
            ->map(fn ($n) => User::create(['name' => $n, 'email' => strtolower(explode(' ', $n)[0]).'@demo.test', 'password' => 'password', 'role' => 'user']))
            ->prepend(User::firstWhere('email', 'user@demo.test'))->values();

        // [reporter, subject, category, priority, status, hours ago, location, agent idx|null, description]
        $rows = [
            [0, 'VPN kantor tidak tersambung dari rumah', 'Jaringan', 'urgent', 'in_progress', 3, 'WFH · Pemasaran', 0, 'Sejak pagi FortiClient selalu gagal di 98% dengan pesan "Credential or SSLVPN configuration is wrong". Kemarin masih normal.'],
            [1, 'Printer Lt. 3 paper jam terus', 'Printer', 'high', 'open', 6, 'Lt. 3 · Keuangan', null, 'Printer HP LaserJet di dekat pantry macet setiap mencetak lebih dari 5 halaman. Sudah dibuka dan dibersihkan, masih sama.'],
            [2, 'Laptop tidak mau menyala setelah update', 'Hardware', 'high', 'in_progress', 10, 'Lt. 2 · Operasional', 1, 'Setelah update Windows semalam, laptop hanya menampilkan logo lalu mati sendiri. Lampu charger menyala.'],
            [3, 'Minta akses folder bersama Keuangan', 'Akun & Akses', 'normal', 'waiting', 20, 'Lt. 3 · Keuangan', 0, 'Saya karyawan baru di tim Keuangan dan belum bisa membuka folder \\\\fileserver\\keuangan.'],
            [0, 'Excel crash saat membuka file besar', 'Software', 'normal', 'open', 14, 'Lt. 2 · Pemasaran', null, 'File laporan 40 MB membuat Excel not responding lalu tertutup. File kecil aman.'],
            [4, 'Instal Figma di laptop desain', 'Software', 'low', 'open', 30, 'Lt. 1 · Kreatif', null, 'Mohon instal Figma desktop di laptop DSN-07 untuk proyek kampanye bulan depan.'],
            [5, 'Wi-Fi ruang rapat B sering putus', 'Jaringan', 'high', 'open', 11, 'Lt. 1 · Ruang rapat B', null, 'Saat rapat online, koneksi putus setiap 10–15 menit. Di ruang lain normal.'],
            [1, 'Lupa password email', 'Akun & Akses', 'normal', 'resolved', 50, 'Lt. 3 · Keuangan', 1, 'Akun email terkunci setelah salah memasukkan password 5 kali.'],
            [2, 'Monitor kedua tidak terdeteksi', 'Hardware', 'normal', 'resolved', 75, 'Lt. 2 · Operasional', 0, 'Monitor Dell 24" tidak terdeteksi lewat HDMI setelah pindah meja.'],
            [3, 'Scanner tidak muncul di komputer', 'Printer', 'low', 'resolved', 120, 'Lt. 3 · Keuangan', 1, 'Fitur scan ke komputer tidak menemukan perangkat.'],
            [0, 'Akun Zoom berbayar untuk webinar', 'Akun & Akses', 'low', 'resolved', 200, 'Lt. 2 · Pemasaran', 0, 'Butuh akun Zoom dengan kapasitas 300 peserta untuk webinar tanggal 20.'],
            [4, 'Keyboard laptop beberapa tombol mati', 'Hardware', 'normal', 'resolved', 260, 'Lt. 1 · Kreatif', 1, 'Tombol E, R, dan T tidak berfungsi sejak tersiram kopi.'],
            [5, 'Antivirus memblokir aplikasi akuntansi', 'Software', 'high', 'resolved', 330, 'Lt. 3 · Keuangan', 0, 'Defender mengkarantina file dari aplikasi akuntansi saat update.'],
            [2, 'Internet lambat seluruh lantai 2', 'Jaringan', 'urgent', 'resolved', 420, 'Lt. 2', 0, 'Kecepatan turun drastis untuk semua orang di lantai 2.'],
            [1, 'Printer warna hasil bergaris', 'Printer', 'normal', 'resolved', 500, 'Lt. 3 · Keuangan', 1, 'Hasil cetak warna ada garis putih horizontal.'],
            [3, 'Outlook tidak sinkron di HP', 'Software', 'low', 'resolved', 600, 'Lt. 3 · Keuangan', 1, 'Email baru tidak muncul di aplikasi Outlook Android.'],
        ];
        $resolveHours = [7, 4, 30, 50, 20, 5, 3, 26, 40];
        $r = 0;
        foreach ($rows as [$who, $subject, $cat, $prio, $status, $ago, $loc, $agent, $desc]) {
            $created = now()->subHours($ago)->subMinutes(rand(0, 50));
            $t = Ticket::create([
                'user_id' => $staff[$who]->id, 'agent_id' => $agent === null ? null : $agents[$agent]->id, 'subject' => $subject, 'category' => $cat,
                'priority' => $prio, 'status' => $status, 'location' => $loc, 'description' => $desc,
                'due_at' => $created->copy()->addHours(Ticket::SLA_HOURS[$prio]),
            ]);
            $t->forceFill(['created_at' => $created, 'updated_at' => $created,
                'resolved_at' => $status === 'resolved' ? $created->copy()->addHours($resolveHours[$r++ % count($resolveHours)]) : null])->saveQuietly();

            if ($agent !== null) {
                $t->replies()->create(['user_id' => $agents[$agent]->id, 'body' => 'Halo, tiket sudah saya terima dan sedang saya cek. Mohon pastikan perangkat tetap menyala.', 'created_at' => $created->copy()->addMinutes(40)]);
            }
            if ($status === 'waiting') {
                $t->replies()->create(['user_id' => $agents[$agent]->id, 'body' => 'Akses perlu persetujuan atasan. Mohon minta Kepala Keuangan membalas tiket ini atau mengirim persetujuan.', 'created_at' => $created->copy()->addHours(2)]);
            }
            if ($subject === 'VPN kantor tidak tersambung dari rumah') {
                $t->replies()->create(['user_id' => $agents[0]->id, 'internal' => true, 'body' => 'Sertifikat VPN kedaluwarsa tadi malam. Sedang perpanjang di firewall, perkiraan 30 menit.', 'created_at' => $created->copy()->addHours(1)]);
                $t->replies()->create(['user_id' => $staff[0]->id, 'body' => 'Baik, saya tunggu kabarnya. Terima kasih.', 'created_at' => $created->copy()->addHours(1)->addMinutes(20)]);
            }
            if ($status === 'resolved') {
                $t->replies()->create(['user_id' => $agents[$agent]->id, 'body' => 'Sudah beres. Silakan dicoba kembali, kabari jika masih bermasalah.', 'created_at' => $t->resolved_at]);
            }
        }

        $articles = [
            ['Wi-Fi kantor tersambung tapi tidak ada internet', 'Jaringan', 'Langkah cepat sebelum membuat tiket jaringan.', "Masalah ini biasanya terjadi karena alamat IP lama masih tersimpan setelah laptop dibawa pulang.\n\n- Matikan Wi-Fi, tunggu 10 detik, lalu nyalakan lagi.\n- Lupakan jaringan KANTOR-STAFF, lalu sambungkan ulang dengan akun kantor.\n- Buka browser dan pastikan halaman login portal tidak tertahan.\n\nJika rekan di ruangan yang sama juga tidak bisa terhubung, buat tiket prioritas Tinggi dan sebutkan nama ruangan.", 64],
            ['Cara reset password email sendiri', 'Akun & Akses', 'Ganti password tanpa menunggu tim IT.', "Pastikan nomor HP pemulihan sudah terdaftar saat aktivasi akun.\n\n- Buka halaman login email dan klik Lupa password.\n- Masukkan email kantor dan kode yang dikirim ke HP.\n- Buat password baru minimal 12 karakter.\n\nAkun terkunci setelah 5 kali salah. Tunggu 15 menit atau buat tiket kategori Akun & Akses.", 88],
            ['Printer paper jam: yang aman dilakukan', 'Printer', 'Mengeluarkan kertas tanpa merusak printer.', "Jangan menarik kertas ke arah berlawanan dengan jalur cetak, karena roller bisa rusak.\n\n- Matikan printer dan tunggu 5 menit agar fuser dingin.\n- Buka pintu belakang dan tarik kertas perlahan searah jalur cetak.\n- Kipas tumpukan kertas sebelum dimasukkan kembali ke baki.\n\nJika macet berulang lebih dari tiga kali sehari, buat tiket agar roller diperiksa.", 51],
            ['Menyambungkan VPN dari rumah', 'Jaringan', 'Pengaturan FortiClient untuk kerja jarak jauh.', "VPN diperlukan untuk membuka aplikasi internal dan folder bersama dari luar kantor.\n\n- Instal FortiClient VPN dari portal unduhan internal.\n- Isi Remote Gateway dengan alamat yang dikirim tim IT.\n- Masuk dengan akun kantor dan kode OTP dari aplikasi autentikator.", 47],
            ['Laptop lambat setelah update Windows', 'Software', 'Hal yang bisa dicek sendiri dalam 5 menit.', "Update besar sering menjalankan proses latar belakang selama satu sampai dua jam setelah restart.\n\n- Biarkan laptop menyala dan terhubung ke charger selama 30 menit.\n- Restart sekali lagi lewat menu Start, bukan tombol power.\n- Tutup aplikasi yang berjalan otomatis lewat Task Manager.", 33],
            ['Meminta akses folder bersama', 'Akun & Akses', 'Siapa yang perlu menyetujui dan apa yang dicantumkan.', "Akses folder bersama selalu membutuhkan persetujuan kepala divisi pemilik folder.\n\nSaat membuat tiket, cantumkan nama folder, jenis akses (baca atau ubah), dan nama atasan yang menyetujui. Tiket tanpa persetujuan akan berstatus Menunggu user.", 21],
            ['Monitor eksternal tidak terdeteksi', 'Hardware', 'Cek kabel, port, dan pengaturan tampilan.', "- Pastikan monitor menyala dan input source sesuai (HDMI atau DisplayPort).\n- Coba kabel lain atau port lain di laptop.\n- Tekan Windows + P lalu pilih Extend.\n\nJika tetap tidak terdeteksi, buat tiket dan sebutkan merek monitor serta nomor aset laptop.", 18],
        ];
        foreach ($articles as [$title, $cat, $summary, $body, $views]) {
            Article::create(compact('title', 'summary', 'body', 'views') + ['category' => $cat]);
        }
    }
}
