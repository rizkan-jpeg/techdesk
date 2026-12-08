<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Tim IT · {{ now()->translatedFormat('l, j F') }}" title="Kondisi helpdesk">
        <x-slot:actions><a href="{{ route('admin.tickets.index') }}" class="btn btn-primary">Buka antrian</a></x-slot:actions>
    </x-page-header>

    <section class="grid grid-cols-2 gap-px overflow-hidden rounded-[var(--radius-panel)] border border-line bg-line lg:grid-cols-4 fade-up">
        <x-stat class="bg-surface p-5 sm:p-6" label="Tiket terbuka" :value="$openCount" hint="belum selesai" />
        <x-stat :class="$overdue ? 'p-5 sm:p-6 bg-[#fdf0ee] [&_p:nth-child(2)]:text-danger' : 'p-5 sm:p-6 bg-surface'" label="Lewat SLA" :value="$overdue" hint="melewati target respons" />
        <x-stat class="bg-surface p-5 sm:p-6" label="Belum ditugaskan" :value="$unassigned" hint="butuh pemilik" />
        <x-stat class="bg-surface p-5 sm:p-6" label="Rata-rata selesai" :value="$avgHours.' jam'" hint="30 hari terakhir" />
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-[1.55fr_1fr]">
        <section class="fade-up">
            <div class="mb-3 flex items-baseline justify-between"><h2 class="font-semibold">Paling mendesak</h2><span class="font-mono text-xs text-muted">urut deadline SLA</span></div>
            <div class="panel divide-y divide-line">
                @forelse ($urgent as $t)
                    <a href="{{ route('admin.tickets.show', $t) }}" class="grid grid-cols-[auto_1fr_auto] items-center gap-4 px-5 py-3.5 hover:bg-paper/70">
                        <span class="font-mono text-xs text-muted">{{ $t->code }}</span>
                        <span class="min-w-0"><span class="block truncate font-medium">{{ $t->subject }}</span><span class="block truncate text-xs text-muted">{{ $t->user->name }} · {{ $t->location }} · {{ $t->agent?->name ?? 'belum ditugaskan' }}</span></span>
                        <span class="text-right"><x-badge :tone="$t->priorityTone()">{{ $t->priorityLabel() }}</x-badge><span class="mt-1 block"><x-sla :ticket="$t" /></span></span>
                    </a>
                @empty
                    <x-empty title="Antrian bersih" icon="check" />
                @endforelse
            </div>
        </section>
        <aside class="space-y-8 fade-up">
            <section>
                <h2 class="mb-3 font-semibold">Kategori · 30 hari</h2>
                @php $max = max(1, $byCategory->max()); @endphp
                <ul class="space-y-2.5">
                    @foreach ($byCategory as $cat => $c)
                        <li class="grid grid-cols-[110px_1fr_28px] items-center gap-3 text-sm">
                            <span class="text-muted">{{ $cat }}</span>
                            <span class="h-2 rounded-sm bg-ink/[.06]"><span class="block h-full rounded-sm bg-brand" style="width: {{ $c / $max * 100 }}%"></span></span>
                            <span class="text-right font-mono tabular-nums">{{ $c }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
            <section>
                <h2 class="mb-3 font-semibold">Terbuka per prioritas</h2>
                <div class="grid grid-cols-4 overflow-hidden rounded-[var(--radius-panel)] border border-line bg-surface text-center">
                    @foreach (\App\Models\Ticket::PRIORITIES as $k => $l)
                        <div @class(['border-l border-line px-2 py-4 first:border-l-0', 'bg-danger/[.06]' => $k === 'urgent' && ($byPriority[$k] ?? 0)])>
                            <p class="font-mono text-2xl font-semibold tabular-nums">{{ $byPriority[$k] ?? 0 }}</p>
                            <p class="mt-1 text-[11px] uppercase tracking-wider text-muted">{{ $l }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
            <section>
                <h2 class="mb-3 font-semibold">Beban agen</h2>
                <ul class="divide-y divide-line border-y border-line text-sm">
                    @foreach ($agents as $a)
                        <li class="flex justify-between py-2.5"><span>{{ $a->name }}</span><span class="font-mono tabular-nums text-muted">{{ $a->open_count }} tiket</span></li>
                    @endforeach
                </ul>
            </section>
        </aside>
    </div>
</x-layouts.app>
