<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-200 flex justify-center items-center min-h-screen font-sans">
    <!-- Logo pojok kiri atas -->
    <div class="absolute top-10 left-10">
        <img src="{{ asset('image/jago-futsal-transparent.png') }}" alt="Logo" class="h-20">
    </div>

    <div class="bg-white p-8 sm:p-12 rounded-xl shadow-2xl w-full max-w-sm">
        <h2 class="text-3xl font-bold mb-8 text-center text-blue-500">Sign Up</h2>

        <form method="POST" action="/register">
            @csrf

            @if(session('error'))
                <div class="text-red-600 bg-red-100 p-3 rounded-lg mb-4">{{ session('error') }}</div>
            @endif

            <div class="mb-2">
                <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                <div class="relative">
                    <input type="email" id="email" name="email" placeholder="Masukkan email anda"
                        class="w-full p-3 border border-gray-300 rounded-lg pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-9 11v-4m-7-5h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="mb-2">
                <label for="name" class="block text-gray-700 font-semibold mb-2">Nama</label>
                <div class="relative">
                    <input type="text" id="name" name="name" placeholder="Masukkan nama anda"
                        class="w-full p-3 border border-gray-300 rounded-lg pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
            </div>

            <div class="mb-2">
                <label for="phone" class="block text-gray-700 font-semibold mb-2">Nomor HP</label>
                <div class="relative">
                    <input type="text" id="phone" name="phone" placeholder="Masukkan nomor handphone"
                        class="w-full p-3 border border-gray-300 rounded-lg pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
            </div>

            <div class="mb-5">
                <label for="password" class="block text-gray-700 font-semibold mb-2">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" placeholder="Masukkan password akun anda"
                        class="w-full p-3 border border-gray-300 rounded-lg pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer text-gray-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.082-2.883m-1.39-3.04a1 1 0 01.127-1.127l1.414-1.414A1 1 0 017.07 4.586l1.414 1.414a1 1 0 01.127 1.127l-1.414 1.414m-1.414 1.414l1.414 1.414m-1.414 1.414l1.414 1.414m1.414 1.414l1.414 1.414M12 9a3 3 0 100 6 3 3 0 000-6z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition duration-300 shadow-md">
                Register
            </button>

            <p class="text-center mt-4 text-sm">
                Sudah punya akun? 
                <a href="/login" class="text-blue-600 font-semibold hover:underline">Login</a>
            </p>
        </form>
    </div>

</body>
</html>
