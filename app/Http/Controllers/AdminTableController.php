<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Intervention\Image\Facades\Image;

class AdminTableController extends Controller
{
    // Map of table names to model classes
    protected $tableModels = [
        'users' => 'App\Models\User',
        'roles' => 'App\Models\Role',
        'students' => 'App\Models\Student',
        'teachers' => 'App\Models\Teacher',
        'staff' => 'App\Models\Staff',
        'classes' => 'App\Models\Classe',
        'subjects' => 'App\Models\Subject',
        'schedules' => 'App\Models\Schedule',
        'extracurriculars' => 'App\Models\Extracurricular',
        'announcements' => 'App\Models\Announcement',
        'prestations' => 'App\Models\Prestation',
        'ppdbs' => 'App\Models\Ppdb',
    ];

    // Column definitions for each table (field name => field type)
    protected $tableColumns = [
        'users' => ['id', 'username', 'password', 'role_id', 'jenis_kelamin', 'created_at', 'updated_at'],
        'roles' => ['id', 'name', 'created_at', 'updated_at'],
        'students' => ['id', 'user_id', 'nisn', 'nis', 'nama_lengkap', 'jenis_kelamin', 'tanggal_lahir', 'alamat', 'created_at', 'updated_at'],
        'teachers' => ['id', 'user_id', 'nama_lengkap', 'nip', 'mapel_utama', 'created_at', 'updated_at'],
        'staff' => ['id', 'user_id', 'nama_lengkap', 'jabatan', 'created_at', 'updated_at'],
        'classes' => ['id', 'nama_kelas', 'tingkat', 'wali_kelas_id', 'created_at', 'updated_at'],
        'subjects' => ['id', 'nama_mapel', 'created_at', 'updated_at'],
        'schedules' => ['id', 'hari', 'jam_mulai', 'jam_selesai', 'created_at', 'updated_at'],
        'extracurriculars' => ['id', 'nama_ekskul', 'pembina_id', 'created_at', 'updated_at'],
        'announcements' => ['id', 'judul', 'isi', 'kategori', 'created_at', 'updated_at'],
        'prestations' => ['id', 'judul', 'isi', 'gambar', 'kategori', 'created_at', 'updated_at'],
        'ppdbs' => ['id', 'nama_calon_siswa', 'email', 'nomor_telepon', 'alamat', 'status', 'created_at', 'updated_at'],
    ];

    // Editable columns (exclude id, created_at, updated_at by default)
    protected $editableFields = [
        'users' => ['username', 'password', 'role_id', 'jenis_kelamin'],
        'roles' => ['name'],
        'students' => ['user_id', 'nisn', 'nis', 'nama_lengkap', 'jenis_kelamin', 'tanggal_lahir', 'alamat'],
        'teachers' => ['user_id', 'nama_lengkap', 'nip', 'mapel_utama'],
        'staff' => ['user_id', 'nama_lengkap', 'jabatan'],
        'classes' => ['nama_kelas', 'tingkat', 'wali_kelas_id'],
        'subjects' => ['nama_mapel'],
        'schedules' => ['kelas_id', 'mapel_id', 'guru_id', 'hari', 'jam_mulai', 'jam_selesai'],
        'extracurriculars' => ['nama_ekskul', 'pembina_id', 'hari', 'jam', 'student_ids'],
        'announcements' => ['judul', 'isi', 'kategori'],
        'prestations' => ['judul', 'isi', 'gambar'],
        'ppdbs' => ['nama_calon_siswa', 'email', 'nomor_telepon', 'alamat', 'status'],
    ];

    public function index($table)
    {
        if (!$this->isValidTable($table)) {
            abort(404, 'Table not found');
        }

        $modelClass = $this->tableModels[$table];
        $records = $modelClass::paginate(15);
        $columns = $this->tableColumns[$table] ?? [];

        return view('admin.tables.index', compact('table', 'records', 'columns'));
    }

