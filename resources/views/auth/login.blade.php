<x-layout title="Masuk">
    <section class="login-panel">
        <div class="login-intro">
            <p class="brand">Inventory<span>Admin</span></p>
            <h1>Kelola inventaris</h1>
        </div>
        <form class="form-stack" method="POST" action="{{ route('login.store') }}">
            @csrf
            <h2>Masuk sebagai admin</h2>
            <x-field name="email" label="Email" type="email" autocomplete="username" maxlength="255" required />
            <x-field name="password" label="Kata sandi" type="password" autocomplete="current-password" required />
            <button class="button primary" type="submit">Masuk</button>
        </form>
    </section>
</x-layout>
