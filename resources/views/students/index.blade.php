@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="w-100 h-100 p-3 position-relative">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Student Management</h2>
        <button class="btn btn-dark" onclick="toggleStudentForm()">+ Add Student</button>
    </div>

    <!-- Filter & Search -->
    <div class="d-flex justify-content-between mb-3 align-items-end">
        <!-- Search Bar -->
        <div>
            <label class="form-label fw-bold">Search Student</label>
            <input type="text" id="searchInput" class="form-control" 
                   style="width:1000px;" 
                   placeholder="Search by name or student ID..." 
                   onkeyup="filterTable()">
        </div>

        <!-- Filter by Status -->
        <div>
            <label class="form-label fw-bold">Filter by status</label>
            <select id="statusFilter" class="form-select" style="width:200px;">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
    </div>

    <!-- Students Table -->
    <div class="card mt-2">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle" id="studentsTable">
                <thead class="table-light">
                    <tr>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Year Level</th>
                        <th>Course</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td>{{ $student->student_id }}</td>
                        <td>
                            {{ $student->first_name }} 
                            @if($student->middle_name) {{ $student->middle_name }} @endif
                            {{ $student->last_name }}
                        </td>
                        <td>{{ $student->year_level }}</td>
                        <td>{{ $student->course->name ?? 'N/A' }}</td>
                        <td class="status">
                            <span class="badge {{ $student->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($student->status) ?? 'N/A' }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="editStudent({{ $student }})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No students found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Overlay & Modal -->
<div id="overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:999;"></div>

<div id="studentForm" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); width:700px; background:#fff; z-index:1000; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.3); overflow-y:auto; max-height:90vh;">
    <h4 id="formTitle">Add Student</h4>
    <form id="studentFormElement" method="POST" action="{{ route('students.store') }}">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Student ID *</label>
                <input type="text" name="student_id" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">First Name *</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Middle Name</label>
                <input type="text" name="middle_name" class="form-control">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Last Name *</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Year Level *</label>
                <select name="year_level" class="form-select" required>
                    <option value="">Select year level</option>
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Course *</label>
                <select name="course_id" class="form-select" required>
                    <option value="">Select course</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Academic Year *</label>
            <input type="text" name="academic_year" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-dark" id="submitBtn">Save</button>
            <button type="button" class="btn btn-secondary" onclick="toggleStudentForm()">Cancel</button>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
function toggleStudentForm() {
    const form = document.getElementById('studentForm');
    const overlay = document.getElementById('overlay');

    if (form.style.display === 'none' || form.style.display === '') {
        form.style.display = 'block';
        overlay.style.display = 'block';
        document.body.style.overflow = 'hidden';
    } else {
        form.style.display = 'none';
        overlay.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

document.getElementById('overlay').addEventListener('click', toggleStudentForm);

// Edit student
function editStudent(student) {
    toggleStudentForm();

    const form = document.getElementById('studentFormElement');
    const methodInput = document.getElementById('formMethod');
    const submitBtn = document.getElementById('submitBtn');
    const formTitle = document.getElementById('formTitle');

    form.action = `/students/${student.id}`;
    methodInput.value = 'PUT';
    formTitle.innerText = 'Edit Student';
    submitBtn.innerText = 'Update';

    form.student_id.value = student.student_id;
    form.first_name.value = student.first_name;
    form.middle_name.value = student.middle_name || '';
    form.last_name.value = student.last_name;
    form.year_level.value = student.year_level;
    form.course_id.value = student.course_id;
    form.academic_year.value = student.academic_year;
    form.status.value = student.status;
}

// Live search + filter
function filterTable() {
    const searchInput = document.getElementById('searchInput').value.toLowerCase().trim();
    const statusFilter = document.getElementById('statusFilter').value.toLowerCase().trim();
    const rows = document.querySelectorAll('#studentsTable tbody tr');

    rows.forEach(row => {
        const name = row.querySelectorAll('td')[1].innerText.toLowerCase().trim();
        const statusSpan = row.querySelector('.status span');
        const status = statusSpan ? statusSpan.innerText.toLowerCase().trim() : '';

        const matchesSearch = name.includes(searchInput);
        const matchesStatus = !statusFilter || status === statusFilter;

        row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
    });
}


document.getElementById('statusFilter').addEventListener('change', filterTable);
</script>
@endpush
