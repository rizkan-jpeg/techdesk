<x-layouts.app title="Antrian tiket">
    <x-page-header eyebrow="Tim IT" title="Antrian tiket" subtitle="Diurutkan dari prioritas tertinggi dan deadline SLA terdekat." />
    <form class="mb-4 flex flex-wrap gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Cari kode atau masalah" class="input max-w-[240px]">
        <select name="status" class="input w-auto" data-autosubmit>
            <option value="">Semua aktif</option>
            @foreach (\App\Models\Ticket::STATUSES as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach
        </select>
        <select name="priority" class="input w-auto" data-autosubmit>
            <option value="">Semua prioritas</option>
            @foreach (\App\Models\Ticket::PRIORITIES as $k => $l)<option value="{{ $k }}" @selected(request('priority') === $k)>{{ $l }}</option>@endforeach
        </select>
        <select name="category" class="input w-auto" data-autosubmit>
            <option value="">Semua kategori</option>
            @foreach (\App\Models\Ticket::CATEGORIES as $c)<option @selected(request('category') === $c)>{{ $c }}</option>@endforeach
        </select>
        <label class="flex items-center gap-2 px-2 text-sm text-muted"><input type="checkbox" name="mine" value="1" data-autosubmit @checked(request('mine'))> Milik saya</label>
        <button class="btn btn-ghost">Cari</button>
    </form>
    <div class="panel overflow-x-auto">
        @if ($tickets->isEmpty())
            <x-empty title="Tidak ada tiket yang cocok" icon="ticket" />
        @else
        <table class="table">
            <thead><tr><th>Kode</th><th>Masalah</th><th>Prioritas</th><th>Status</th><th>Petugas</th><th class="text-right">SLA</th></tr></thead>
            <tbody>
            @foreach ($tickets as $t)
                <tr @class(['bg-danger/[.035]' => $t->isOverdue()])>
                    <td class="font-mono text-xs text-muted">{{ $t->code }}</td>
                    <td class="max-w-[340px]"><a href="{{ route('admin.tickets.show', $t) }}" class="block truncate font-medium hover:text-brand">{{ $t->subject }}</a><p class="truncate text-xs text-muted">{{ $t->user->name }} · {{ $t->location }} · {{ $t->category }}</p></td>
                    <td><x-badge :tone="$t->priorityTone()">{{ $t->priorityLabel() }}</x-badge></td>
                    <td><x-badge :tone="$t->statusTone()">{{ $t->statusLabel() }}</x-badge></td>
                    <td class="{{ $t->agent ? '' : 'text-muted italic' }}">{{ $t->agent?->name ?? 'kosong' }}</td>
                    <td class="text-right"><x-sla :ticket="$t" /></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>
    <div class="mt-4">{{ $tickets->links() }}</div>
</x-layouts.app>
