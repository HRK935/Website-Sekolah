@extends('layouts.NavbarFooter')

@section('title', 'Edit ' . ucfirst($table))

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-semibold mb-4">Edit {{ ucfirst($table) }}</h2>

        <form action="{{ route('admin.table.update', [$table, $record->id]) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
            @csrf

            @foreach($editableFields as $field)
                @if($field === 'gambar')
                    <div>
                        <label for="{{ $field }}" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ str_replace('_', ' ', ucfirst($field)) }}
                        </label>
                        @if($record->gambar && file_exists(public_path('storage/' . $record->gambar)))
                            <div class="mb-4">
                                <p class="text-sm text-gray-600 mb-2">Gambar Saat Ini:</p>
                                <img src="{{ '/storage/' . $record->gambar }}" alt="Current" class="max-h-48 rounded-lg">
                            </div>
                        @endif
                        <div id="dropZone" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition"
                            ondrop="handleDrop(event)"
                            ondragover="handleDragOver(event)"
                            ondragleave="handleDragLeave(event)">
                            <input 
                                id="{{ $field }}" 
                                name="{{ $field }}" 
                                type="file" 
                                accept="image/*"
                                class="hidden"
                                onchange="handleFileSelect(event)"
                            >
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                            <p class="text-gray-600 font-medium mb-1">Drag and drop gambar baru di sini</p>
                            <p class="text-gray-500 text-sm mb-3">atau klik untuk memilih</p>
                            <button type="button" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700"
                                onclick="document.getElementById('{{ $field }}').click()">Pilih Gambar</button>
                            <div id="imagePreview" class="mt-4 hidden">
                                <img id="previewImg" src="" alt="Preview" class="max-h-64 mx-auto">
                                <p id="fileName" class="text-sm text-gray-600 mt-2"></p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Portrait → Olahraga | Landscape → Seni & Budaya (otomatis)</p>
                    </div>
                @elseif($field === 'user_id')
                    <div>
                        <label for="{{ $field }}" class="block text-sm font-medium text-gray-700">
                            {{ str_replace('_', ' ', ucfirst($field)) }}
                        </label>
                        <select 
                            id="{{ $field }}" 
                            name="{{ $field }}" 
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2"
                            required
                        >
                            <option value="">-- Pilih Username --</option>
                            @if(isset($users) && $users)
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old($field, $record->$field ?? '') == $user->id ? 'selected' : '' }}>
                                        {{ $user->username }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    
                @elseif($field === 'jenis_kelamin')
                    <div>
                        <label for="{{ $field }}" class="block text-sm font-medium text-gray-700">
                            {{ str_replace('_', ' ', ucfirst($field)) }}
                        </label>
                        <select 
                            id="{{ $field }}" 
                            name="{{ $field }}" 
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2"
                        >
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" {{ old($field, $record->$field ?? '') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old($field, $record->$field ?? '') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                @elseif($field !== 'kategori')
                    <div>
                        <label for="{{ $field }}" class="block text-sm font-medium text-gray-700">
                            {{ str_replace('_', ' ', ucfirst($field)) }}
                        </label>
                        @if($field === 'isi')
                            <textarea 
                                id="{{ $field }}" 
                                name="{{ $field }}" 
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2"
                                   @if($record->gambar && file_exists(public_path('storage/' . $record->gambar)))
                                       <div class="mb-4">
                                           <p class="text-sm text-gray-600 mb-2">Gambar Saat Ini:</p>
                                           <img src="{{ '/storage/' . $record->gambar }}" alt="Current" class="max-h-48 rounded-lg">
                                       </div>
                                name="{{ $field }}" 
                                type="date" 
                                value="{{ old($field, $record->$field ?? '') }}" 
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2"
                            >
                        @else
                            <input 
                                id="{{ $field }}" 
                                name="{{ $field }}" 
                                type="text" 
                                value="{{ old($field, $record->$field ?? '') }}" 
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2"
                            >
                        @endif
                    </div>
                @endif
            @endforeach

            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.table.index', $table) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function handleDragOver(e) {
    e.preventDefault();
    document.getElementById('dropZone').classList.add('border-blue-500', 'bg-blue-50');
}

function handleDragLeave(e) {
    document.getElementById('dropZone').classList.remove('border-blue-500', 'bg-blue-50');
}

function handleDrop(e) {
    e.preventDefault();
    document.getElementById('dropZone').classList.remove('border-blue-500', 'bg-blue-50');
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        document.getElementById('gambar').files = files;
        handleFileSelect({ target: { files: files } });
    }
}

function handleFileSelect(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('previewImg').src = event.target.result;
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('imagePreview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
