@extends('layouts.NavbarFooter')

@section('title', 'Create User')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-semibold text-center mb-6">Register Pengguna</h2>

        @if($errors->any())
            <div class="p-4 bg-red-100 text-red-700 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.user.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('username')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select id="role_select" name="role_id" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Role --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" data-name="{{ strtolower($role->name) }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Shared fields shown for many roles (some are conditionally required) -->
            <div id="field_nama_lengkap" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nama_lengkap')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div id="field_jenis_kelamin" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                <select name="jenis_kelamin"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Fields specific to certain roles -->
            <div id="role_teacher_fields" class="hidden space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIP (opsional)</label>
                    <input type="text" name="nip" value="{{ old('nip') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran Utama (opsional)</label>
                    <input type="text" name="mapel_utama" value="{{ old('mapel_utama') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div id="role_student_fields" class="hidden space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NISN</label>
                    <input type="text" name="nisn" value="{{ old('nisn') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIS</label>
                    <input type="text" name="nis" value="{{ old('nis') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat (opsional)</label>
                    <textarea name="alamat" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div id="role_staff_fields" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan (opsional)</label>
                <input type="text" name="jabatan" value="{{ old('jabatan') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('jabatan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-4 pt-6">
                <a href="{{ route('admin.table.index', 'users') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                    Daftar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // map role IDs to names (lowercase), same set seeded: 1=Admin,2=Guru,3=Siswa,4=Staff,5=User
    const roleMap = {
        1: 'admin',
        2: 'guru',
        3: 'siswa',
        4: 'staff',
        5: 'user'
    };

    const roleSelect = document.getElementById('role_select');

    function resetAll() {
        // hide all optional sections
        document.getElementById('field_nama_lengkap').classList.add('hidden');
        document.getElementById('field_jenis_kelamin').classList.add('hidden');
        document.getElementById('role_teacher_fields').classList.add('hidden');
        document.getElementById('role_student_fields').classList.add('hidden');
        document.getElementById('role_staff_fields').classList.add('hidden');

        // remove required attributes from role-specific inputs
        ['nama_lengkap','nip','mapel_utama','nisn','nis','tanggal_lahir','alamat','jabatan','jenis_kelamin']
            .forEach(n => {
                const el = document.querySelector('[name="'+n+'"]');
                if(el) el.removeAttribute('required');
            });
    }

    function showForRole(roleId) {
        resetAll();
        if(!roleId) return;
        const name = roleMap[roleId];
        // All roles in your spec include Nama Lengkap, Username, Password, and Jenis Kelamin
        if(['admin','guru','siswa','staff'].includes(name)) {
            document.getElementById('field_nama_lengkap').classList.remove('hidden');
            document.querySelector('[name="nama_lengkap"]').setAttribute('required','required');
            document.getElementById('field_jenis_kelamin').classList.remove('hidden');
            document.querySelector('[name="jenis_kelamin"]').setAttribute('required','required');
        }

        if(name === 'guru') {
            document.getElementById('role_teacher_fields').classList.remove('hidden');
            // NIP & mapel_utama are optional — keep them not required
        }

        if(name === 'siswa') {
            document.getElementById('role_student_fields').classList.remove('hidden');
            document.querySelector('[name="nisn"]').setAttribute('required','required');
            document.querySelector('[name="nis"]').setAttribute('required','required');
            document.querySelector('[name="tanggal_lahir"]').removeAttribute('required');
        }

        if(name === 'staff') {
            document.getElementById('role_staff_fields').classList.remove('hidden');
            // jabatan optional
        }
    }

    // set initial view based on old input
    if(roleSelect) {
        roleSelect.addEventListener('change', function() {
            showForRole(this.value);
        });

        // on page load, if old role selected, show fields
        const initial = roleSelect.value;
        if(initial) showForRole(initial);
    }
</script>
@endpush
