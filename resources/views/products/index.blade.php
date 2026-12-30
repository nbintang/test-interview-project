<x-layout title="Produk">
    <header class="page-header">
        <h1>Produk</h1>
        <a class="button primary" href="{{ route('products.create') }}">Tambah produk</a>
    </header>
    <form class="panel filters" method="GET" action="{{ route('products.index') }}">
        <div class="field">
            <label for="q">Nama atau SKU</label>
            <input id="q" name="q" type="search" maxlength="150" value="{{ $filters['q'] ?? '' }}">
            @error('q') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div class="field">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div class="actions">
            <button class="button secondary" type="submit">Cari</button>
            <a class="action" href="{{ route('products.index') }}">Reset</a>
        </div>
    </form>
    <section class="panel data-panel" aria-label="Daftar produk">
        @if ($products->isEmpty())
            <div class="empty-state">
                @if (filled($filters['q'] ?? null) || filled($filters['category_id'] ?? null) || $products->currentPage() > 1)
                    <p>Produk tidak ditemukan. <a class="action" href="{{ route('products.index') }}">Lihat semua produk</a></p>
                @else
                    <p>Belum ada produk. <a class="action" href="{{ route('products.create') }}">Tambah produk pertama</a></p>
                @endif
            </div>
        @else
            <div class="table-wrap" role="region" aria-label="Tabel dapat digulir mendatar" tabindex="0">
                <table>
                    <thead><tr><th scope="col">Produk</th><th scope="col">Kategori</th><th scope="col">Harga</th><th scope="col">Stok</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td><a class="action" href="{{ route('products.show', $product) }}">{{ $product->name }}</a><p class="sku">{{ $product->sku }}</p></td>
                                <td>{{ $product->category->name }}</td>
                                <td class="number">{{ $product->formattedPrice() }}</td>
                                <td class="number">{{ $product->stock }}</td>
                                <td><x-stock-status :stock="$product->stock" /></td>
                                <td><div class="actions">
                                    <a class="action" href="{{ route('products.edit', $product) }}" aria-label="Edit {{ $product->name }}">Edit</a>
                                    <x-delete-dialog :id="'product-'.$product->id" :action="route('products.destroy', $product)" :name="$product->name" />
                                </div></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $products->links('components.pagination') }}</div>
        @endif
    </section>
</x-layout>
