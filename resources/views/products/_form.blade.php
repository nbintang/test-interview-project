@if ($categories->isEmpty())
    <p class="notice">Buat kategori sebelum menambah produk. <a class="action" href="{{ route('categories.create') }}">Tambah kategori</a></p>
@else
    <form class="panel form-stack" method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        <div class="field">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required @error('category_id') aria-invalid="true" aria-describedby="category-error" @enderror>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="error" id="category-error">{{ $message }}</p> @enderror
        </div>
        <x-field name="name" label="Nama produk" :value="$product->name" maxlength="150" required />
        <x-field name="sku" label="SKU" :value="$product->sku" maxlength="50" required />
        <div class="form-columns">
            <x-field name="price" label="Harga (Rp)" :value="$product->price" inputmode="numeric" pattern="[0-9]+" maxlength="12" required />
            <x-field name="stock" label="Stok" :value="$product->stock" inputmode="numeric" pattern="[0-9]+" maxlength="10" required />
        </div>
        <x-field name="description" label="Deskripsi (opsional)" type="textarea" :value="$product->description" maxlength="2000" />
        <div class="actions">
            <button class="button primary" type="submit">Simpan produk</button>
            <a class="action" href="{{ $product->exists ? route('products.show', $product) : route('products.index') }}">Batal</a>
        </div>
    </form>
@endif
