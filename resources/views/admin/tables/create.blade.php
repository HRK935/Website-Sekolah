@extends('layouts.NavbarFooter')

@section('title', 'Create ' . ucfirst($table))

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-semibold mb-4">Tambah {{ ucfirst($table) }}</h2>

        <form action="{{ route('admin.table.store', $table) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
            @csrf

            @foreach($editableFields as $field)
                @if($field === 'gambar')
                    <div>
                        <label for="{{ $field }}" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ str_replace('_', ' ', ucfirst($field)) }}
                        </label>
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
                            <p class="text-gray-600 font-medium mb-1">Drag and drop gambar di sini</p>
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
                                    <option value="{{ $user->id }}" {{ old($field) == $user->id ? 'selected' : '' }}>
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
                            <option value="Laki-laki" {{ old($field) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old($field) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                @elseif($table === 'extracurriculars' && $field === 'pembina_id')
                    <div>
                        <label for="pembina_id" class="block text-sm font-medium text-gray-700">Pembina</label>
                        <select id="pembina_id" name="pembina_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2" required>
                            <option value="">-- Pilih Pembina --</option>
                            @if(isset($teachers) && $teachers)
                                @foreach($teachers as $t)
                                    <option value="{{ $t->id }}" {{ old('pembina_id') == $t->id ? 'selected' : '' }}>{{ $t->nama_lengkap }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                @elseif($table === 'extracurriculars' && $field === 'student_ids')
                    <div>
                        <label for="student_ids" class="block text-sm font-medium text-gray-700 mb-2">Siswa (Pilih satu atau lebih)</label>
                        <div class="border border-gray-300 rounded-md p-3 max-h-64 overflow-y-auto">
                            @if(isset($students) && $students)
                                @foreach($students as $s)
                                    <div class="flex items-center mb-2">
                                        <input type="checkbox" id="student_{{ $s->id }}" name="student_ids[]" value="{{ $s->id }}" 
                                            class="w-4 h-4 text-blue-600 rounded"
                                            {{ in_array($s->id, old('student_ids', [])) ? 'checked' : '' }}>
                                        <label for="student_{{ $s->id }}" class="ml-2 text-sm text-gray-700">{{ $s->nama_lengkap }}</label>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @elseif($table === 'classes' && $field === 'wali_kelas_id')
                    <div>
                        <label for="wali_kelas_id" class="block text-sm font-medium text-gray-700">Wali Kelas</label>
                        <select id="wali_kelas_id" name="wali_kelas_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2">
                            <option value="">-- Pilih Wali Kelas --</option>
                            @if(isset($teachers) && $teachers)
                                @foreach($teachers as $t)
                                    <option value="{{ $t->id }}" {{ old('wali_kelas_id') == $t->id ? 'selected' : '' }}>{{ $t->nama_lengkap }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                @elseif($table === 'schedules' && $field === 'kelas_id')
                    <div>
                        <label for="{{ $field }}" class="block text-sm font-medium text-gray-700">Kelas</label>
                        <select id="kelas_id" name="kelas_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2" required>
                            <option value="">-- Pilih Kelas --</option>
                            @if(isset($classes) && $classes)
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ old('kelas_id') == $c->id ? 'selected' : '' }}>{{ $c->nama_kelas }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                @elseif($table === 'schedules' && $field === 'mapel_id')
                    <div>
                        <label for="{{ $field }}" class="block text-sm font-medium text-gray-700">Mata Pelajaran</label>
                        <select id="mapel_id" name="mapel_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2" required>
                            <option value="">-- Pilih Mapel --</option>
                            @if(isset($subjects) && $subjects)
                                @foreach($subjects as $s)
                                    <option value="{{ $s->id }}" {{ old('mapel_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_mapel }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                @elseif($table === 'schedules' && $field === 'guru_id')
                    <div>
                        <label for="{{ $field }}" class="block text-sm font-medium text-gray-700">Guru</label>
                        <select id="guru_id" name="guru_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2" required>
                            <option value="">-- Pilih Guru --</option>
                            @if(isset($teachers) && $teachers)
                                @foreach($teachers as $t)
                                    <option value="{{ $t->id }}" {{ old('guru_id') == $t->id ? 'selected' : '' }}>{{ $t->nama_lengkap }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                @elseif($table === 'schedules' && $field === 'hari')
                    <div>
                        <label for="{{ $field }}" class="block text-sm font-medium text-gray-700">Hari</label>
                        <select id="hari" name="hari" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2" required>
                            <option value="">-- Pilih Hari --</option>
                            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $day)
                                <option value="{{ $day }}" {{ old('hari') == $day ? 'selected' : '' }}>{{ $day }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif($field !== 'kategori' && $field !== 'student_ids' && $field !== 'wali_kelas_id' && $field !== 'jam_selesai')
                    <div>
                        <label for="{{ $field }}" class="block text-sm font-medium text-gray-700">
                            {{ str_replace('_', ' ', ucfirst($field)) }}
                        </label>
                        @if($table === 'schedules' && ($field === 'jam_mulai' || $field === 'jam_selesai'))
                            {{-- For schedules, show a single slot selector which sets jam_mulai & jam_selesai --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jam Pelajaran</label>
                                <select id="slot_select" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2">
                                    <option value="">-- Pilih Jam --</option>
                                </select>
                                <input type="hidden" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', '') }}">
                                <input type="hidden" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', '') }}">
                                <p class="text-xs text-gray-500 mt-2">Hanya jam kosong yang bisa dipilih.</p>
                            </div>
                        @elseif($field === 'isi')
                            <textarea 
                                id="{{ $field }}" 
                                name="{{ $field }}" 
                                value="{{ old($field, '') }}" 
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2"
                                rows="5"
                            ></textarea>
                        @elseif($field === 'tanggal_lahir')
                            <input 
                                id="{{ $field }}" 
                                name="{{ $field }}" 
                                type="date" 
                                value="{{ old($field, '') }}" 
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2"
                            >
                        @else
                            <input 
                                id="{{ $field }}" 
                                name="{{ $field }}" 
                                type="text" 
                                value="{{ old($field, '') }}" 
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2"
                            >
                        @endif
                    </div>
                @endif
            @endforeach

            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.table.index', $table) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Tambah</button>
            </div>
        </form>
    </div>
</div>

<script>
const existingSchedules = {!! json_encode($existingSchedules ?? []) !!};

// Define allowed time slots
const timeSlots = [
    {label: '07:30 - 08:30', start: '07:30', end: '08:30'},
    {label: '08:30 - 09:30', start: '08:30', end: '09:30'},
    {label: '09:30 - 10:30', start: '09:30', end: '10:30'},
    {label: '10:30 - 11:30', start: '10:30', end: '11:30'},
    {label: '11:30 - 12:30 (istirahat)', start: '11:30', end: '12:30', break: true},
    {label: '12:30 - 13:30', start: '12:30', end: '13:30'},
    {label: '14:00 - 15:00', start: '14:00', end: '15:00'},
];

function buildSlotOptions() {
    const slotSelect = document.getElementById('slot_select');
    if (!slotSelect) return;
    // clear
    slotSelect.innerHTML = '<option value="">-- Pilih Jam --</option>';

    const kelasSelect = document.getElementById('kelas_id');
    const hariSelect = document.getElementById('hari');
    const guruSelect = document.getElementById('guru_id');

    const selectedKelas = kelasSelect ? kelasSelect.value : null;
    const selectedHari = hariSelect ? hariSelect.value : null;
    const selectedGuru = guruSelect ? guruSelect.value : null;

    timeSlots.forEach(slot => {
        const opt = document.createElement('option');
        opt.value = slot.start + '|' + slot.end;
        opt.textContent = slot.label;

        // if slot is marked as break, disable it
        if (slot.break) {
            opt.disabled = true;
        }

        // On Friday, disable afternoon slots (after 12:30)
        if (selectedHari === 'Jumat' && (slot.start === '12:30' || slot.start === '14:00')) {
            opt.disabled = true;
            if (!slot.break) {
                opt.textContent += ' — Libur (Jumat)';
            }
        }

        // If kelas & hari selected, check if the slot is already taken for that class or teacher
        if (selectedKelas && selectedHari) {
                const takenByClass = existingSchedules.some(es => String(es.class_id) === String(selectedKelas) && String(es.hari) === String(selectedHari) && (es.jam_mulai || '').substr(0,5) === slot.start);
                const takenByTeacher = selectedGuru ? existingSchedules.some(es => String(es.teacher_id) === String(selectedGuru) && String(es.hari) === String(selectedHari) && (es.jam_mulai || '').substr(0,5) === slot.start) : false;
            if (takenByClass || takenByTeacher) {
                opt.disabled = true;
                opt.textContent += ' — Terisi';
            }
        }

        slotSelect.appendChild(opt);
    });

    // prefill if old values exist
    const oldStart = document.getElementById('jam_mulai')?.value;
    const oldEnd = document.getElementById('jam_selesai')?.value;
    if (oldStart && oldEnd) {
        const toSelect = oldStart + '|' + oldEnd;
        slotSelect.value = toSelect;
    }

    slotSelect.addEventListener('change', function() {
        const [start, end] = this.value.split('|');
        if (start && end) {
            document.getElementById('jam_mulai').value = start;
            document.getElementById('jam_selesai').value = end;
        } else {
            document.getElementById('jam_mulai').value = '';
            document.getElementById('jam_selesai').value = '';
        }
    });
}

// Rebuild slot options whenever kelas/hari/guru change
document.addEventListener('DOMContentLoaded', function() {
    buildSlotOptions();
    ['kelas_id','hari','guru_id'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', buildSlotOptions);
    });
});
function handleDragOver(e) {
    e.preventDefault();
    const zone = document.getElementById('dropZone');
    if (zone) {
        zone.classList.add('border-blue-500', 'bg-blue-50');
    }
}

function handleDragLeave(e) {
    const zone = document.getElementById('dropZone');
    if (zone) {
        zone.classList.remove('border-blue-500', 'bg-blue-50');
    }
}

function handleDrop(e) {
    e.preventDefault();
    const zone = document.getElementById('dropZone');
    if (zone) {
        zone.classList.remove('border-blue-500', 'bg-blue-50');
    }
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
