<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard | Aplikasi Sekolah')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <header class="gradient-bg text-white shadow-lg">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-school text-2xl"></i>
                    <div>
                        <h1 class="text-xl font-bold">SMP NEGERI 4 SAMARINDA</h1>
                        <p class="text-sm opacity-90">Sekolah Berwawasan Lingkungan</p>
                    </div>
                </div>
                <nav class="hidden md:block">
                    <ul class="flex space-x-6">
                        <li><a href="/" class="hover:text-blue-200 font-medium">Beranda</a></li>
                        <li><a href="{{ route('pages.profil') }}" class="hover:text-blue-200">Profil</a></li>
                        <li><a href="{{ route('pages.fasilitas') }}" class="hover:text-blue-200">Fasilitas</a></li>
                        <li><a href="{{ route('pages.prestasi') }}" class="hover:text-blue-200">Prestasi</a></li>
                        <li><a href="{{ route('pages.ppdb') }}" class="hover:text-blue-200">PPDB</a></li>
                        <li><a href="{{ route('pages.kontak') }}" class="hover:text-blue-200">Kontak</a></li>
                    </ul>
                </nav>
                <div class="flex items-center space-x-4">
                    @auth
                        <div class="flex items-center space-x-4">
                            <a href="{{ \App\Helpers\DashboardHelper::getDashboardRoute() }}" class="text-white font-medium hover:text-blue-200 transition flex items-center space-x-2">
                                <i class="fas fa-user-circle text-lg"></i>
                                <span>{{ auth()->user()->username }}</span>
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-700 transition">Logout</button>
                            </form>
                        </div>
                    @endauth
                    @guest
                        <a href="{{ route('login') }}" class="bg-white text-blue-700 px-4 py-2 rounded-lg font-medium hover:bg-blue-50 transition">Login</a>
                    @endguest
                    <button class="md:hidden text-xl">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Page content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-school text-2xl mr-2"></i>
                        <h3 class="text-xl font-bold">SMPN 4 Samarinda</h3>
                    </div>
                    <p class="text-gray-400">Sekolah berwawasan lingkungan yang berkomitmen mencetak generasi unggul dan berkarakter.</p>
                </div>

                <div>
                    <h4 class="text-lg font-bold mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-400 hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('pages.profil') }}" class="text-gray-400 hover:text-white transition">Profil Sekolah</a></li>
                        <li><a href="{{ route('pages.fasilitas') }}" class="text-gray-400 hover:text-white transition">Fasilitas</a></li>
                        <li><a href="{{ route('pages.prestasi') }}" class="text-gray-400 hover:text-white transition">Prestasi</a></li>
                        <li><a href="{{ route('pages.ppdb') }}" class="text-gray-400 hover:text-white transition">PPDB Online</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-bold mb-4">Informasi</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Kalender Akademik</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Jadwal Pelajaran</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Pengumuman</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Galeri Foto</a></li>
                        <li><a href="{{ route('pages.kontak') }}" class="text-gray-400 hover:text-white transition">Kontak</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-bold mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4 mb-4">
                        <a href="#" class="bg-blue-600 w-10 h-10 rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="bg-pink-600 w-10 h-10 rounded-full flex items-center justify-center hover:bg-pink-700 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="bg-blue-400 w-10 h-10 rounded-full flex items-center justify-center hover:bg-blue-500 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="bg-red-600 w-10 h-10 rounded-full flex items-center justify-center hover:bg-red-700 transition">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                    <p class="text-gray-400">Berlangganan newsletter kami untuk informasi terbaru</p>
                    <div class="mt-2 flex">
                        <input type="email" placeholder="Email Anda" class="bg-gray-700 text-white px-4 py-2 rounded-l-lg w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-r-lg hover:bg-blue-700 transition">Kirim</button>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 SMP Negeri 4 Samarinda. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Login/Register Modal (akan muncul saat tombol login/register ditekan) -->
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden" id="authModal">
        <div class="bg-white rounded-xl p-8 w-full max-w-md">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Masuk ke Akun</h3>
                <button id="closeModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2" for="username">Username</label>
                    <input type="text" id="username" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 mb-2" for="password">Password</label>
                    <input type="password" id="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition mb-4">Login</button>

                <div class="text-center">
                    <a href="#" class="text-blue-600 hover:text-blue-800">Lupa password?</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Script sederhana untuk modal login
        document.addEventListener('DOMContentLoaded', function() {
            // If you later want to open the modal from a dedicated button, give that button an ID
            // and add a click listener here. For now, the login link navigates to the login page.
            const authModal = document.getElementById('authModal');
            const closeModal = document.getElementById('closeModal');

            if (closeModal && authModal) {
                closeModal.addEventListener('click', function() {
                    authModal.classList.add('hidden');
                });

                // Tutup modal ketika klik di luar konten modal
                authModal.addEventListener('click', function(e) {
                    if (e.target === authModal) {
                        authModal.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>
