<x-layout :title="$product->name">
    <a class="action back-link" href="{{ route('products.index') }}">← Semua produk</a>
    <header class="page-header">
        <div><p class="sku">{{ $product->sku }}</p><h1>{{ $product->name }}</h1></div>
        <a class="button secondary" href="{{ route('products.edit', $product) }}">Edit produk</a>
    </header>
    <section class="panel form-stack">
        <dl class="product-facts">
            <div><dt>Kategori</dt><dd>{{ $product->category->name }}</dd></div>
            <div><dt>Harga</dt><dd>{{ $product->formattedPrice() }}</dd></div>
            <div><dt>Stok</dt><dd>{{ $product->stock }} unit <x-stock-status :stock="$product->stock" /></dd></div>
        </dl>
        <div>
            <h2>Deskripsi</h2>
            <p class="description">{{ $product->description ?? 'Belum ada deskripsi.' }}</p>
        </div>
        <x-delete-dialog :id="'product-'.$product->id" :action="route('products.destroy', $product)" :name="$product->name" />
    </section>
</x-layout>
