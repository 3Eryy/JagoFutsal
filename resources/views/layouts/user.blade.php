<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User</title>
    <script src="//unpkg.com/alpinejs" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <x-user.sidebar>
        <x-user.topbar />
        <!-- Tempat halaman menampilkan konten -->
        @yield('content')
    </x-user.sidebar>
</body>
</html>
