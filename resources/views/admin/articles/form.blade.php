<x-layouts.app :title="$article->exists ? 'Edit artikel' : 'Artikel baru'">
    <x-page-header eyebrow="Knowledge base" :title="$article->exists ? 'Edit artikel' : 'Artikel baru'" />
    <form method="POST" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" class="panel grid max-w-3xl gap-4 p-6 sm:grid-cols-2">@csrf
        @if ($article->exists) @method('PUT') @endif
        <x-field class="sm:col-span-2" label="Judul" name="title" :value="$article->title" required />
        <x-field label="Kategori" name="category" type="select" :value="$article->category" :options="array_combine(\App\Models\Ticket::CATEGORIES, \App\Models\Ticket::CATEGORIES)" />
        <x-field label="Ringkasan" name="summary" :value="$article->summary" required />
        <x-field class="sm:col-span-2" label="Isi" name="body" type="textarea" rows="12" :value="$article->body" hint="Pisahkan paragraf dengan baris kosong. Awali baris dengan '- ' untuk langkah-langkah." required />
        <div class="flex gap-2 sm:col-span-2"><button class="btn btn-primary">Terbitkan</button><a href="{{ route('admin.articles.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</x-layouts.app>
