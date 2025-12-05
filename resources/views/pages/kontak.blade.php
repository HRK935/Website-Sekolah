@extends('layouts.NavbarFooter')

@section('content')
<div class="container mx-auto px-4 py-12">
    <!-- Header -->
    <div class="mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Hubungi Kami</h1>
        <div class="w-12 h-1 bg-red-600 rounded"></div>
    </div>

    <!-- Contact Info Cards -->
    <div class="grid md:grid-cols-4 gap-6 mb-12">
        <div class="bg-white border border-gray-200 rounded-lg shadow p-6 text-center hover:shadow-lg transition">
            <i class="fas fa-map-marker-alt text-3xl text-red-600 mb-3"></i>
            <h3 class="font-bold text-gray-800 mb-2">Alamat</h3>
            <p class="text-sm text-gray-600">
                Jl. Pendidikan No. 123<br>
                Jakarta Selatan<br>
                12345
            </p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow p-6 text-center hover:shadow-lg transition">
            <i class="fas fa-phone text-3xl text-blue-600 mb-3"></i>
            <h3 class="font-bold text-gray-800 mb-2">Telepon</h3>
            <p class="text-sm text-gray-600">
                <strong>(021) 1234-5678</strong><br>
                <strong>(021) 1234-5679</strong><br>
                <span class="text-xs">08:00 - 16:00 WIB</span>
            </p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow p-6 text-center hover:shadow-lg transition">
            <i class="fas fa-envelope text-3xl text-green-600 mb-3"></i>
            <h3 class="font-bold text-gray-800 mb-2">Email</h3>
            <p class="text-sm text-gray-600">
                <strong>info@sekolah.ac.id</strong><br>
                ppdb@sekolah.ac.id<br>
                <span class="text-xs">Respon 24 jam</span>
            </p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow p-6 text-center hover:shadow-lg transition">
            <i class="fas fa-clock text-3xl text-purple-600 mb-3"></i>
            <h3 class="font-bold text-gray-800 mb-2">Jam Operasional</h3>
            <p class="text-sm text-gray-600">
                Senin-Jumat: 07:00-16:00<br>
                Sabtu: 07:00-12:00<br>
                Minggu: Tutup
            </p>
        </div>
    </div>

    <!-- Formulir Kontak -->
    <div class="grid md:grid-cols-2 gap-12 mb-12">
        <!-- Form -->
        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Kirim Pesan Kami</h2>
            <form class="space-y-4" action="#" method="POST">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2" for="nama">Nama Lengkap</label>
                    <input 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" 
                        id="nama" 
                        type="text" 
                        placeholder="Masukkan nama Anda"
                        required
                    >
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2" for="email">Email</label>
                    <input 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" 
                        id="email" 
                        type="email" 
                        placeholder="Masukkan email Anda"
                        required
                    >
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2" for="telepon">Nomor Telepon</label>
                    <input 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" 
                        id="telepon" 
                        type="tel" 
                        placeholder="Masukkan nomor telepon"
                    >
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2" for="subjek">Subjek</label>
                    <select 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                        id="subjek"
                        required
                    >
                        <option value="">-- Pilih Subjek --</option>
                        <option value="ppdb">Pertanyaan PPDB</option>
                        <option value="akademik">Informasi Akademik</option>
                        <option value="fasilitas">Fasilitas Sekolah</option>
                        <option value="prestasi">Prestasi Sekolah</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2" for="pesan">Pesan</label>
                    <textarea 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" 
                        id="pesan" 
                        rows="5"
                        placeholder="Masukkan pesan Anda"
                        required
                    ></textarea>
                </div>
                <button 
                    type="submit" 
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition"
                >
                    <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan
                </button>
            </form>
        </div>

        <!-- Info Tambahan -->
        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Informasi Tambahan</h2>
            
            <!-- Lokasi Map -->
            <div class="bg-gray-200 rounded-lg overflow-hidden mb-6 h-64">
                <iframe 
                    class="w-full h-full"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.1234567890!2d106.7894!3d-6.2749!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTYnMjguNiJTIDEwNsKwNDcnMjAuMiJF!5e0!3m2!1sid!2sid!4v1234567890"
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>

            <!-- Media Sosial -->
            <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 mb-6">
                <h3 class="font-bold text-gray-800 mb-4">Ikuti Kami di Media Sosial</h3>
                <div class="flex gap-4">
                    <a href="#" class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-sky-400 text-white rounded-full flex items-center justify-center hover:bg-sky-500 transition">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-pink-600 text-white rounded-full flex items-center justify-center hover:bg-pink-700 transition">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-green-600 text-white rounded-full flex items-center justify-center hover:bg-green-700 transition">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Tips -->
            <div class="bg-blue-50 border-l-4 border-blue-600 p-6 rounded-lg">
                <h3 class="font-bold text-gray-800 mb-3">Tips Menghubungi Kami</h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><i class="fas fa-lightbulb text-yellow-500 mr-2"></i> Hubungi kami via WhatsApp untuk respons lebih cepat</li>
                    <li><i class="fas fa-lightbulb text-yellow-500 mr-2"></i> Email terbaik dikirim pada jam kerja (08:00-16:00)</li>
                    <li><i class="fas fa-lightbulb text-yellow-500 mr-2"></i> Untuk PPDB, hubungi nomor PPDB khusus</li>
                    <li><i class="fas fa-lightbulb text-yellow-500 mr-2"></i> Kunjungi langsung untuk konsultasi lebih detail</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- FAQ -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Pertanyaan Umum (FAQ)</h2>
        <div class="space-y-4">
            <details class="bg-white border border-gray-200 rounded-lg p-4 cursor-pointer hover:shadow">
                <summary class="font-bold text-gray-800 flex items-center">
                    <i class="fas fa-plus text-red-600 mr-3"></i> Apa jam kerja kantor sekolah?
                </summary>
                <p class="text-gray-700 mt-3 ml-7">
                    Kantor sekolah buka Senin-Jumat pukul 07:00-16:00 WIB, Sabtu 07:00-12:00 WIB, dan tutup pada hari Minggu dan hari libur nasional.
                </p>
            </details>
            <details class="bg-white border border-gray-200 rounded-lg p-4 cursor-pointer hover:shadow">
                <summary class="font-bold text-gray-800 flex items-center">
                    <i class="fas fa-plus text-red-600 mr-3"></i> Bagaimana cara mendaftar sebagai siswa baru?
                </summary>
                <p class="text-gray-700 mt-3 ml-7">
                    Pendaftaran dilakukan secara online melalui website resmi sekolah. Ikuti tiga jalur penerimaan: Prestasi, Zonasi, dan Reguler sesuai dengan kriteria Anda.
                </p>
            </details>
            <details class="bg-white border border-gray-200 rounded-lg p-4 cursor-pointer hover:shadow">
                <summary class="font-bold text-gray-800 flex items-center">
                    <i class="fas fa-plus text-red-600 mr-3"></i> Apakah ada beasiswa untuk siswa berprestasi?
                </summary>
                <p class="text-gray-700 mt-3 ml-7">
                    Ya, kami menyediakan beasiswa penuh atau parsial untuk siswa yang memenuhi kriteria prestasi akademik dan non-akademik tertentu.
                </p>
            </details>
            <details class="bg-white border border-gray-200 rounded-lg p-4 cursor-pointer hover:shadow">
                <summary class="font-bold text-gray-800 flex items-center">
                    <i class="fas fa-plus text-red-600 mr-3"></i> Bagaimana cara mengetahui informasi lebih lanjut tentang program ekstrakurikuler?
                </summary>
                <p class="text-gray-700 mt-3 ml-7">
                    Hubungi bagian kesiswaan melalui telepon (021) 1234-5678 atau email kesiswaan@sekolah.ac.id untuk mengetahui daftar lengkap program ekstrakurikuler kami.
                </p>
            </details>
            <details class="bg-white border border-gray-200 rounded-lg p-4 cursor-pointer hover:shadow">
                <summary class="font-bold text-gray-800 flex items-center">
                    <i class="fas fa-plus text-red-600 mr-3"></i> Apakah sekolah menyediakan transportasi dan asrama?
                </summary>
                <p class="text-gray-700 mt-3 ml-7">
                    Ya, kami menyediakan layanan bus sekolah dengan berbagai rute dan asrama modern untuk siswa yang membutuhkan. Hubungi kami untuk informasi detail.
                </p>
            </details>
        </div>
    </div>

    <!-- CTA -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 text-white p-8 rounded-lg text-center">
        <h2 class="text-2xl font-bold mb-2">Masih Ada Pertanyaan?</h2>
        <p class="mb-6">Tim kami siap membantu Anda. Jangan ragu untuk menghubungi kami!</p>
        <div class="flex gap-4 justify-center">
            <a href="tel:+62212134567" class="bg-white text-red-600 hover:bg-gray-100 font-bold py-2 px-6 rounded-lg transition">
                <i class="fas fa-phone mr-2"></i> Hubungi Kami
            </a>
            <a href="https://wa.me/628123456789" class="bg-green-500 hover:bg-green-600 font-bold py-2 px-6 rounded-lg transition">
                <i class="fab fa-whatsapp mr-2"></i> WhatsApp
            </a>
        </div>
    </div>
</div>
@endsection
