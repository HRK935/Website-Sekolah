@extends('layouts.NavbarFooter')

@section('content')
<div class="container mx-auto px-4 py-12">
    <!-- Header -->
    <div class="mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">PPDB - Penerimaan Peserta Didik Baru</h1>
        <div class="w-12 h-1 bg-indigo-600 rounded"></div>
    </div>

    <!-- Alert Penting -->
    <div class="bg-red-50 border-l-4 border-red-600 p-6 rounded-lg mb-12">
        <h2 class="text-lg font-bold text-red-800 mb-2">
            <i class="fas fa-exclamation-circle mr-2"></i> Pengumuman Penting
        </h2>
        <p class="text-red-700">
            Pendaftaran PPDB Tahun Pelajaran 2024/2025 telah dibuka sejak 1 Februari 2024. Pendaftaran online akan ditutup pada tanggal 15 Maret 2024 pada pukul 15:00 WIB.
        </p>
    </div>

    <!-- Informasi Dasar -->
    <div class="grid md:grid-cols-3 gap-6 mb-12">
        <div class="bg-blue-50 border border-blue-200 p-6 rounded-lg">
            <i class="fas fa-calendar text-3xl text-blue-600 mb-3"></i>
            <h3 class="font-bold text-gray-800 mb-2">Periode Pendaftaran</h3>
            <p class="text-sm text-gray-700">
                <strong>Dibuka:</strong> 1 Februari 2024<br>
                <strong>Ditutup:</strong> 15 Maret 2024
            </p>
        </div>
        <div class="bg-green-50 border border-green-200 p-6 rounded-lg">
            <i class="fas fa-users text-3xl text-green-600 mb-3"></i>
            <h3 class="font-bold text-gray-800 mb-2">Kuota Siswa</h3>
            <p class="text-sm text-gray-700">
                <strong>Total:</strong> 300 Siswa<br>
                <strong>Jalur:</strong> 3 Jalur (Prestasi, Zonasi, Reguler)
            </p>
        </div>
        <div class="bg-purple-50 border border-purple-200 p-6 rounded-lg">
            <i class="fas fa-money-bill text-3xl text-purple-600 mb-3"></i>
            <h3 class="font-bold text-gray-800 mb-2">Biaya Pendaftaran</h3>
            <p class="text-sm text-gray-700">
                <strong>Rp 100.000,-</strong><br>
                <span class="text-xs text-gray-600">Dapat dilakukan melalui transfer bank</span>
            </p>
        </div>
    </div>

    <!-- Jalur Penerimaan -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Jalur Penerimaan</h2>
        <div class="space-y-4">
            <div class="bg-white border-l-4 border-yellow-500 shadow p-6 hover:shadow-lg transition">
                <h3 class="text-xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-star text-yellow-500 mr-2"></i> Jalur Prestasi
                </h3>
                <p class="text-gray-700 mb-3">Untuk siswa berprestasi akademik dan non-akademik yang telah memiliki prestasi terukur.</p>
                <div class="bg-yellow-50 p-3 rounded text-sm text-gray-700">
                    <strong>Persyaratan:</strong> Memiliki sertifikat prestasi dari lembaga terakreditasi, rata-rata nilai ≥ 8.0, dan surat rekomendasi dari sekolah asal.
                </div>
            </div>
            <div class="bg-white border-l-4 border-blue-500 shadow p-6 hover:shadow-lg transition">
                <h3 class="text-xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-map text-blue-500 mr-2"></i> Jalur Zonasi
                </h3>
                <p class="text-gray-700 mb-3">Untuk siswa yang berdomisili dalam radius tertentu dari lokasi sekolah.</p>
                <div class="bg-blue-50 p-3 rounded text-sm text-gray-700">
                    <strong>Persyaratan:</strong> Memiliki kartu keluarga atau surat keterangan domisili dari kelurahan, lulus ujian seleksi akademik, dan dokumen kelengkapan.
                </div>
            </div>
            <div class="bg-white border-l-4 border-green-500 shadow p-6 hover:shadow-lg transition">
                <h3 class="text-xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-users text-green-500 mr-2"></i> Jalur Reguler
                </h3>
                <p class="text-gray-700 mb-3">Untuk siswa umum dengan proses seleksi yang kompetitif berdasarkan nilai akademik.</p>
                <div class="bg-green-50 p-3 rounded text-sm text-gray-700">
                    <strong>Persyaratan:</strong> Lulus SMP atau sekolah setara, nilai rapor minimal, serta tes masuk dan wawancara.
                </div>
            </div>
        </div>
    </div>

    <!-- Persyaratan Umum -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Persyaratan Umum Calon Siswa</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-gray-50 p-6 rounded-lg">
                <h3 class="font-bold text-gray-800 mb-4">Dokumen yang Diperlukan</h3>
                <ul class="space-y-2 text-gray-700">
                    <li><i class="fas fa-check text-green-600 mr-2"></i> Fotocopy KK (2 lembar)</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i> Fotocopy Akta Kelahiran (2 lembar)</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i> Fotocopy Rapor SMP/MTS (2 lembar)</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i> Sertifikat Prestasi (jika ada)</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i> Pas foto 3x4 (4 lembar)</li>
                    <li><i class="fas fa-check text-green-600 mr-2"></i> Surat Keterangan Kesehatan</li>
                </ul>
            </div>
            <div class="bg-gray-50 p-6 rounded-lg">
                <h3 class="font-bold text-gray-800 mb-4">Kriteria Penerimaan</h3>
                <ul class="space-y-2 text-gray-700">
                    <li><i class="fas fa-check text-blue-600 mr-2"></i> Usia maksimal 18 tahun saat pendaftaran</li>
                    <li><i class="fas fa-check text-blue-600 mr-2"></i> Tidak buta warna (untuk calon tertentu)</li>
                    <li><i class="fas fa-check text-blue-600 mr-2"></i> Lulus tes kesehatan</li>
                    <li><i class="fas fa-check text-blue-600 mr-2"></i> Lulus tes akademik dan wawancara</li>
                    <li><i class="fas fa-check text-blue-600 mr-2"></i> Berakhlak baik dan tidak memiliki catatan negatif</li>
                    <li><i class="fas fa-check text-blue-600 mr-2"></i> Menandatangani perjanjian etika sekolah</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Tahapan Seleksi -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Tahapan Seleksi & Timeline</h2>
        <div class="relative">
            <div class="space-y-6">
                <div class="flex gap-4">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">1</div>
                        <div class="w-1 h-24 bg-gray-300 mt-2"></div>
                    </div>
                    <div class="pb-6">
                        <h4 class="font-bold text-gray-800">Pendaftaran Online</h4>
                        <p class="text-sm text-gray-600">1 Februari - 15 Maret 2024</p>
                        <p class="text-sm text-gray-700 mt-1">Daftar melalui website resmi sekolah</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">2</div>
                        <div class="w-1 h-24 bg-gray-300 mt-2"></div>
                    </div>
                    <div class="pb-6">
                        <h4 class="font-bold text-gray-800">Verifikasi Dokumen</h4>
                        <p class="text-sm text-gray-600">16 - 25 Maret 2024</p>
                        <p class="text-sm text-gray-700 mt-1">Tim akan memverifikasi kelengkapan dokumen</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">3</div>
                        <div class="w-1 h-24 bg-gray-300 mt-2"></div>
                    </div>
                    <div class="pb-6">
                        <h4 class="font-bold text-gray-800">Tes Akademik & Wawancara</h4>
                        <p class="text-sm text-gray-600">1 - 10 April 2024</p>
                        <p class="text-sm text-gray-700 mt-1">Mengukur kemampuan akademik dan kepribadian</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">4</div>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">Pengumuman Hasil</h4>
                        <p class="text-sm text-gray-600">15 April 2024</p>
                        <p class="text-sm text-gray-700 mt-1">Diumumkan melalui website dan SMS notifikasi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Biaya Pendaftaran & SPP -->
    <div class="bg-indigo-50 border border-indigo-200 p-6 rounded-lg mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Biaya Pendaftaran & SPP</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-bold text-gray-800 mb-3">Biaya Pendaftaran</h3>
                <div class="bg-white p-4 rounded border-l-4 border-indigo-600">
                    <p class="text-gray-700"><strong>Rp 100.000,-</strong></p>
                    <p class="text-xs text-gray-600 mt-1">Dapat dilakukan sekali saja</p>
                </div>
            </div>
            <div>
                <h3 class="font-bold text-gray-800 mb-3">SPP Bulanan (Perkiraan)</h3>
                <div class="bg-white p-4 rounded border-l-4 border-indigo-600">
                    <p class="text-gray-700"><strong>Rp 500.000,-</strong></p>
                    <p class="text-xs text-gray-600 mt-1">Bisa dicicil, berbeda per program</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Kontak Pendaftaran -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-8 rounded-lg">
        <h2 class="text-2xl font-bold mb-6">Hubungi Kami untuk Informasi Lebih Lanjut</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <div>
                <i class="fas fa-phone text-2xl mb-3"></i>
                <h3 class="font-bold mb-2">Telepon</h3>
                <p>(021) 1234-5678</p>
                <p class="text-sm opacity-75">08:00 - 16:00 (Senin-Jumat)</p>
            </div>
            <div>
                <i class="fas fa-envelope text-2xl mb-3"></i>
                <h3 class="font-bold mb-2">Email</h3>
                <p>ppdb@sekolah.ac.id</p>
                <p class="text-sm opacity-75">Respon dalam 24 jam</p>
            </div>
            <div>
                <i class="fas fa-map-marker-alt text-2xl mb-3"></i>
                <h3 class="font-bold mb-2">Lokasi</h3>
                <p>Jl. Pendidikan No. 123</p>
                <p class="text-sm opacity-75">Jakarta Selatan 12345</p>
            </div>
        </div>
    </div>
</div>
@endsection
