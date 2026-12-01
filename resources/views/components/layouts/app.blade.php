@props([
    'activeNav' => null,
    'title' => "Masjid Jami' Al-Muhajirin Cakung, Jakarta Timur",
])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,400;0,700;1,400;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-surface font-body-md text-on-surface antialiased">
    <x-site-header :active-nav="$activeNav" />

    {{-- Ganti 100vh dengan 100dvh agar tinggi layar penuh akurat di browser HP --}}
    <main class="w-full pt-20 bg-surface min-h-[calc(100dvh-5rem)]">
        {{ $slot }}
    </main>

    <x-site-footer />

    @stack('scripts')
</body>

</html>
