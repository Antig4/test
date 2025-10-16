@extends('layouts.app')

@section('title', 'Course Management')

@section('content')
<div class="w-100 h-100 p-3 position-relative">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Course Management</h2>
        <button class="btn btn-dark" onclick="toggleCourseForm()">+ Add Course</button>
    </div>

    <!-- Search & Filter -->
    <div class="d-flex justify-content-between mb-3 align-items-end">
        <div>
            <label class="form-label fw-bold">Search Course</label>
            <input type="text" id="courseSearchInput" class="form-control"
                   style="width:1000px;"
                   placeholder="Search by course name or code..."
                   onkeyup="filterCourseTable()">
        </div>

        <div class="d-flex">
            <!-- Filter by Department -->
            <div class="me-3">
                <label class="form-label fw-bold">Filter by Department</label>
                <select id="courseDepartmentFilter" class="form-select" style="width:200px;" onchange="filterCourseTable()">
                    <option value="">All Departments</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter by Status -->
            <div>
                <label class="form-label fw-bold">Filter by Status</label>
                <select id="courseStatusFilter" class="form-select" style="width:200px;" onchange="filterCourseTable()">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Course Table -->
    <div class="card mt-2">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle" id="courseTable">
                <thead class="table-light">
                    <tr>
                        <th>Course ID</th>
                        <th>Course Name</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->name }}</td>
                        <td class="department">{{ $course->department ? $course->department->name : 'N/A' }}</td> <!-- Ensure this is the correct column -->
                        <td class="status">
                            <span class="badge {{ strtolower($course->status) == 'active' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($course->status ?? 'Inactive') }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="editCourse({{ $course }})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this course?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No courses found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Overlay & Modal -->
<div id="courseOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:999;"></div>

<div id="courseForm" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); width:700px; background:#fff; z-index:1000; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.3); overflow-y:auto; max-height:90vh;">
    <h4 id="courseFormTitle">Add Course</h4>
    <form id="courseFormElement" method="POST" action="{{ route('courses.store') }}">
    @csrf
    <input type="hidden" name="_method" id="courseFormMethod" value="POST">

        <div class="mb-3">
            <label class="form-label">Course Name *</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Department *</label>
            <select name="department_id" class="form-select" required>
                <option value="">Select Department</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="active" {{ old('status', $course->status) == 'active' ? 'selected' : '' }}>Active</option>
        <option value="inactive" {{ old('status', $course->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
    </select>
</div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-dark" id="courseSubmitBtn">Save</button>
            <button type="button" class="btn btn-secondary" onclick="toggleCourseForm()">Cancel</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// Toggle form visibility
function toggleCourseForm() {
    const form = document.getElementById('courseForm');
    const overlay = document.getElementById('courseOverlay');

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

document.getElementById('courseOverlay').addEventListener('click', toggleCourseForm);

// Edit Course
function editCourse(course) {
    toggleCourseForm();

    const form = document.getElementById('courseFormElement');
    const methodInput = document.getElementById('courseFormMethod');
    const submitBtn = document.getElementById('courseSubmitBtn');
    const formTitle = document.getElementById('courseFormTitle');

    form.action = `/courses/${course.id}`;
    methodInput.value = 'PUT';
    formTitle.innerText = 'Edit Course';
    submitBtn.innerText = 'Update';

    form.name.value = course.name;
    form.department_id.value = course.department_id;
    form.status.value = course.status;
}

// Live search + filter
function filterCourseTable() {
    const searchInput = document.getElementById('courseSearchInput').value.toLowerCase().trim();
    const statusFilter = document.getElementById('courseStatusFilter').value.toLowerCase().trim();
    const departmentFilter = document.getElementById('courseDepartmentFilter').value.toLowerCase().trim();
    const rows = document.querySelectorAll('#courseTable tbody tr');

    rows.forEach(row => {
        const name = row.querySelectorAll('td')[1].innerText.toLowerCase().trim();
        const status = row.querySelector('.status span').innerText.toLowerCase().trim();
        const code = row.querySelectorAll('td')[0].innerText.toLowerCase().trim();
        const department = row.querySelector('.department').innerText.toLowerCase().trim(); // Ensure correct column class for department

        const matchesSearch = name.includes(searchInput) || code.includes(searchInput);
        const matchesStatus = !statusFilter || status === statusFilter;
        const matchesDepartment = !departmentFilter || department.includes(departmentFilter);

        row.style.display = (matchesSearch && matchesStatus && matchesDepartment) ? '' : 'none';
    });
}

document.getElementById('courseStatusFilter').addEventListener('change', filterCourseTable);
document.getElementById('courseDepartmentFilter').addEventListener('change', filterCourseTable);
</script>
@endpush
