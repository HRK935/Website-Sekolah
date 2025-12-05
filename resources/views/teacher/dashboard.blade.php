@extends('layouts.NavbarFooter')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
	<!-- Header -->
	<div class="mb-8">
		<h1 class="text-4xl font-bold text-gray-900 mb-2">Dashboard Guru</h1>
		<p class="text-gray-600">Kelola informasi profil Anda</p>
	</div>

	<div class="grid md:grid-cols-3 gap-6">
		<!-- Profile Card -->
		<div class="md:col-span-1">
			<div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-lg shadow-lg">
				<div class="flex items-center justify-center mb-4">
					<div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
						<i class="fas fa-chalkboard-user text-3xl"></i>
					</div>
				</div>
				<h2 class="text-2xl font-bold text-center mb-4">{{ auth()->user()->username }}</h2>

				@if(auth()->user()->teacher)
					<div class="space-y-3 text-sm">
						<div class="bg-white bg-opacity-20 p-3 rounded">
							<p class="opacity-80 mb-1">Nama Lengkap</p>
							<p class="font-semibold">{{ auth()->user()->teacher->nama_lengkap ?? '-' }}</p>
						</div>
						<div class="bg-white bg-opacity-20 p-3 rounded">
							<p class="opacity-80 mb-1">NIP</p>
							<p class="font-semibold">{{ auth()->user()->teacher->nip ?? '-' }}</p>
						</div>
						<div class="bg-white bg-opacity-20 p-3 rounded">
							<p class="opacity-80 mb-1">Mata Pelajaran</p>
							<p class="font-semibold">{{ auth()->user()->teacher->mapel_utama ?? '-' }}</p>
						</div>
					</div>
				@endif
			</div>
		</div>

		<!-- Profile Info -->
		<div class="md:col-span-2">
			<div class="bg-white p-6 rounded-lg shadow-lg">
				<h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
					<i class="fas fa-info-circle text-blue-600 mr-3"></i> Informasi Profil
				</h2>

				<div class="grid md:grid-cols-2 gap-6 mb-6">
					<div>
						<p class="text-sm text-gray-600 mb-1">Username</p>
						<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->username }}</p>
					</div>
					<div>
						<p class="text-sm text-gray-600 mb-1">Role</p>
						<p class="text-lg font-semibold text-gray-800">
							<span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">{{ auth()->user()->role->nama ?? 'Guru' }}</span>
						</p>
					</div>
				</div>

				@if(auth()->user()->teacher)
					<div class="grid md:grid-cols-2 gap-6 mb-6">
						<div>
							<p class="text-sm text-gray-600 mb-1">Nama Lengkap</p>
							<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->teacher->nama_lengkap ?? '-' }}</p>
						</div>
						<div>
							<p class="text-sm text-gray-600 mb-1">NIP</p>
							<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->teacher->nip ?? '-' }}</p>
						</div>
					</div>
					<div class="mb-6">
						<p class="text-sm text-gray-600 mb-1">Mata Pelajaran Utama</p>
						<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->teacher->mapel_utama ?? 'Belum diisi' }}</p>
					</div>

					<!-- Classes Info -->
					@if(auth()->user()->teacher->classes->count() > 0)
						<div class="mt-6">
							<h3 class="text-lg font-bold text-gray-800 mb-3 flex items-center">
								<i class="fas fa-users text-blue-600 mr-2"></i> Kelas yang Diampu
							</h3>
							<div class="grid grid-cols-2 md:grid-cols-3 gap-3">
								@foreach(auth()->user()->teacher->classes as $class)
									<div class="bg-blue-50 border border-blue-200 p-3 rounded-lg text-center">
										<p class="font-bold text-blue-700">{{ $class->nama_kelas }}</p>
										<p class="text-xs text-blue-600">{{ $class->siswa->count() }} Siswa</p>
									</div>
								@endforeach
							</div>
						</div>
					@else
						<div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg mt-6">
							<p class="text-yellow-800"><i class="fas fa-exclamation-circle mr-2"></i> Belum menjadi wali kelas</p>
						</div>
					@endif
				@endif
			</div>
		</div>
	</div>
</div>
@endsection
