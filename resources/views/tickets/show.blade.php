<x-layouts.app :title="$ticket->code">
    <a href="{{ route('tickets.index') }}" class="mb-5 inline-block text-sm text-muted hover:text-ink">← Tiket saya</a>
    <x-page-header :eyebrow="$ticket->code.' · '.$ticket->category" :title="$ticket->subject">
        <x-slot:actions>
            @if ($ticket->status !== 'resolved')
                <form method="POST" action="{{ route('tickets.close', $ticket) }}" data-confirm="Tandai tiket ini sudah beres?">@csrf @method('PATCH')<button class="btn btn-ghost"><x-icon name="check" /> Masalah sudah beres</button></form>
            @endif
        </x-slot:actions>
    </x-page-header>
    <div class="grid gap-8 lg:grid-cols-[1fr_280px]">
        <section>
            <x-thread :ticket="$ticket" :replies="$ticket->replies" />
            @if ($ticket->status !== 'resolved')
                <form method="POST" action="{{ route('tickets.reply', $ticket) }}" class="mt-6 ml-12 space-y-3">@csrf
                    <x-field label="Balas ke tim IT" name="body" type="textarea" rows="3" required />
                    <button class="btn btn-primary">Kirim balasan</button>
                </form>
            @endif
        </section>
        <aside>
            <dl class="panel divide-y divide-line text-sm">
                <div class="flex justify-between p-4"><dt class="text-muted">Status</dt><dd><x-badge :tone="$ticket->statusTone()">{{ $ticket->statusLabel() }}</x-badge></dd></div>
                <div class="flex justify-between p-4"><dt class="text-muted">Prioritas</dt><dd><x-badge :tone="$ticket->priorityTone()">{{ $ticket->priorityLabel() }}</x-badge></dd></div>
                <div class="flex justify-between p-4"><dt class="text-muted">Petugas</dt><dd class="font-medium">{{ $ticket->agent?->name ?? '—' }}</dd></div>
                <div class="flex justify-between p-4"><dt class="text-muted">Lokasi</dt><dd>{{ $ticket->location }}</dd></div>
                <div class="flex justify-between p-4"><dt class="text-muted">Target</dt><dd><x-sla :ticket="$ticket" /></dd></div>
            </dl>
        </aside>
    </div>
</x-layouts.app>
