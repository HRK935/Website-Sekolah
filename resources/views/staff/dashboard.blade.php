@extends('layouts.NavbarFooter')

@section('title', 'Staff Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
	<!-- Header -->
	<div class="mb-8">
		<h1 class="text-4xl font-bold text-gray-900 mb-2">Dashboard Staff</h1>
		<p class="text-gray-600">Kelola informasi profil Anda</p>
	</div>

	<div class="grid md:grid-cols-3 gap-6">
		<!-- Profile Card -->
		<div class="md:col-span-1">
			<div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-lg shadow-lg">
				<div class="flex items-center justify-center mb-4">
					<div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
						<i class="fas fa-id-card text-3xl"></i>
					</div>
				</div>
				<h2 class="text-2xl font-bold text-center mb-4">{{ auth()->user()->username }}</h2>

				@if(auth()->user()->staff)
					<div class="space-y-3 text-sm">
						<div class="bg-white bg-opacity-20 p-3 rounded">
							<p class="opacity-80 mb-1">Nama Lengkap</p>
							<p class="font-semibold">{{ auth()->user()->staff->nama_lengkap ?? '-' }}</p>
						</div>
						<div class="bg-white bg-opacity-20 p-3 rounded">
							<p class="opacity-80 mb-1">Jabatan</p>
							<p class="font-semibold">{{ auth()->user()->staff->jabatan ?? '-' }}</p>
						</div>
					</div>
				@endif
			</div>
		</div>

		<!-- Profile Info -->
		<div class="md:col-span-2">
			<div class="bg-white p-6 rounded-lg shadow-lg">
				<h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
					<i class="fas fa-info-circle text-purple-600 mr-3"></i> Informasi Profil
				</h2>

				<div class="grid md:grid-cols-2 gap-6 mb-6">
					<div>
						<p class="text-sm text-gray-600 mb-1">Username</p>
						<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->username }}</p>
					</div>
					<div>
						<p class="text-sm text-gray-600 mb-1">Role</p>
						<p class="text-lg font-semibold text-gray-800">
							<span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">{{ auth()->user()->role->nama ?? 'Staff' }}</span>
						</p>
					</div>
				</div>

				@if(auth()->user()->staff)
					<div class="grid md:grid-cols-2 gap-6 mb-6">
						<div>
							<p class="text-sm text-gray-600 mb-1">Nama Lengkap</p>
							<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->staff->nama_lengkap ?? '-' }}</p>
						</div>
						<div>
							<p class="text-sm text-gray-600 mb-1">Jabatan</p>
							<p class="text-lg font-semibold text-gray-800">{{ auth()->user()->staff->jabatan ?? '-' }}</p>
						</div>
					</div>

					<!-- Activity Stats -->
					<div class="grid md:grid-cols-2 gap-4 mt-8">
						<div class="bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 p-4 rounded-lg">
							<i class="fas fa-calendar text-2xl text-purple-600 mb-2"></i>
							<p class="text-sm text-gray-600 mb-1">Bergabung Sejak</p>
							<p class="font-semibold text-gray-800">{{ auth()->user()->staff->created_at->format('d M Y') }}</p>
						</div>
						<div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 p-4 rounded-lg">
							<i class="fas fa-briefcase text-2xl text-blue-600 mb-2"></i>
							<p class="text-sm text-gray-600 mb-1">Status</p>
							<p class="font-semibold text-gray-800">Aktif</p>
						</div>
					</div>
				@endif
			</div>
		</div>
	</div>
</div>
@endsection
