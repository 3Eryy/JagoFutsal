<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin</title>
    <script src="//unpkg.com/alpinejs" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <x-admin.sidebar>
        <x-admin.topbar />
        <!-- Tempat halaman menampilkan konten -->
        @yield('content')

        @stack('scripts')

    </x-admin.sidebar>

</body>
</html>
