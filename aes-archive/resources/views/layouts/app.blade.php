<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased">
    @auth
        <header class="border-b border-zinc-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4">
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-teal-800">Aes-archive</a>
                <nav class="flex flex-wrap items-center gap-2 text-sm font-semibold">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}" href="{{ route('dashboard') }}">لوحة التحكم</a>
                    <a class="nav-link {{ request()->routeIs('projects.*') ? 'nav-link-active' : '' }}" href="{{ route('projects.index') }}">بيانات المشاريع</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-md bg-zinc-900 px-4 py-2 text-white transition hover:bg-zinc-700">خروج</button>
                    </form>
                </nav>
            </div>
        </header>
    @endauth

    <main class="mx-auto max-w-7xl px-4 py-8">
        @if (session('status'))
            <div class="js-flash mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-900">
                <p class="font-bold">يرجى مراجعة البيانات التالية:</p>
                <ul class="mt-2 list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
