@extends('layouts.NavbarFooter')

@section('title', 'Dashboard | Aplikasi Sekolah')

@section('content')
<!-- Hero Section -->
<section class="relative bg-cover bg-center text-white py-16" style="background-image: url('/img/img_5234-AMqn9OwqERi8xjze.webp');">
    {{-- overlay --}}
    <div class="absolute inset-0" style="background-color: rgba(3, 105, 161, 0.45); backdrop-filter: blur(2px);"></div>
    <div class="relative container mx-auto px-4 text-center z-10">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Selamat Datang di Portal Sekolah</h1>
        <p class="text-xl mb-8 max-w-2xl mx-auto">SMP Negeri 4 Samarinda - Membentuk generasi berakhlak, berilmu, dan berkarakter dengan berlandaskan nilai-nilai Pancasila</p>
        <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="{{ route('pages.ppdb') }}" class="bg-white text-blue-700 px-6 py-3 rounded-lg font-bold hover:bg-blue-50 transition">Info PPDB 2024</a>
            <a href="{{ route('pages.prestasi') }}" class="bg-transparent border-2 border-white text-white px-6 py-3 rounded-lg font-bold hover:bg-white hover:text-blue-700 transition">Lihat Prestasi</a>
        </div>
    </div>
</section>

<!-- Visi Misi Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Visi & Misi Sekolah</h2>
            <div class="w-20 h-1 bg-blue-600 mx-auto"></div>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-blue-50 p-8 rounded-xl card-hover">
                <div class="flex items-center mb-6">
                    <div class="bg-blue-600 text-white p-3 rounded-full mr-4">
                        <i class="fas fa-bullseye text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-blue-800">Visi</h3>
                </div>
                <p class="text-gray-700 text-lg">"Menjadi sekolah unggulan yang mencetak generasi muslim berakhlak mulia, berilmu pengetahuan, dan berkarakter kuat dengan berlandaskan nilai-nilai Pancasila."</p>
            </div>

            <div class="bg-green-50 p-8 rounded-xl card-hover">
                <div class="flex items-center mb-6">
                    <div class="bg-green-600 text-white p-3 rounded-full mr-4">
                        <i class="fas fa-tasks text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-green-800">Misi</h3>
                </div>
                <ul class="text-gray-700 space-y-3">
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-600 mt-1 mr-2"></i>
                        <span>Menanamkan akhlak mulia dengan mengamalkan nilai-nilai Islam</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-600 mt-1 mr-2"></i>
                        <span>Mengembangkan ilmu pengetahuan dan keterampilan melalui pembelajaran aktif dan kreatif</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-600 mt-1 mr-2"></i>
                        <span>Membentuk karakter yang mencakup disiplin, tanggung jawab, dan kepedulian sosial</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-600 mt-1 mr-2"></i>
                        <span>Mendorong sikap toleransi dan persatuan dalam keberagaman</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Fasilitas Section -->
