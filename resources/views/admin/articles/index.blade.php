<x-layouts.app title="Knowledge base">
    <x-page-header eyebrow="Tim IT" title="Knowledge base" subtitle="Panduan mandiri yang bisa dibaca semua karyawan.">
        <x-slot:actions><a href="{{ route('admin.articles.create') }}" class="btn btn-primary"><x-icon name="plus" /> Tulis artikel</a></x-slot:actions>
    </x-page-header>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Judul</th><th>Kategori</th><th class="text-right">Dibaca</th><th></th></tr></thead>
            <tbody>
            @forelse ($articles as $a)
                <tr>
                    <td><a href="{{ route('kb.show', $a) }}" class="font-medium hover:text-brand">{{ $a->title }}</a><p class="text-xs text-muted">{{ $a->summary }}</p></td>
                    <td class="text-muted">{{ $a->category }}</td>
                    <td class="text-right font-mono tabular-nums">{{ $a->views }}</td>
                    <td class="whitespace-nowrap text-right">
                        <a href="{{ route('admin.articles.edit', $a) }}" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.articles.destroy', $a) }}" class="inline" data-confirm="Hapus artikel ini?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4"><x-empty title="Belum ada artikel" icon="book" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
