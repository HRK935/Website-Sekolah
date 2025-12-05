<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Aplikasi Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex items-center justify-center min-h-screen px-4">
    <div class="w-full max-w-lg bg-white p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-semibold text-center mb-6">Register Pengguna</h2>

        @if(session('error'))
            <div class="p-3 bg-red-100 text-red-700 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.process') }}">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-medium">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" required
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Username</label>
                <input type="text" name="username" required
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Password</label>
                <input type="password" name="password" required
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Role</label>
                <select id="role_select" name="role_id" required
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
                    <option value="">-- Pilih Role --</option>
                    @foreach($roles as $role)
                        {{-- sertakan data-name agar JS bisa tahu role (admin, guru, siswa, staff, dsb) --}}
                        <option value="{{ $role->id }}" data-name="{{ strtolower($role->name) }}">{{ ucfirst($role->name) }}</option>
                    @endforeach
                </select>
            </div>            

            <!-- Fields untuk Siswa -->
            <div id="student_fields" class="mb-4 hidden">
                <label class="block mb-1 font-medium">NISN</label>
                <input type="text" name="nisn" id="nisn"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">

                <label class="block mb-1 font-medium mt-3">NIS</label>
                <input type="text" name="nis" id="nis"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">

                <label class="block mb-1 font-medium mt-3">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
                    <option value="">-- Pilih --</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>

                <label class="block mb-1 font-medium mt-3">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">

                <label class="block mb-1 font-medium mt-3">Alamat</label>
                <textarea name="alamat" id="alamat" rows="3"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300"></textarea>
            </div>

            <!-- Fields untuk Guru -->
            <div id="teacher_fields" class="mb-4 hidden">
                <label class="block mb-1 font-medium">NIP (opsional)</label>
                <input type="text" name="nip" id="nip"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">

                <label class="block mb-1 font-medium mt-3">Mata Pelajaran Utama (opsional)</label>
                <input type="text" name="mapel_utama" id="mapel_utama"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
            </div>

            <!-- Fields untuk Staff -->
            <div id="staff_fields" class="mb-4 hidden">
                <label class="block mb-1 font-medium">Jabatan (opsional)</label>
                <input type="text" name="jabatan" id="jabatan"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                Daftar
            </button>
        </form>

        <p class="text-center text-sm mt-4">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600">Login di sini</a>
        </p>
    </div>
</div>

<script>
    // Simple script to show/hide fields per role and toggle 'required' attributes.
    const roleSelect = document.getElementById('role_select');
    const studentFields = document.getElementById('student_fields');
    const teacherFields = document.getElementById('teacher_fields');
    const staffFields = document.getElementById('staff_fields');

    function setRequired(container, names, required) {
        names.forEach(name => {
            const el = document.querySelector('[name="' + name + '"]');
            if (!el) return;
            if (required) el.setAttribute('required', 'required');
            else el.removeAttribute('required');
        });
    }

    function onRoleChange() {
        // hide all
        studentFields.classList.add('hidden');
        teacherFields.classList.add('hidden');
        staffFields.classList.add('hidden');

        // remove required from all optional groups
        setRequired(studentFields, ['nisn','nis','jenis_kelamin','tanggal_lahir','alamat'], false);
        setRequired(teacherFields, ['nip','mapel_utama'], false);
        setRequired(staffFields, ['jabatan'], false);

        const selected = roleSelect.options[roleSelect.selectedIndex];
        const roleName = selected ? (selected.dataset.name || '').toLowerCase() : '';

        if (roleName === 'siswa' || roleName === 'student') {
            studentFields.classList.remove('hidden');
            // if you want nisn/nis mandatory on frontend, set true:
            // setRequired(studentFields, ['nisn','nis','jenis_kelamin'], true);
        } else if (roleName === 'guru' || roleName === 'teacher') {
            teacherFields.classList.remove('hidden');
        } else if (roleName === 'staff') {
            staffFields.classList.remove('hidden');
        }
    }

    roleSelect.addEventListener('change', onRoleChange);
    // run once on load in case old value present
    onRoleChange();
</script>

</body>
</html>