    public function create($table)
    {
        if (!$this->isValidTable($table)) {
            abort(404, 'Table not found');
        }

        $editableFields = $this->editableFields[$table] ?? [];

        // If the form needs a user dropdown, prepare the users collection here
        $users = null;
        if (in_array('user_id', $editableFields)) {
            $users = \App\Models\User::select('id', 'username')->orderBy('username')->get();
        }

        // For schedules we need extra lists (classes, subjects, teachers) and existing bookings
        $classes = $subjects = $teachers = $students = null;
        $existingSchedules = null;
        if ($table === 'schedules') {
            $classes = \App\Models\Classe::select('id', 'nama_kelas')->orderBy('nama_kelas')->get();
            $subjects = \App\Models\Subject::select('id', 'nama_mapel')->orderBy('nama_mapel')->get();
            $teachers = \App\Models\Teacher::select('id', 'nama_lengkap')->orderBy('nama_lengkap')->get();

            // existing schedules used by JS to compute available slots — provide compact data
            $existingSchedules = \App\Models\Schedule::select('class_id','teacher_id','hari','jam_mulai','jam_selesai')->get();
        }

        // For extracurriculars we need teachers (pembina) and students lists
        if ($table === 'extracurriculars') {
            $teachers = \App\Models\Teacher::select('id', 'nama_lengkap')->orderBy('nama_lengkap')->get();
            $students = \App\Models\Student::select('id', 'nama_lengkap')->orderBy('nama_lengkap')->get();
        }

        // For classes we need teachers list for wali_kelas_id
        if ($table === 'classes') {
            $teachers = \App\Models\Teacher::select('id', 'nama_lengkap')->orderBy('nama_lengkap')->get();
        }

        return view('admin.tables.create', compact('table', 'editableFields', 'users', 'classes', 'subjects', 'teachers', 'students', 'existingSchedules'));
    }

    public function store(Request $request, $table)
    {
        if (!$this->isValidTable($table)) {
            abort(404, 'Table not found');
        }

        $modelClass = $this->tableModels[$table];
        $editableFields = $this->editableFields[$table] ?? [];

        $data = $request->validate([
            // Basic validation - you can customize per table
        ]);

        // Handle file upload for 'gambar' field if present
        $fillData = array_intersect_key($request->all(), array_flip($editableFields));
        
        // Hash password if table is users
        if ($table === 'users' && isset($fillData['password'])) {
            $fillData['password'] = bcrypt($fillData['password']);
        }
        
        if ($request->hasFile('gambar') && in_array('gambar', $editableFields)) {
            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Ensure directory exists
            if (!file_exists(storage_path('app/public/prestasi'))) {
                mkdir(storage_path('app/public/prestasi'), 0755, true);
            }
            
            // Move file to storage
            $file->move(storage_path('app/public/prestasi'), $filename);
            
            // Detect image orientation
            $imagePath = storage_path('app/public/prestasi/' . $filename);
            $image = @getimagesize($imagePath);
            
            if ($image) {
                $width = $image[0];
                $height = $image[1];
                $isPortrait = $height > $width;
                $kategori = $isPortrait ? 'Olahraga' : 'Seni & Budaya';
                $fillData['kategori'] = $kategori;
            }
            
            $fillData['gambar'] = 'prestasi/' . $filename;
        }

        // Special handling for schedules: translate field names and prevent conflicts
        if ($table === 'schedules') {
            // Validate required schedule fields
            $request->validate([
                'kelas_id' => 'required|exists:classes,id',
                'mapel_id' => 'required|exists:subjects,id',
                'guru_id' => 'required|exists:teachers,id',
                'hari' => 'required|string',
                'jam_mulai' => 'required',
                'jam_selesai' => 'required',
            ]);

            // Prepare mapped data to model column names
            $mapped = [
                'class_id' => $fillData['kelas_id'] ?? null,
                'subject_id' => $fillData['mapel_id'] ?? null,
                'teacher_id' => $fillData['guru_id'] ?? null,
                'hari' => $fillData['hari'] ?? null,
                'jam_mulai' => $fillData['jam_mulai'] ?? null,
                'jam_selesai' => $fillData['jam_selesai'] ?? null,
            ];

            // Conflict checks: class schedule conflict
            $conflictClass = \App\Models\Schedule::where('class_id', $mapped['class_id'])
                ->where('hari', $mapped['hari'])
                ->where('jam_mulai', $mapped['jam_mulai'])
                ->exists();

            if ($conflictClass) {
                return redirect()->back()->withInput()->withErrors(['jam_mulai' => 'Slot waktu sudah terpakai untuk kelas ini pada hari yang dipilih.']);
            }

            // Conflict checks: teacher schedule conflict
            $conflictTeacher = \App\Models\Schedule::where('teacher_id', $mapped['teacher_id'])
                ->where('hari', $mapped['hari'])
                ->where('jam_mulai', $mapped['jam_mulai'])
                ->exists();

            if ($conflictTeacher) {
                return redirect()->back()->withInput()->withErrors(['guru_id' => 'Guru sudah dijadwalkan pada jam yang sama.']);
            }

            $modelClass::create($mapped);
        } elseif ($table === 'extracurriculars') {
            // Validate extracurricular fields
            $request->validate([
                'nama_ekskul' => 'required|string',
                'pembina_id' => 'required|exists:teachers,id',
                'student_ids' => 'nullable|array',
                'student_ids.*' => 'exists:students,id',
            ]);

            // Create the extracurricular
            $ekskul = $modelClass::create([
                'nama_ekskul' => $request->input('nama_ekskul'),
                'pembina_id' => $request->input('pembina_id'),
                'hari' => $fillData['hari'] ?? null,
                'jam' => $fillData['jam'] ?? null,
            ]);

            // Attach students to extracurricular if provided
            if ($request->has('student_ids') && is_array($request->input('student_ids'))) {
                $ekskul->students()->attach($request->input('student_ids'));
            }
        } else {
            $modelClass::create($fillData);
        }

        return redirect()->route('admin.table.index', $table)->with('success', 'Record created successfully.');
    }

