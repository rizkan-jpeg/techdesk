<x-layouts.app title="Tiket saya">
    <x-page-header eyebrow="Akun saya" title="Tiket saya">
        <x-slot:actions><a href="{{ route('tickets.create') }}" class="btn btn-primary"><x-icon name="plus" /> Buat tiket</a></x-slot:actions>
    </x-page-header>
    <div class="panel overflow-x-auto">
        @if ($tickets->isEmpty())
            <x-empty title="Belum ada tiket" icon="ticket" />
        @else
        <table class="table">
            <thead><tr><th>Kode</th><th>Masalah</th><th>Status</th><th>Petugas</th><th class="text-right">Dibuat</th></tr></thead>
            <tbody>
            @foreach ($tickets as $t)
                <tr>
                    <td class="font-mono text-xs text-muted">{{ $t->code }}</td>
                    <td><a href="{{ route('tickets.show', $t) }}" class="font-medium hover:text-brand">{{ $t->subject }}</a><p class="text-xs text-muted">{{ $t->category }} · {{ $t->replies_count }} balasan</p></td>
                    <td><x-badge :tone="$t->statusTone()">{{ $t->statusLabel() }}</x-badge></td>
                    <td class="text-muted">{{ $t->agent?->name ?? '—' }}</td>
                    <td class="text-right font-mono text-xs text-muted">{{ $t->created_at->translatedFormat('j M') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>
    <div class="mt-4">{{ $tickets->links() }}</div>
</x-layouts.app>
