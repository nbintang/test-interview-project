@props(['title'])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Inventory Admin</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ auth()->check() ? 'admin-shell' : 'guest-shell' }}">
    <a href="#main" class="sr-only focus:not-sr-only">Lewati ke konten</a>
    @auth
        <aside class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">Inventory<span>Admin</span></a>
            <nav class="nav" aria-label="Navigasi utama">
                @foreach (['dashboard' => ['Dashboard', 'dashboard'], 'products.index' => ['Produk', 'products.*'], 'categories.index' => ['Kategori', 'categories.*']] as $routeName => [$label, $pattern])
                    <a href="{{ route($routeName) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="logout">
                @csrf
                <button class="action" type="submit">Keluar</button>
            </form>
        </aside>
    @endauth
    <main id="main" class="workspace">
        @if (session('success'))
            <p class="notice" role="status">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p class="notice notice-error" role="alert">{{ session('error') }}</p>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
