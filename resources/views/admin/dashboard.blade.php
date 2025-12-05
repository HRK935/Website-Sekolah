@extends('layouts.NavbarFooter')

@section('title', 'Admin Dashboard — Isian')

@section('content')

<div class="container mx-auto pt-8">
	<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow card-hover">
		<h1 class="text-center text-3xl font-semibold mb-2 uppercase tracking-wide">Admin Dashboard</h1>
	</div>
</div>

<!-- Table Management Menu -->
<div class="container mx-auto pb-10">
	<div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow card-hover mt-8">
		<h2 class="text-2xl font-semibold mb-7">Kelola Data Tabel</h2>

		<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
			<a href="{{ route('admin.table.index', 'users') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105">
				<i class="fas fa-users text-2xl mb-2"></i>
				<p class="text-lg font-semibold">Users</p>
			</a>
			<a href="{{ route('admin.table.index', 'roles') }}" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105">
				<i class="fas fa-shield-alt text-2xl mb-2"></i>
				<p class="text-lg font-semibold">Roles</p>
			</a>
			<a href="{{ route('admin.table.index', 'students') }}" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105">
				<i class="fas fa-graduation-cap text-2xl mb-2"></i>
				<p class="text-lg font-semibold">Students</p>
			</a>
			<a href="{{ route('admin.table.index', 'teachers') }}" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105">
				<i class="fas fa-chalkboard-user text-2xl mb-2"></i>
				<p class="text-lg font-semibold">Teachers</p>
			</a>
			<a href="{{ route('admin.table.index', 'staff') }}" class="bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105">
				<i class="fas fa-briefcase text-2xl mb-2"></i>
				<p class="text-lg font-semibold">Staff</p>
			</a>
			<a href="{{ route('admin.table.index', 'classes') }}" class="bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105">
				<i class="fas fa-door-open text-2xl mb-2"></i>
				<p class="text-lg font-semibold">Classes</p>
			</a>
			<a href="{{ route('admin.table.index', 'subjects') }}" class="bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105">
				<i class="fas fa-book text-2xl mb-2"></i>
				<p class="text-lg font-semibold">Subjects</p>
			</a>
			<a href="{{ route('admin.table.index', 'schedules') }}" class="bg-gradient-to-r from-cyan-500 to-cyan-600 hover:from-cyan-600 hover:to-cyan-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105">
				<i class="fas fa-calendar-alt text-2xl mb-2"></i>
				<p class="text-lg font-semibold">Schedules</p>
			</a>
			<a href="{{ route('admin.table.index', 'extracurriculars') }}" class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105">
				<i class="fas fa-star text-2xl mb-2"></i>
				<p class="text-lg font-semibold">Extracurriculars</p>
			</a>
			<a href="{{ route('admin.table.index', 'prestations') }}" class="bg-gradient-to-r from-blue-400 to-blue-500 hover:from-blue-500 hover:to-blue-600 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105">
				<i class="fas fa-award text-2xl mb-2"></i>
				<p class="text-lg font-semibold">Prestasi</p>
			</a>
			<a href="{{ route('admin.table.index', 'announcements') }}" class="bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105">
				<i class="fas fa-megaphone text-2xl mb-2"></i>
				<p class="text-lg font-semibold">Announcements</p>
			</a>
			<a href="{{ route('admin.table.index', 'ppdbs') }}" class="bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105">
				<i class="fas fa-pencil-alt text-2xl mb-2"></i>
				<p class="text-lg font-semibold">PPDBs</p>
			</a>
		</div>
	</div>
</div>
@endsection
