@extends('layouts.NavbarFooter')

@section('title', 'Manage Table: ' . ucfirst($table))

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto bg-white p-6 rounded-lg shadow">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold">{{ ucfirst($table) }}</h2>
            @php
                $dedicatedCreateRoutes = [
                    'users' => 'admin.user.create',
                    'students' => 'admin.student.create',
                    'teachers' => 'admin.teacher.create',
                    'staff' => 'admin.staff.create',
                ];
            @endphp
            @if(array_key_exists($table, $dedicatedCreateRoutes))
                <a href="{{ route($dedicatedCreateRoutes[$table]) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">+ Tambah</a>
            @else
                <a href="{{ route('admin.table.create', $table) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">+ Tambah</a>
            @endif
        </div>

        @if(session('success'))
            <div class="p-3 bg-green-100 text-green-700 rounded mb-4">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="p-3 bg-red-100 text-red-700 rounded mb-4">{{ session('error') }}</div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        @foreach($columns as $col)
                            @if($col !== 'created_at' && $col !== 'updated_at')
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ str_replace('_', ' ', ucfirst($col)) }}
                                </th>
                            @endif
                        @endforeach
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($records as $record)
                        <tr>
                            @foreach($columns as $col)
                                @if($col !== 'created_at' && $col !== 'updated_at')
                                    <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate">
                                        @php
                                            $value = $record->$col ?? '-';
                                            // Format time fields by removing seconds
                                            if(in_array($col, ['jam_mulai', 'jam_selesai', 'jam']) && $value !== '-') {
                                                $value = substr($value, 0, 5); // HH:MM format
                                            }
                                        @endphp
                                        {{ $value }}
                                    </td>
                                @endif
                            @endforeach
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('admin.table.edit', [$table, $record->id]) }}" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
                                <form action="{{ route('admin.table.destroy', [$table, $record->id]) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) }}" class="px-6 py-4 text-center text-gray-500">
                                Tidak ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $records->links() }}
        </div>
    </div>
</div>
@endsection
