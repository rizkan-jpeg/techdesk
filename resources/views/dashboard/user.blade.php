<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="{{ now()->translatedFormat('l, j F') }}" :title="'Halo, '.Str::before(auth()->user()->name, ' ')" subtitle="Ada kendala perangkat atau akses? Laporkan, tim IT akan menanganinya.">
        <x-slot:actions><a href="{{ route('tickets.create') }}" class="btn btn-primary"><x-icon name="plus" /> Buat tiket</a></x-slot:actions>
    </x-page-header>
    <div class="grid gap-8 lg:grid-cols-[1.5fr_1fr]">
        <section class="fade-up">
            <div class="mb-3 flex items-baseline justify-between"><h2 class="font-semibold">Tiket aktif <span class="font-mono text-muted">{{ $open->count() }}</span></h2><span class="text-xs text-muted">{{ $resolved }} tiket sudah selesai</span></div>
            <div class="panel divide-y divide-line">
                @forelse ($open as $t)
                    <a href="{{ route('tickets.show', $t) }}" class="flex flex-wrap items-center gap-x-4 gap-y-1 px-5 py-4 hover:bg-paper/70">
                        <span class="font-mono text-xs text-muted">{{ $t->code }}</span>
                        <span class="min-w-0 flex-1 font-medium">{{ $t->subject }}</span>
                        <x-badge :tone="$t->statusTone()">{{ $t->statusLabel() }}</x-badge>
                        <span class="w-full pl-0 text-xs text-muted sm:pl-[68px]">{{ $t->agent ? 'Ditangani '.$t->agent->name : 'Menunggu ditugaskan' }} · dibuat {{ $t->created_at->diffForHumans() }}</span>
                    </a>
                @empty
                    <x-empty title="Tidak ada tiket aktif" icon="check">Semua perangkat aman.</x-empty>
                @endforelse
            </div>
        </section>
        <aside class="fade-up">
            <h2 class="mb-3 font-semibold">Coba atasi sendiri dulu</h2>
            <ul class="divide-y divide-line border-y border-line">
                @foreach ($articles as $a)
                    <li><a href="{{ route('kb.show', $a) }}" class="block py-3.5 hover:text-brand"><span class="font-mono text-[11px] uppercase tracking-wider text-muted">{{ $a->category }}</span><span class="mt-0.5 block font-medium">{{ $a->title }}</span></a></li>
                @endforeach
            </ul>
            <a href="{{ route('kb.index') }}" class="mt-3 inline-block text-sm text-brand">Semua panduan →</a>
        </aside>
    </div>
</x-layouts.app>