    public function edit($table, $id)
    {
        if (!$this->isValidTable($table)) {
            abort(404, 'Table not found');
        }

        $modelClass = $this->tableModels[$table];
        $record = $modelClass::findOrFail($id);
        $editableFields = $this->editableFields[$table] ?? [];

        // If the form needs a user dropdown, prepare the users collection here
        $users = null;
        if (in_array('user_id', $editableFields)) {
            $users = \App\Models\User::select('id', 'username')->orderBy('username')->get();
        }

        return view('admin.tables.edit', compact('table', 'record', 'editableFields', 'id', 'users'));
    }

    public function update(Request $request, $table, $id)
    {
        if (!$this->isValidTable($table)) {
            abort(404, 'Table not found');
        }

        $modelClass = $this->tableModels[$table];
        $record = $modelClass::findOrFail($id);
        $editableFields = $this->editableFields[$table] ?? [];

        // Only fill allowed fields
        $fillData = array_intersect_key($request->all(), array_flip($editableFields));
        
        // Hash password if table is users and password is provided
        if ($table === 'users' && isset($fillData['password']) && !empty($fillData['password'])) {
            $fillData['password'] = bcrypt($fillData['password']);
        } elseif ($table === 'users' && isset($fillData['password'])) {
            // If password is empty for users, don't update it
            unset($fillData['password']);
        }
        
        // Handle file upload for 'gambar' field if present
        if ($request->hasFile('gambar') && in_array('gambar', $editableFields)) {
            // Delete old file if exists
            if ($record->gambar && file_exists(storage_path('app/public/' . $record->gambar))) {
                unlink(storage_path('app/public/' . $record->gambar));
            }
            
            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Ensure directory exists
            if (!file_exists(storage_path('app/public/prestasi'))) {
                mkdir(storage_path('app/public/prestasi'), 0755, true);
            }
            
            // Move file to storage
            $file->move(storage_path('app/public/prestasi'), $filename);
            
            // Detect image orientation
            $imagePath = storage_path('app/public/prestasi/' . $filename);
            $image = @getimagesize($imagePath);
            
            if ($image) {
                $width = $image[0];
                $height = $image[1];
                $isPortrait = $height > $width;
                $kategori = $isPortrait ? 'Olahraga' : 'Seni & Budaya';
                $fillData['kategori'] = $kategori;
            }
            
            $fillData['gambar'] = 'prestasi/' . $filename;
        }
        
        $record->update($fillData);

        return redirect()->route('admin.table.index', $table)->with('success', 'Record updated successfully.');
    }

    public function destroy($table, $id)
    {
        if (!$this->isValidTable($table)) {
            abort(404, 'Table not found');
        }

        $modelClass = $this->tableModels[$table];
        $record = $modelClass::findOrFail($id);
        $record->delete();

        return redirect()->route('admin.table.index', $table)->with('success', 'Record deleted successfully.');
    }

    protected function isValidTable($table)
    {
        return isset($this->tableModels[$table]);
    }

    public function getTables()
    {
        return array_keys($this->tableModels);
    }
}
