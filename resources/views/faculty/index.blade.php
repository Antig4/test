@extends('layouts.app')

@section('title', 'Faculty Management')

@section('content')
<div class="w-100 h-100 p-3 position-relative">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Faculty Management</h2>
        <button class="btn btn-dark" onclick="toggleFacultyForm()">+ Add Faculty</button>
    </div>

    <!-- Search & Filter -->
    <div class="d-flex justify-content-between mb-3 align-items-end">
        <div>
            <label class="form-label fw-bold">Search Faculty</label>
            <input type="text" id="facultySearchInput" class="form-control"
                   style="width:1000px;"
                   placeholder="Search by name or faculty ID..."
                   onkeyup="filterFacultyTable()">
        </div>

        <div>
            <label class="form-label fw-bold">Filter by status</label>
            <select id="facultyStatusFilter" class="form-select" style="width:200px;">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
    </div>

    <!-- Faculty Table -->
    <div class="card mt-2">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle" id="facultyTable">
                <thead class="table-light">
                    <tr>
                        <th>Faculty ID</th>
                        <th>Full Name</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($faculties as $faculty)
                    <tr>
                        <td>{{ $faculty->faculty_id }}</td>
                        <td>
                            {{ $faculty->first_name }}
                            @if($faculty->middle_name) {{ $faculty->middle_name }} @endif
                            {{ $faculty->last_name }}
                        </td>
                        <td>{{ $faculty->department ? $faculty->department->name : 'N/A' }}</td>
                        <td class="status">
                            <span class="badge {{ strtolower($faculty->status) == 'active' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($faculty->status) }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="editFaculty({{ $faculty }})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('faculties.destroy', $faculty->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this faculty?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No faculties found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Overlay & Modal -->
<div id="facultyOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:999;"></div>

<div id="facultyForm" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); width:700px; background:#fff; z-index:1000; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.3); overflow-y:auto; max-height:90vh;">
    <h4 id="facultyFormTitle">Add Faculty</h4>
    <form id="facultyFormElement" method="POST" action="{{ route('faculties.store') }}">
    @csrf
    <input type="hidden" name="_method" id="facultyFormMethod" value="POST">

    <!-- Add this hidden input -->
    <input type="hidden" name="email" value="noemail@example.com">


        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Faculty ID *</label>
                <input type="text" name="faculty_id" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">First Name *</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Middle Name</label>
                <input type="text" name="middle_name" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Last Name *</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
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
            <select name="status" class="form-select">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-dark" id="facultySubmitBtn">Save</button>
            <button type="button" class="btn btn-secondary" onclick="toggleFacultyForm()">Cancel</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function toggleFacultyForm() {
    const form = document.getElementById('facultyForm');
    const overlay = document.getElementById('facultyOverlay');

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

document.getElementById('facultyOverlay').addEventListener('click', toggleFacultyForm);

// Edit Faculty
function editFaculty(faculty) {
    toggleFacultyForm();

    const form = document.getElementById('facultyFormElement');
    const methodInput = document.getElementById('facultyFormMethod');
    const submitBtn = document.getElementById('facultySubmitBtn');
    const formTitle = document.getElementById('facultyFormTitle');

    form.action = `/faculties/${faculty.id}`;
    methodInput.value = 'PUT';
    formTitle.innerText = 'Edit Faculty';
    submitBtn.innerText = 'Update';

    form.faculty_id.value = faculty.faculty_id;
    form.first_name.value = faculty.first_name;
    form.middle_name.value = faculty.middle_name || '';
    form.last_name.value = faculty.last_name;
    form.department_id.value = faculty.department_id;
    form.status.value = faculty.status;
}

// Live search + filter
function filterFacultyTable() {
    const searchInput = document.getElementById('facultySearchInput').value.toLowerCase().trim();
    const statusFilter = document.getElementById('facultyStatusFilter').value.toLowerCase().trim();
    const rows = document.querySelectorAll('#facultyTable tbody tr');

    rows.forEach(row => {
        const name = row.querySelectorAll('td')[1].innerText.toLowerCase().trim();
        const status = row.querySelector('.status span').innerText.toLowerCase().trim();
        const facultyId = row.querySelectorAll('td')[0].innerText.toLowerCase().trim();

        const matchesSearch = name.includes(searchInput) || facultyId.includes(searchInput);
        const matchesStatus = !statusFilter || status === statusFilter;

        row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
    });
}

document.getElementById('facultyStatusFilter').addEventListener('change', filterFacultyTable);
</script>
@endpush