<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Fasilitas Sekolah</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Kami menyediakan berbagai fasilitas modern untuk mendukung proses belajar mengajar yang optimal</p>
            <div class="w-20 h-1 bg-blue-600 mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover">
                <div class="h-40 bg-blue-600 flex items-center justify-center">
                    <i class="fas fa-flask text-white text-5xl"></i>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Laboratorium IPA</h3>
                    <p class="text-gray-600">Laboratorium sains lengkap untuk praktikum fisika, kimia, dan biologi.</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover">
                <div class="h-40 bg-green-600 flex items-center justify-center">
                    <i class="fas fa-laptop-code text-white text-5xl"></i>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Lab Komputer</h3>
                    <p class="text-gray-600">Laboratorium komputer dengan spesifikasi terbaru untuk pembelajaran TI.</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover">
                <div class="h-40 bg-purple-600 flex items-center justify-center">
                    <i class="fas fa-book text-white text-5xl"></i>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Perpustakaan</h3>
                    <p class="text-gray-600">Koleksi buku lengkap dengan ruang baca yang nyaman dan area digital.</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover">
                <div class="h-40 bg-red-600 flex items-center justify-center">
                    <i class="fas fa-basketball-ball text-white text-5xl"></i>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Lapangan Olahraga</h3>
                    <p class="text-gray-600">Lapangan serbaguna untuk basket, futsal, voli, dan kegiatan olahraga lainnya.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Prestasi Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Prestasi Sekolah</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Berbagai penghargaan dan prestasi yang telah diraih oleh siswa-siswi kami</p>
            <div class="w-20 h-1 bg-blue-600 mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-white rounded-xl p-6 shadow-lg card-hover">
                <div class="flex items-center mb-4">
                    <i class="fas fa-trophy text-2xl mr-3"></i>
                    <h3 class="text-xl font-bold">Juara 1 OSN Matematika</h3>
                </div>
                <p class="mb-4">Tim Olimpiade Sains Nasional bidang Matematika berhasil meraih juara 1 tingkat provinsi.</p>
                <span class="bg-white text-yellow-600 px-3 py-1 rounded-full text-sm font-bold">2023</span>
            </div>

            <div class="bg-gradient-to-r from-blue-400 to-blue-500 text-white rounded-xl p-6 shadow-lg card-hover">
                <div class="flex items-center mb-4">
                    <i class="fas fa-medal text-2xl mr-3"></i>
                    <h3 class="text-xl font-bold">Juara 2 Basket Putra</h3>
                </div>
                <p class="mb-4">Tim basket putra berhasil meraih juara 2 dalam kejuaraan antar sekolah se-Kota Samarinda.</p>
                <span class="bg-white text-blue-600 px-3 py-1 rounded-full text-sm font-bold">2023</span>
            </div>

            <div class="bg-gradient-to-r from-green-400 to-green-500 text-white rounded-xl p-6 shadow-lg card-hover">
                <div class="flex items-center mb-4">
                    <i class="fas fa-award text-2xl mr-3"></i>
                    <h3 class="text-xl font-bold">Sekolah Adiwiyata</h3>
                </div>
                <p class="mb-4">Penghargaan Adiwiyata tingkat nasional atas komitmen dalam pengelolaan lingkungan sekolah.</p>
                <span class="bg-white text-green-600 px-3 py-1 rounded-full text-sm font-bold">2022</span>
            </div>
        </div>
    </div>
</section>

<!-- Pengumuman Section -->
<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Pengumuman Terbaru</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Informasi terkini seputar kegiatan dan agenda sekolah</p>
            <div class="w-20 h-1 bg-blue-600 mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-bold text-gray-800">Pendaftaran PPDB 2024</h3>
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-bold">Baru</span>
                    </div>
                    <p class="text-gray-600 mb-4">Pendaftaran Peserta Didik Baru tahun ajaran 2024/2025 telah dibuka. Segera daftarkan putra/putri Anda.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 text-sm"><i class="far fa-calendar mr-1"></i> 15 Jan - 30 Mar 2024</span>
                        <a href="#" class="text-blue-600 font-medium hover:text-blue-800">Selengkapnya →</a>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-bold text-gray-800">Ujian Semester Genap</h3>
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-bold">Penting</span>
                    </div>
                    <p class="text-gray-600 mb-4">Jadwal ujian semester genap tahun ajaran 2023/2024 akan dilaksanakan pada tanggal 20-25 Mei 2024.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 text-sm"><i class="far fa-calendar mr-1"></i> 20 - 25 Mei 2024</span>
                        <a href="#" class="text-blue-600 font-medium hover:text-blue-800">Selengkapnya →</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-8">
            <a href="#" class="inline-flex items-center text-blue-700 font-bold hover:text-blue-900">
                Lihat Semua Pengumuman
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Kontak Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Kontak Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Hubungi kami untuk informasi lebih lanjut</p>
            <div class="w-20 h-1 bg-blue-600 mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <div class="text-center p-6 bg-blue-50 rounded-xl card-hover">
                <div class="bg-blue-600 text-white p-4 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-map-marker-alt text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Alamat</h3>
                <p class="text-gray-600">Jl. Pendidikan No. 123, Samarinda, Kalimantan Timur</p>
            </div>

            <div class="text-center p-6 bg-green-50 rounded-xl card-hover">
                <div class="bg-green-600 text-white p-4 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-phone text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Telepon</h3>
                <p class="text-gray-600">(0541) 1234567</p>
                <p class="text-gray-600">(0541) 7654321</p>
            </div>

            <div class="text-center p-6 bg-purple-50 rounded-xl card-hover">
                <div class="bg-purple-600 text-white p-4 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-envelope text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Email</h3>
                <p class="text-gray-600">info@smpn4samarinda.sch.id</p>
                <p class="text-gray-600">ppdb@smpn4samarinda.sch.id</p>
            </div>
        </div>
    </div>
</section>
@endsection
