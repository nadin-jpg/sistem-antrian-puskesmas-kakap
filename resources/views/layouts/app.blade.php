<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @yield('head')
    <title>Antrean Puskesmas Kakap</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-emerald-50 text-slate-800 antialiased">
    <header class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white shadow">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4">
            <a href="{{ route('beranda') }}" class="text-xl font-bold">✚ Puskesmas Kakap</a>
            <a href="{{ route('layar') }}" class="rounded-full bg-white/15 px-4 py-2 text-sm hover:bg-white/25">Layar Antrean</a>
        </div>
    </header>
    <main class="mx-auto max-w-5xl px-4 py-8">@yield('content')</main>
</body>
</html>
