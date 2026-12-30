<x-layout title="Kategori">
    <header class="page-header">
        <h1>Kategori</h1>
        <a class="button primary" href="{{ route('categories.create') }}">Tambah kategori</a>
    </header>
    <section class="panel data-panel" aria-label="Daftar kategori">
        @if ($categories->isEmpty())
            <p class="empty-state">Belum ada kategori di halaman ini. <a class="action" href="{{ route('categories.index') }}">Lihat daftar kategori</a></p>
        @else
            <div class="table-wrap" role="region" aria-label="Tabel dapat digulir mendatar" tabindex="0">
                <table>
                    <thead><tr><th scope="col">Kategori</th><th scope="col">Jumlah produk</th><th scope="col">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td><strong>{{ $category->name }}</strong><p class="muted category-description">{{ $category->description }}</p></td>
                                <td>{{ $category->products_count }}</td>
                                <td><div class="actions">
                                    <a class="action" href="{{ route('categories.edit', $category) }}" aria-label="Edit {{ $category->name }}">Edit</a>
                                    <x-delete-dialog :id="'category-'.$category->id" :action="route('categories.destroy', $category)" :name="$category->name" />
                                </div></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $categories->links('components.pagination') }}</div>
        @endif
    </section>
</x-layout>
