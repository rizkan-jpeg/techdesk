<x-layouts.app title="Buat tiket">
    <x-page-header eyebrow="Tiket baru" title="Laporkan kendala" subtitle="Jelaskan apa yang terjadi, sejak kapan, dan pesan error jika ada." />
    <div class="grid gap-8 lg:grid-cols-[1fr_300px]">
        <form method="POST" action="{{ route('tickets.store') }}" class="panel grid gap-4 p-6 sm:grid-cols-2">@csrf
            <x-field class="sm:col-span-2" label="Ringkasan masalah" name="subject" placeholder="mis. Laptop tidak bisa terhubung ke Wi-Fi kantor" required />
            <x-field label="Kategori" name="category" type="select" :options="['' => '— Pilih —'] + array_combine(\App\Models\Ticket::CATEGORIES, \App\Models\Ticket::CATEGORIES)" required />
            <x-field label="Lokasi / unit" name="location" placeholder="mis. Lt. 2 · Keuangan" required />
            <div class="sm:col-span-2">
                <span class="label">Prioritas</span>
                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                    @foreach (\App\Models\Ticket::PRIORITIES as $k => $l)
                        <label class="cursor-pointer rounded-[var(--radius-ui)] border border-line p-3 text-sm has-checked:border-brand has-checked:bg-brand/[.06]">
                            <input type="radio" name="priority" value="{{ $k }}" class="sr-only" @checked(old('priority', 'normal') === $k)>
                            <span class="block font-semibold">{{ $l }}</span>
                            <span class="font-mono text-[11px] text-muted">respons ≤ {{ \App\Models\Ticket::SLA_HOURS[$k] }} jam</span>
                        </label>
                    @endforeach
                </div>
                @error('priority')<p class="mt-1.5 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <x-field class="sm:col-span-2" label="Deskripsi" name="description" type="textarea" rows="6" placeholder="Langkah yang sudah dicoba, pesan error, nama perangkat…" required />
            <div class="flex gap-2 sm:col-span-2"><button class="btn btn-primary">Kirim tiket</button><a href="{{ route('dashboard') }}" class="btn btn-ghost">Batal</a></div>
        </form>
        <aside>
            <p class="eyebrow mb-3">Sebelum mengirim</p>
            <ul class="divide-y divide-line border-y border-line">
                @foreach ($articles as $a)
                    <li><a href="{{ route('kb.show', $a) }}" class="block py-3 text-sm hover:text-brand"><span class="font-medium">{{ $a->title }}</span><span class="block text-xs text-muted">{{ $a->summary }}</span></a></li>
                @endforeach
            </ul>
        </aside>
    </div>
</x-layouts.app>
