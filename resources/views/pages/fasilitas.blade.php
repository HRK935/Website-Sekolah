@extends('layouts.NavbarFooter')

@section('content')
<div class="container mx-auto px-4 py-12">
    <!-- Header -->
    <div class="mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Fasilitas Sekolah</h1>
        <div class="w-12 h-1 bg-green-600 rounded"></div>
    </div>

    <!-- Ruang Kelas -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Ruang Kelas</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white border border-gray-200 rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="bg-blue-100 h-40 flex items-center justify-center">
                    <i class="fas fa-chalkboard text-4xl text-blue-600"></i>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-gray-800 mb-2">40 Ruang Kelas</h3>
                    <p class="text-sm text-gray-600">Dilengkapi dengan AC, proyektor, dan papan interaktif modern</p>
                </div>
            </div>
            <div class="bg-white border border-gray-200 rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="bg-purple-100 h-40 flex items-center justify-center">
                    <i class="fas fa-microscope text-4xl text-purple-600"></i>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-gray-800 mb-2">Laboratorium Sains</h3>
                    <p class="text-sm text-gray-600">Lab Biologi, Kimia, dan Fisika dengan peralatan lengkap</p>
                </div>
            </div>
            <div class="bg-white border border-gray-200 rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="bg-green-100 h-40 flex items-center justify-center">
                    <i class="fas fa-computer text-4xl text-green-600"></i>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-gray-800 mb-2">Laboratorium Komputer</h3>
                    <p class="text-sm text-gray-600">50+ Unit komputer dengan software terbaru</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Perpustakaan -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Perpustakaan</h2>
        <div class="bg-orange-50 border-l-4 border-orange-600 p-6 rounded">
            <div class="flex items-start mb-4">
                <i class="fas fa-book text-3xl text-orange-600 mr-4 mt-1"></i>
                <div>
                    <h3 class="font-bold text-gray-800 mb-2">Perpustakaan Digital dan Fisik</h3>
                    <p class="text-gray-700 mb-3">
                        Perpustakaan kami menyediakan koleksi lengkap dengan lebih dari 10.000 judul buku, media digital, dan akses ke database penelitian internasional. Ruang baca yang nyaman dengan WiFi gratis dan area diskusi kelompok.
                    </p>
                    <ul class="text-gray-700 space-y-1">
                        <li><i class="fas fa-check text-orange-600 mr-2"></i> Ruang Baca Nyaman</li>
                        <li><i class="fas fa-check text-orange-600 mr-2"></i> Sistem Katalog Digital</li>
                        <li><i class="fas fa-check text-orange-600 mr-2"></i> E-Books dan Jurnal Online</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Olahraga dan Seni -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Olahraga & Seni</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-red-50 border border-red-200 p-6 rounded-lg">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-futbol text-red-600 mr-3"></i> Fasilitas Olahraga
                </h3>
                <ul class="space-y-2 text-gray-700">
                    <li><i class="fas fa-check text-red-600 mr-2"></i> Lapangan Sepak Bola Standar FIFA</li>
                    <li><i class="fas fa-check text-red-600 mr-2"></i> Lapangan Bola Voli Indoor</li>
                    <li><i class="fas fa-check text-red-600 mr-2"></i> Lapangan Basket Indoor</li>
                    <li><i class="fas fa-check text-red-600 mr-2"></i> Kolam Renang 25m</li>
                    <li><i class="fas fa-check text-red-600 mr-2"></i> Gym dan Fitness Center</li>
                </ul>
            </div>
            <div class="bg-pink-50 border border-pink-200 p-6 rounded-lg">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-palette text-pink-600 mr-3"></i> Fasilitas Seni
                </h3>
                <ul class="space-y-2 text-gray-700">
                    <li><i class="fas fa-check text-pink-600 mr-2"></i> Studio Musik Profesional</li>
                    <li><i class="fas fa-check text-pink-600 mr-2"></i> Ruang Seni Rupa & Keramik</li>
                    <li><i class="fas fa-check text-pink-600 mr-2"></i> Teater dan Auditorium 500 Kursi</li>
                    <li><i class="fas fa-check text-pink-600 mr-2"></i> Studio Tari dan Aerobik</li>
                    <li><i class="fas fa-check text-pink-600 mr-2"></i> Galeri Seni Siswa</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Kantin dan Asrama -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Fasilitas Pendukung</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-yellow-50 border border-yellow-200 p-6 rounded-lg">
                <i class="fas fa-utensils text-3xl text-yellow-600 mb-3"></i>
                <h3 class="font-bold text-gray-800 mb-2">Kantin Sehat</h3>
                <p class="text-sm text-gray-700">Kantin modern dengan menu bergizi dan higienis, serta area istirahat yang nyaman</p>
            </div>
            <div class="bg-indigo-50 border border-indigo-200 p-6 rounded-lg">
                <i class="fas fa-bed text-3xl text-indigo-600 mb-3"></i>
                <h3 class="font-bold text-gray-800 mb-2">Asrama Siswa</h3>
                <p class="text-sm text-gray-700">Asrama nyaman dengan fasilitas AC, WiFi, dan ruang belajar bersama</p>
            </div>
            <div class="bg-teal-50 border border-teal-200 p-6 rounded-lg">
                <i class="fas fa-briefcase-medical text-3xl text-teal-600 mb-3"></i>
                <h3 class="font-bold text-gray-800 mb-2">Klinik Kesehatan</h3>
                <p class="text-sm text-gray-700">Layanan kesehatan 24 jam dengan dokter dan perawat profesional</p>
            </div>
        </div>
    </div>

    <!-- Teknologi -->
    <div class="bg-blue-50 border-l-4 border-blue-600 p-6 rounded">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-wifi text-blue-600 mr-3"></i> Infrastruktur Teknologi
        </h2>
        <div class="grid md:grid-cols-2 gap-4 text-gray-700">
            <div><i class="fas fa-check text-blue-600 mr-2"></i> WiFi 5G Coverage di Seluruh Kampus</div>
            <div><i class="fas fa-check text-blue-600 mr-2"></i> CCTV Keamanan 24 Jam</div>
            <div><i class="fas fa-check text-blue-600 mr-2"></i> Sistem Pembelajaran Online Terintegrasi</div>
            <div><i class="fas fa-check text-blue-600 mr-2"></i> Smart Classroom dengan IoT</div>
        </div>
    </div>
</div>
@endsection
