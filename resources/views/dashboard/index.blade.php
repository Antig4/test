@extends('layouts.app')

@section('title','Dashboard')

@section('content')
<div style="margin-bottom:12px;">
    <div style="background:#f6f6f6;padding:16px;border-radius:8px;">
      <h3 style="margin:0;">Good afternoon, admin!</h3>
      <p class="small" style="margin:6px 0 0;">Welcome to the Student and Faculty Profile Management System. Here's what's happening today.</p>
      <p class="small" style="margin:6px 0 0;">
        <i class="bi bi-calendar-check"></i> Academic Year: 2025 - 2026
      </p>
    </div>
</div>

<div class="card-row" style="margin-bottom:12px;">
    <div class="card panel" style="flex:1;min-width:160px;">
      <div class="small" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Active Students</span>
        <i class="bi bi-person-check"></i>
      </div>
      <div class="big-num">{{ $activeStudents }}</div>
      <div class="small">+12% from last semester</div>
    </div>

    <div class="card panel" style="flex:1;min-width:160px;">
      <div class="small" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Faculty Members</span>
        <i class="bi bi-person-badge"></i>
      </div>
      <div class="big-num">{{ $facultyMembers }}</div>
      <div class="small">+2 new this month</div>
    </div>

    <div class="card panel" style="flex:1;min-width:160px;">
      <div class="small" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Active Courses</span>
        <i class="bi bi-book-half"></i>
      </div>
      <div class="big-num">{{ $activeCourses }}</div>
      <div class="small">Across {{ $departments }} departments</div>
    </div>

    <div class="card panel" style="flex:1;min-width:160px;">
      <div class="small" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Departments</span>
        <i class="bi bi-journal-text"></i>
      </div>
      <div class="big-num">{{ $departments }}</div>
      <div class="small">All Active</div>
    </div>
</div>

<div style="display:flex;gap:16px;flex-wrap:wrap;">
    <div style="flex:1;min-width:300px;">
      <div class="panel">
        <h4 style="margin:0 0 10px;">
          <i class="bi bi-person-lines-fill"></i> Recent Students
        </h4>
        <ul class="recent-list scrollable" style="max-height: 500px; overflow-y: auto;">
          @foreach($recentStudents as $s)
          <li style="padding: 8px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed #eee;">
              <div>
                  <strong>{{ $s->first_name }} 
                      @if($s->middle_name) {{ $s->middle_name }} @endif
                      {{ $s->last_name }}
                  </strong><br>
                  <small>
                      {{ $s->student_id }} - {{ $s->year_level }}<br>
                      Course: {{ $s->course->name ?? 'N/A' }}
                  </small>
              </div>
              <div>
                  <span class="badge {{ $s->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                      {{ ucfirst($s->status) ?? 'N/A' }}
                  </span>
              </div>
          </li>
          @endforeach
        </ul>
      </div>
    </div>

    <div style="flex:1;min-width:300px;">
      <div class="panel">
        <h4 style="margin:0 0 10px;">
          <i class="bi bi-bookmark-check"></i> Course Overview
        </h4>
        <ul style="list-style:none;padding:0;margin:0;">
          @foreach($coursesOverview as $c)
            <li style="padding:8px 0;border-bottom:1px dashed #eee;display:flex;justify-content:space-between;">
              <div>
                <strong>{{ $c->name }}</strong><br>
                <small class="small">{{ $c->department->name ?? '' }}</small>
              </div>
              <div><span class="badge">Active</span></div>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
</div>

@push('styles')
<style>
/* Hide scrollbars but allow scrolling */
.scrollable::-webkit-scrollbar {
    display: none; /* Chrome, Safari, Opera */
}
.scrollable {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
}
</style>
@endpush

@endsection
