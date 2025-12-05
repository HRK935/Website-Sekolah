@extends('layouts.NavbarFooter')

@section('content')
<div class="container mx-auto px-4 py-12">
    <!-- Header -->
    <div class="mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Profil Sekolah</h1>
        <div class="w-12 h-1 bg-blue-600 rounded"></div>
    </div>

    <!-- Sejarah -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Sejarah Sekolah</h2>
        <div class="bg-gray-50 p-6 rounded-lg shadow">
            <p class="text-gray-700 leading-relaxed mb-4">
                Sekolah ini didirikan pada tahun 2000 dengan visi untuk menyediakan pendidikan berkualitas tinggi yang mengembangkan karakter dan kompetensi siswa. Sejak awal, sekolah telah berkomitmen untuk menciptakan lingkungan belajar yang inklusif, inovatif, dan berorientasi pada prestasi.
            </p>
            <p class="text-gray-700 leading-relaxed">
                Dengan fasilitas modern dan pendidik profesional, sekolah terus berkembang dan menjadi salah satu institusi pendidikan terdepan di wilayah ini. Kami bangga telah menghasilkan ribuan lulusan yang berkontribusi dalam berbagai bidang.
            </p>
        </div>
    </div>

    <!-- Visi dan Misi -->
    <div class="grid md:grid-cols-2 gap-8 mb-12">
        <div>
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-eye text-blue-600 mr-3"></i> Visi
            </h3>
            <div class="bg-blue-50 p-6 rounded-lg border-l-4 border-blue-600">
                <p class="text-gray-700 leading-relaxed">
                    Menjadi sekolah unggul yang menghasilkan generasi cerdas, berkarakter, dan peduli terhadap lingkungan serta mampu bersaing di tingkat nasional dan internasional.
                </p>
            </div>
        </div>
        <div>
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-bullseye text-green-600 mr-3"></i> Misi
            </h3>
            <div class="bg-green-50 p-6 rounded-lg border-l-4 border-green-600">
                <ul class="text-gray-700 space-y-2">
                    <li><i class="fas fa-check text-green-600 mr-2"></i> Menyediakan pendidikan holistik dan berkualitas</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i> Mengembangkan keterampilan abad ke-21</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i> Membangun nilai-nilai moral dan integritas</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i> Menciptakan komunitas belajar yang harmonis</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Nilai-nilai -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Nilai-Nilai Inti</h2>
        <div class="grid md:grid-cols-4 gap-6">
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-lg shadow text-center">
                <i class="fas fa-lightbulb text-purple-600 text-3xl mb-3"></i>
                <h4 class="font-bold text-gray-800 mb-2">Inovasi</h4>
                <p class="text-sm text-gray-700">Terus berinovasi dalam pendekatan pembelajaran</p>
            </div>
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-lg shadow text-center">
                <i class="fas fa-handshake text-blue-600 text-3xl mb-3"></i>
                <h4 class="font-bold text-gray-800 mb-2">Integritas</h4>
                <p class="text-sm text-gray-700">Menjunjung tinggi nilai kejujuran dan keadilan</p>
            </div>
            <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-lg shadow text-center">
                <i class="fas fa-users text-green-600 text-3xl mb-3"></i>
                <h4 class="font-bold text-gray-800 mb-2">Kolaborasi</h4>
                <p class="text-sm text-gray-700">Bekerja bersama menuju tujuan bersama</p>
            </div>
            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 p-6 rounded-lg shadow text-center">
                <i class="fas fa-fire text-yellow-600 text-3xl mb-3"></i>
                <h4 class="font-bold text-gray-800 mb-2">Semangat</h4>
                <p class="text-sm text-gray-700">Dedikasi penuh dalam setiap usaha</p>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-8 rounded-lg mb-12">
        <h2 class="text-2xl font-bold mb-6">Statistik Sekolah</h2>
        <div class="grid md:grid-cols-4 gap-6 text-center">
            <div>
                <div class="text-4xl font-bold mb-2">1200+</div>
                <p>Siswa Aktif</p>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">85+</div>
                <p>Tenaga Pendidik</p>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">24</div>
                <p>Tahun Berdiri</p>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">95%</div>
                <p>Tingkat Kelulusan</p>
            </div>
        </div>
    </div>
</div>
@endsection
