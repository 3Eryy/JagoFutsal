<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FutsalKu - Booking Lapangan Futsal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .fade-in {
            animation: fadeIn 1s ease-in;
        }
    </style>
</head>

<body class="bg-white">
    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full top-0 z-50">
        <div class="container mx-auto">
            <div class="flex justify-between items-center">
                {{-- LOGO WEBSITE --}}
                <img src="{{ asset('image/jago-futsal-transparent.png') }}" alt="Logo" class="h-20">
                <div class="hidden md:flex space-x-8">
                    <a href="#beranda" class="text-gray-700 hover:text-blue-600 transition">Beranda</a>
                    <a href="#lapangan" class="text-gray-700 hover:text-blue-600 transition">Lapangan</a>
                    <a href="#fasilitas" class="text-gray-700 hover:text-blue-600 transition">Fasilitas</a>
                    <a href="#kontak" class="text-gray-700 hover:text-blue-600 transition">Kontak</a>
                </div>
                <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    <a href="/login">
                        Booking Sekarang
                    </a>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Auto Slide Banner -->
    <section id="beranda" class="pt-20">
        <div class="relative w-full h-[600px] overflow-hidden">
            <!-- Slides -->
            <div id="slider" class="relative w-full h-full">
                <div class="slide absolute w-full h-full">
                    <img src="https://images.unsplash.com/photo-1589487391730-58f20eb2c308?w=1600"
                        alt="Lapangan Futsal 1" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                        <div class="text-center text-white px-4">
                            <h1 class="text-5xl font-bold mb-4">Lapangan Futsal Premium</h1>
                            <p class="text-xl mb-8">Booking lapangan futsal favoritmu dengan mudah!</p>
                        </div>
                    </div>
                </div>
                <div class="slide absolute w-full h-full opacity-0">
                    <img src="https://images.unsplash.com/photo-1551958219-acbc608c6377?w=1600" alt="Lapangan Futsal 2"
                        class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                        <div class="text-center text-white px-4">
                            <h1 class="text-5xl font-bold mb-4">Fasilitas Lengkap</h1>
                            <p class="text-xl mb-8">Nikmati pengalaman bermain yang maksimal</p>
                        </div>
                    </div>
                </div>
                <div class="slide absolute w-full h-full opacity-0">
                    <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=1600"
                        alt="Lapangan Futsal 3" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                        <div class="text-center text-white px-4">
                            <h1 class="text-5xl font-bold mb-4">Harga Terjangkau</h1>
                            <p class="text-xl mb-8">Promo spesial setiap hari!</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Arrows -->
            <button id="prevBtn"
                class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-50 hover:bg-opacity-75 text-blue-600 p-3 rounded-full transition z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button id="nextBtn"
                class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-50 hover:bg-opacity-75 text-blue-600 p-3 rounded-full transition z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

            <!-- Indicators -->
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2 z-10">
                <button class="indicator w-3 h-3 rounded-full bg-white"></button>
                <button class="indicator w-3 h-3 rounded-full bg-white bg-opacity-50"></button>
                <button class="indicator w-3 h-3 rounded-full bg-white bg-opacity-50"></button>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold text-center text-gray-800 mb-12">Mengapa Pilih Kami?</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-lg shadow-lg text-center hover:shadow-xl transition">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Booking 24/7</h3>
                    <p class="text-gray-600">Sistem booking online yang dapat diakses kapan saja, dimana saja</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-lg text-center hover:shadow-xl transition">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Lapangan Berkualitas</h3>
                    <p class="text-gray-600">Rumput sintetis premium dengan standar internasional</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-lg text-center hover:shadow-xl transition">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Harga Bersahabat</h3>
                    <p class="text-gray-600">Harga kompetitif dengan berbagai paket menarik</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas Section -->
    <section id="fasilitas" class="py-20 bg-blue-600 text-white">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold text-center mb-12">Fasilitas Lengkap</h2>
            <div class="grid md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div
                        class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-semibold mb-2">Ruang Ganti</h4>
                    <p class="text-sm">Ruang ganti bersih dan nyaman</p>
                </div>
                <div class="text-center">
                    <div
                        class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-semibold mb-2">Kamar Mandi</h4>
                    <p class="text-sm">Toilet dan shower air hangat</p>
                </div>
                <div class="text-center">
                    <div
                        class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold mb-2">Kantin</h4>
                    <p class="text-sm">Tersedia makanan dan minuman</p>
                </div>
                <div class="text-center">
                    <div
                        class="bg-white bg-opacity-20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-semibold mb-2">Parkir Luas</h4>
                    <p class="text-sm">Area parkir yang aman</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Siap Bermain?</h2>
            <p class="text-xl text-gray-600 mb-8">Booking lapangan futsal favoritmu sekarang juga!</p>
            <button class="bg-blue-600 text-white px-8 py-3 rounded-lg text-lg hover:bg-blue-700 transition">
                <a href="/login">
                    Booking Sekarang
                </a>
            </button>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak" class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">JAGOFUTSAL</h3>
                    <p class="text-gray-400">Platform booking lapangan futsal terpercaya di Indonesia</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <p class="text-gray-400">Email: jagofutsal@gmail.com</p>
                    <p class="text-gray-400">Telp: 085645085966</p>
                    <p class="text-gray-400">Alamat: Jl. Sumber gareng, Sukorejo, Pasuruan</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Jam Operasional</h4>
                    <p class="text-gray-400">Senin - Jumat: 06:00 - 23:00</p>
                    <p class="text-gray-400">Sabtu - Minggu: 06:00 - 24:00</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 JAGOFUTSAL. Sewa lapangan dan jadi juara.</p>
            </div>
        </div>
    </footer>

    <script>
        // Auto Slider
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const indicators = document.querySelectorAll('.indicator');
        const totalSlides = slides.length;
        let autoSlideInterval;

        function showSlide(n) {
            slides.forEach(slide => {
                slide.style.opacity = '0';
            });
            indicators.forEach(indicator => {
                indicator.classList.remove('bg-white');
                indicator.classList.add('bg-white', 'bg-opacity-50');
            });

            currentSlide = (n + totalSlides) % totalSlides;
            slides[currentSlide].style.opacity = '1';
            indicators[currentSlide].classList.remove('bg-opacity-50');
            indicators[currentSlide].classList.add('bg-white');
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        function startAutoSlide() {
            autoSlideInterval = setInterval(nextSlide, 5000);
        }

        function stopAutoSlide() {
            clearInterval(autoSlideInterval);
        }

        // Navigation buttons
        document.getElementById('nextBtn').addEventListener('click', () => {
            stopAutoSlide();
            nextSlide();
            startAutoSlide();
        });

        document.getElementById('prevBtn').addEventListener('click', () => {
            stopAutoSlide();
            prevSlide();
            startAutoSlide();
        });

        // Indicator buttons
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                stopAutoSlide();
                showSlide(index);
                startAutoSlide();
            });
        });

        // Start auto slide on page load
        startAutoSlide();

        // Smooth scroll for navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>
