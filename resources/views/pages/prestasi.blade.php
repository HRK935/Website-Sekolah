@extends('layouts.NavbarFooter')

@section('content')
<div class="container mx-auto px-4 py-12">
    <!-- Header -->
    <div class="mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Prestasi Siswa</h1>
        <div class="w-12 h-1 bg-yellow-500 rounded"></div>
    </div>

    <!-- Pencapaian Akademik -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Pencapaian Akademik</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-lg shadow">
                <i class="fas fa-trophy text-3xl mb-3"></i>
                <h3 class="text-xl font-bold mb-2">Ujian Nasional</h3>
                <p class="text-lg mb-2">Rata-rata Nilai: <span class="font-bold">8.5</span></p>
                <p class="text-sm opacity-90">Tertinggi di Provinsi 3 tahun berturut-turut</p>
            </div>
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-lg shadow">
                <i class="fas fa-medal text-3xl mb-3"></i>
                <h3 class="text-xl font-bold mb-2">Lomba Akademik</h3>
                <p class="text-lg mb-2">Jumlah Penghargaan: <span class="font-bold">150+</span></p>
                <p class="text-sm opacity-90">Tingkat Nasional dan Internasional</p>
            </div>
        </div>
    </div>

    <!-- Prestasi Olahraga -->
    <!-- Galeri Akademik -->
    <div class="mt-6 mb-12">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Galeri Seni & Budaya</h3>
        <div class="grid md:grid-cols-3 gap-4">
            @php
                $prestasiSeni = \App\Models\Prestation::where('kategori', 'Seni & Budaya')->get();
            @endphp
            @forelse($prestasiSeni as $prestasi)
                <div class="overflow-hidden rounded-lg shadow">
                    @if($prestasi->gambar && file_exists(public_path('storage/' . $prestasi->gambar)))
                        <img src="{{ '/storage/' . $prestasi->gambar }}" alt="{{ $prestasi->judul }}" class="w-full h-44 object-cover">
                    @else
                        <div class="w-full h-44 bg-gray-300 flex items-center justify-center">
                            <i class="fas fa-image text-gray-400 text-4xl"></i>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-gray-600 col-span-3">Belum ada gambar seni & budaya</p>
            @endforelse
        </div>
    </div>
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Prestasi Olahraga</h2>
        <div class="space-y-4">
            <div class="bg-white border-l-4 border-red-500 shadow p-4 hover:shadow-lg transition">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-gray-800">Juara Sepak Bola Nasional</h3>
                        <p class="text-sm text-gray-600">Piala Indonesia U-17 2023</p>
                    </div>
                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">Juara</span>
                </div>
            </div>
            <div class="bg-white border-l-4 border-blue-500 shadow p-4 hover:shadow-lg transition">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-gray-800">Medali Emas Renang Nasional</h3>
                        <p class="text-sm text-gray-600">PON Regional 2023 - 4 Ganda</p>
                    </div>
                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">Medali</span>
                </div>
            </div>
            <div class="bg-white border-l-4 border-green-500 shadow p-4 hover:shadow-lg transition">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-gray-800">Juara Bola Voli Putri</h3>
                        <p class="text-sm text-gray-600">Turnamen Antar Sekolah Se-Jatim 2023</p>
                    </div>
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">Juara</span>
                </div>
            </div>
            <div class="bg-white border-l-4 border-purple-500 shadow p-4 hover:shadow-lg transition">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-gray-800">Runner-up Basket Putra</h3>
                        <p class="text-sm text-gray-600">Kompetisi Basket Se-Asia Tenggara 2023</p>
                    </div>
                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">Perak</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Prestasi Seni & Budaya -->
    <!-- Galeri Olahraga -->
    <div class="mt-6 mb-12">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Galeri Olahraga</h3>
        <div class="grid md:grid-cols-4 gap-4">
            @php
                $prestasiOlahraga = \App\Models\Prestation::where('kategori', 'Olahraga')->get();
            @endphp
            @forelse($prestasiOlahraga as $prestasi)
                <div class="overflow-hidden rounded-lg shadow">
                    @if($prestasi->gambar && file_exists(public_path('storage/' . $prestasi->gambar)))
                        <img src="{{ '/storage/' . $prestasi->gambar }}" alt="{{ $prestasi->judul }}" class="w-full h-[500px] object-cover">
                    @else
                        <div class="w-full h-[500px] bg-gray-300 flex items-center justify-center">
                            <i class="fas fa-image text-gray-400 text-4xl"></i>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-gray-600 col-span-4">Belum ada gambar olahraga</p>
            @endforelse
        </div>
    </div>


    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Prestasi Seni & Budaya</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-pink-50 border border-pink-200 p-6 rounded-lg">
                <h3 class="font-bold text-gray-800 mb-4">
                    <i class="fas fa-music text-pink-600 mr-2"></i> Musik & Paduan Suara
                </h3>
                <ul class="space-y-2 text-gray-700 text-sm">
                    <li><i class="fas fa-star text-yellow-500 mr-2"></i> Juara Lomba Paduan Suara Nasional 2023</li>
                    <li><i class="fas fa-star text-yellow-500 mr-2"></i> Juara Persamaan Band Antar Sekolah 2023</li>
                    <li><i class="fas fa-star text-yellow-500 mr-2"></i> Penampilan di Festival Musik Internasional</li>
                </ul>
            </div>
            <div class="bg-indigo-50 border border-indigo-200 p-6 rounded-lg">
                <h3 class="font-bold text-gray-800 mb-4">
                    <i class="fas fa-theater-masks text-indigo-600 mr-2"></i> Teater & Tari
                </h3>
                <ul class="space-y-2 text-gray-700 text-sm">
                    <li><i class="fas fa-star text-yellow-500 mr-2"></i> Juara Lomba Drama Nasional 2023</li>
                    <li><i class="fas fa-star text-yellow-500 mr-2"></i> Medali Emas Tari Tradisional</li>
                    <li><i class="fas fa-star text-yellow-500 mr-2"></i> Penampilan di Festival Seni International</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Prestasi Sains -->
    <!-- Galeri Seni & Budaya -->
    
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Prestasi Sains & Teknologi</h2>
        <div class="bg-green-50 border-l-4 border-green-600 p-6 rounded">
            <div class="space-y-3">
                <div class="flex items-start">
                    <i class="fas fa-rocket text-green-600 text-xl mr-4 mt-1"></i>
                    <div>
                        <h4 class="font-bold text-gray-800">Juara Robotics National Competition 2023</h4>
                        <p class="text-sm text-gray-600">Kategori Senior - Innovative Design</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-microscope text-green-600 text-xl mr-4 mt-1"></i>
                    <div>
                        <h4 class="font-bold text-gray-800">Medali Silver Science Olympiad Internasional</h4>
                        <p class="text-sm text-gray-600">Physics - Bangkok 2023</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-code text-green-600 text-xl mr-4 mt-1"></i>
                    <div>
                        <h4 class="font-bold text-gray-800">Juara Coding Challenge Regional</h4>
                        <p class="text-sm text-gray-600">500+ Peserta dari 50 Sekolah</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-flask text-green-600 text-xl mr-4 mt-1"></i>
                    <div>
                        <h4 class="font-bold text-gray-800">Penghargaan Inovasi Produk Ramah Lingkungan</h4>
                        <p class="text-sm text-gray-600">Ajang Siswa Berprestasi Nasional 2023</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6">Rangkuman Prestasi 2023</h2>
        <div class="grid md:grid-cols-4 gap-6 text-center">
            <div>
                <div class="text-4xl font-bold mb-2">280+</div>
                <p class="opacity-90">Medali & Piala</p>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">50+</div>
                <p class="opacity-90">Kompetisi Nasional</p>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">15+</div>
                <p class="opacity-90">Kompetisi Internasional</p>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">95%</div>
                <p class="opacity-90">Siswa Berprestasi</p>
            </div>
        </div>
    </div>
</div>
@endsection
