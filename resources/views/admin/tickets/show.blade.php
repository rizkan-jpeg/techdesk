<x-layouts.app :title="$ticket->code">
    <a href="{{ route('admin.tickets.index') }}" class="mb-5 inline-block text-sm text-muted hover:text-ink">← Antrian</a>
    <x-page-header :eyebrow="$ticket->code.' · dibuat '.$ticket->created_at->translatedFormat('j M Y, H:i')" :title="$ticket->subject" />
    <div class="grid gap-8 lg:grid-cols-[1fr_300px]">
        <section>
            <x-thread :ticket="$ticket" :replies="$ticket->replies" />
            <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}" class="panel mt-6 space-y-3 p-5 sm:ml-12">@csrf
                <x-field label="Balasan" name="body" type="textarea" rows="3" placeholder="Tulis langkah penanganan atau pertanyaan ke pelapor…" required />
                <div class="flex flex-wrap items-center gap-3">
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="internal" value="1"> Catatan internal (tidak terlihat pelapor)</label>
                    <select name="then" class="input ml-auto w-auto text-sm">
                        <option value="">Status tetap</option>
                        <option value="in_progress">→ Ditangani</option>
                        <option value="waiting">→ Menunggu user</option>
                        <option value="resolved">→ Selesai</option>
                    </select>
                    <button class="btn btn-primary">Kirim</button>
                </div>
            </form>
        </section>
        <aside class="space-y-5">
            <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="panel space-y-4 p-5">@csrf @method('PATCH')
                <p class="eyebrow">Triase</p>
                <x-field label="Status" name="status" type="select" :value="$ticket->status" :options="\App\Models\Ticket::STATUSES" />
                <x-field label="Prioritas" name="priority" type="select" :value="$ticket->priority" :options="\App\Models\Ticket::PRIORITIES" />
                <x-field label="Kategori" name="category" type="select" :value="$ticket->category" :options="array_combine(\App\Models\Ticket::CATEGORIES, \App\Models\Ticket::CATEGORIES)" />
                <x-field label="Petugas" name="agent_id" type="select" :value="$ticket->agent_id" :options="['' => '— Belum ditugaskan —'] + $agents->all()" />
                <button class="btn btn-primary w-full">Simpan</button>
            </form>
            <dl class="panel divide-y divide-line text-sm">
                <div class="flex justify-between p-4"><dt class="text-muted">Pelapor</dt><dd class="text-right"><span class="font-medium">{{ $ticket->user->name }}</span><span class="block text-xs text-muted">{{ $ticket->user->email }}</span></dd></div>
                <div class="flex justify-between p-4"><dt class="text-muted">Lokasi</dt><dd>{{ $ticket->location }}</dd></div>
                <div class="flex justify-between p-4"><dt class="text-muted">Target SLA</dt><dd class="text-right"><span class="block font-mono text-xs">{{ $ticket->due_at->translatedFormat('j M, H:i') }}</span><x-sla :ticket="$ticket" /></dd></div>
            </dl>
        </aside>
    </div>
</x-layouts.app>
