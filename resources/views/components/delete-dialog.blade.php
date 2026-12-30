@props(['id', 'action', 'name'])
<form method="POST" action="{{ $action }}" data-delete-form>
    @csrf
    @method('DELETE')
    <button class="action danger" type="button" data-open-delete aria-label="Hapus {{ $name }}">Hapus</button>
    <dialog aria-labelledby="{{ $id }}-title">
        <h2 id="{{ $id }}-title">Hapus {{ $name }}?</h2>
        <div class="actions">
            <button class="button secondary" type="button" data-cancel-delete autofocus>Batal</button>
            <button class="button destructive" type="submit" data-confirm-delete>Ya, hapus</button>
        </div>
    </dialog>
</form>
