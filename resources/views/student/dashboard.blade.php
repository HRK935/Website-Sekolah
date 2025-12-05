@extends('layouts.NavbarFooter')

@section('title', 'Student Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
	<!-- Header -->
	<div class="mb-8">
		<h1 class="text-4xl font-bold text-gray-900 mb-2">Dashboard Siswa</h1>
		<p class="text-gray-600">Lihat informasi profil dan kelas Anda</p>
	</div>

	<div class="grid md:grid-cols-3 gap-6">
		<!-- Profile Card -->
		<div class="md:col-span-1">
			<div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-lg shadow-lg">
				<div class="flex items-center justify-center mb-4">
					<div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
						<i class="fas fa-user-graduate text-3xl"></i>
					</div>
				</div>
				<h2 class="text-2xl font-bold text-center mb-4">{{ auth()->user()->username }}</h2>

				@if(auth()->user()->student)
					<div class="space-y-3 text-sm">
						<div class="bg-white bg-opacity-20 p-3 rounded">
							<p class="opacity-80 mb-1">Nama Lengkap</p>
							<p class="font-semibold">{{ auth()->user()->student->nama_lengkap ?? '-' }}</p>
						</div>
						<div class="bg-white bg-opacity-20 p-3 rounded">
							<p class="opacity-80 mb-1">NISN</p>
							<p class="font-semibold">{{ auth()->user()->student->nisn ?? '-' }}</p>
						</div>
						<div class="bg-white bg-opacity-20 p-3 rounded">
							<p class="opacity-80 mb-1">NIS</p>
							<p class="font-semibold">{{ auth()->user()->student->nis ?? '-' }}</p>
						</div>
					</div>
				@endif
			</div>
		</div>

		<!-- Profile Info -->
		<div class="md:col-span-2">
			<div class="bg-white p-6 rounded-lg shadow-lg mb-6">
				<h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
					<i class="fas fa-info-circle text-green-600 mr-3"></i> Informasi Profil
				</h2>

				<div class="grid md:grid-cols-2 gap-6 mb-6">
					<div>
						<p class="text-sm text-gray-600 mb-1">Username</p>
						<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->username }}</p>
					</div>
					<div>
						<p class="text-sm text-gray-600 mb-1">Role</p>
						<p class="text-lg font-semibold text-gray-800">
							<span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">{{ auth()->user()->role->nama ?? 'Siswa' }}</span>
						</p>
					</div>
				</div>

				@if(auth()->user()->student)
					<div class="grid md:grid-cols-2 gap-6 mb-6">
						<div>
							<p class="text-sm text-gray-600 mb-1">Nama Lengkap</p>
							<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->student->nama_lengkap ?? '-' }}</p>
						</div>
						<div>
							<p class="text-sm text-gray-600 mb-1">NISN</p>
							<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->student->nisn ?? '-' }}</p>
						</div>
					</div>

					<div class="grid md:grid-cols-2 gap-6 mb-6">
						<div>
							<p class="text-sm text-gray-600 mb-1">NIS</p>
							<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->student->nis ?? '-' }}</p>
						</div>
						<div>
							<p class="text-sm text-gray-600 mb-1">Jenis Kelamin</p>
							<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->student->jenis_kelamin ?? '-' }}</p>
						</div>
					</div>

					<div class="mb-6">
						<p class="text-sm text-gray-600 mb-1">Tanggal Lahir</p>
						<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->student->tanggal_lahir ? \Carbon\Carbon::parse(auth()->user()->student->tanggal_lahir)->format('d M Y') : '-' }}</p>
					</div>

					<div class="mb-6">
						<p class="text-sm text-gray-600 mb-1">Alamat</p>
						<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->student->alamat ?? '-' }}</p>
					</div>
				@endif
			</div>

			<!-- Classes -->
			@if(auth()->user()->student && auth()->user()->student->classes->count() > 0)
				<div class="bg-white p-6 rounded-lg shadow-lg">
					<h3 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
						<i class="fas fa-book text-green-600 mr-3"></i> Kelas
					</h3>
					<div class="space-y-3">
						@foreach(auth()->user()->student->classes as $class)
							<div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 p-4 rounded-lg flex items-center justify-between">
								<div>
									<p class="font-bold text-gray-800">{{ $class->nama_kelas }}</p>
									<p class="text-sm text-gray-600">Wali Kelas: {{ $class->waliKelas->user->username ?? 'N/A' }}</p>
								</div>
								<div class="text-right">
									<p class="font-semibold text-green-700">{{ $class->siswa->count() }} Siswa</p>
								</div>
							</div>
						@endforeach
					</div>
				</div>
			@endif
		</div>
	</div>
</div>
@endsection
