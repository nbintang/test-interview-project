<form class="panel form-stack" method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">
    @csrf
    @if ($category->exists) @method('PUT') @endif
    <x-field name="name" label="Nama kategori" :value="$category->name" maxlength="100" required />
    <x-field name="description" label="Deskripsi (opsional)" type="textarea" :value="$category->description" maxlength="1000" />
    <div class="actions">
        <button class="button primary" type="submit">Simpan kategori</button>
        <a class="action" href="{{ route('categories.index') }}">Batal</a>
    </div>
</form>
