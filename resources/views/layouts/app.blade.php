<!DOCTYPE html>
<html>
<head>
    {{-- Mengimpor file CSS & JS utama yang dikompilasi oleh Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Judul halaman yang bisa ditimpa oleh view anak --}}
    <title>@yield('title', 'Dashboard')</title>
</head>
<body>

    {{-- Kontainer utama halaman --}}
    <div class="container">
        @yield('content')
    </div>

    {{-- Menampung script tambahan dari view anak --}}
    @stack('scripts')

</body>
</html>
