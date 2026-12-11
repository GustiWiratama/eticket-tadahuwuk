<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Tadah Uwuk')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<x-wa-float />
<!-- Saya menambahkan flex flex-col min-h-screen agar footer bisa menempel di bawah jika konten pendek -->
<body class="bg-stone-50 text-stone-800 antialiased flex flex-col min-h-screen">

    <!-- 1. PANGGIL HEADER DI SINI -->
    <x-header />

    <!-- 2. KONTEN HALAMAN (Home, Tiket, dll) -->
    <!-- flex-grow agar mendorong footer ke paling bawah -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- 3. PANGGIL FOOTER DI SINI (Jika sudah kamu buat) -->
    <!-- Hapus tanda komentar di bawah jika file components/footer.blade.php sudah ada -->
    {{-- <x-footer /> --}}

</body>
</html>