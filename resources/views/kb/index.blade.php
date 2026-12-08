<x-layouts.app title="Panduan">
    <x-page-header eyebrow="Knowledge base" title="Panduan mandiri" subtitle="Solusi cepat untuk kendala yang paling sering dilaporkan." />
    <form class="mb-6 flex flex-wrap gap-2">
        <div class="relative w-full max-w-md"><x-icon name="search" class="absolute top-3 left-3 text-muted" /><input name="q" value="{{ request('q') }}" placeholder="Cari: wifi, printer, password…" class="input pl-9"></div>
        <select name="category" class="input w-auto" data-autosubmit><option value="">Semua kategori</option>@foreach (\App\Models\Ticket::CATEGORIES as $c)<option @selected(request('category') === $c)>{{ $c }}</option>@endforeach</select>
    </form>
    @forelse ($articles->groupBy('category') as $cat => $items)
        <section class="mb-8">
            <h2 class="eyebrow mb-3">{{ $cat }}</h2>
            <ul class="divide-y divide-line border-y border-line">
                @foreach ($items as $a)
                    <li><a href="{{ route('kb.show', $a) }}" class="group flex items-center gap-4 py-4"><span class="flex-1"><span class="block font-medium group-hover:text-brand">{{ $a->title }}</span><span class="text-sm text-muted">{{ $a->summary }}</span></span><x-icon name="arrow" class="text-muted transition group-hover:translate-x-1 group-hover:text-brand" /></a></li>
                @endforeach
            </ul>
        </section>
    @empty
        <div class="panel"><x-empty title="Tidak ditemukan" icon="search">Coba kata lain, atau buat tiket.</x-empty></div>
    @endforelse
</x-layouts.app>
