<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Email</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-lg p-8 max-w-md w-full">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="mx-auto w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Verifikasi Email Anda</h2>
        </div>

        <!-- Content -->
        <div class="mb-6">
            <p class="text-gray-600 text-center">
                Kami telah mengirim link verifikasi ke email Anda.
                Silakan cek email sekarang untuk menyelesaikan proses verifikasi.
            </p>
        </div>

        <!-- Success Message -->
        @if (session('message'))
            <div class="mb-6 p-3 bg-green-100 text-green-700 rounded-lg text-center">
                {{ session('message') }}
            </div>
        @endif

        <!-- Resend Form -->
        <form method="POST" action="{{ route('verification.send') }}" class="text-center">
            @csrf
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <!-- Additional Info -->
        <div class="mt-6 text-center text-sm text-gray-500">
            <p>Jika Anda tidak menerima email, periksa folder spam atau hubungi dukungan.</p>
        </div>
    </div>
</body>
</html>