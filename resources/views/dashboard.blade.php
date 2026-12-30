<x-layout title="Dashboard">
    <header class="page-header"><h1>Dashboard</h1></header>
    <dl class="metrics">
        <div><dt>Produk</dt><dd>{{ $productCount }}</dd></div>
        <div><dt>Kategori</dt><dd>{{ $categoryCount }}</dd></div>
        <div><dt>Unit stok</dt><dd>{{ $stockTotal }}</dd></div>
    </dl>
    <section class="panel">
        <header class="section-header">
            <h2>Produk terbaru</h2>
            <a class="action" href="{{ route('products.index') }}">Lihat semua produk</a>
        </header>
        <ul class="recent">
            @forelse ($recentProducts as $product)
                <li>
                    <div>
                        <a class="action" href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                        <p class="muted">{{ $product->sku }} · {{ $product->category->name }}</p>
                    </div>
                    <x-stock-status :stock="$product->stock" />
                </li>
            @empty
                <li><p>Belum ada produk. <a class="action" href="{{ route('products.create') }}">Tambah produk</a></p></li>
            @endforelse
        </ul>
    </section>
</x-layout>
