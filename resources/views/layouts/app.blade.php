<!doctype html>
<html lang="en">
<head>
    <!-- Existing head content... -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">  <!-- Add Bootstrap Icons -->
    @stack('styles')
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>SFPS - @yield('title')</title>
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
  html, body {
    height: 100%;
    width: 100%;
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: #e9e9e9;
    color: #222;
    overflow: hidden; /* prevent body scrollbars */
  }

  .app-wrapper {
    display: flex;
    height: 100vh;
    width: 100vw;
    margin: 0;
    overflow: hidden; /* ensures layout stays full screen */
  }

  .sidebar {
    width: 220px;
    background: #111;
    color: white;
    padding: 20px;
    border-right: 1px solid rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
  }

  .sidebar h3 {
    margin: 0 0 20px;
    font-size: 18px;
    text-align: center;
  }

  .menu {
    flex: 1;
    overflow-y: auto;
  }

  .menu a {
    display: flex;
    align-items: center;
    color: #fff;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 6px;
    text-decoration: none;
    transition: background 0.2s;
  }

  .menu a i {
    margin-right: 10px;
  }

  .menu a:hover {
    background: #222;
  }

  .menu a.active {
    background: #000;
  }

  .content {
    flex: 1;
    padding: 30px;
    overflow-y: auto;
    background: #f6f6f6;
    height: 100vh;
  }

  .header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
  }

  .logout-btn {
    background: #d33;
    color: white;
    border: none;
    padding: 8px 14px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    transition: background 0.2s;
  }

  .logout-btn:hover {
    background: #b22;
  }

  .card-row {
    display: flex;
    gap: 16px;
    margin-bottom: 18px;
    flex-wrap: wrap;
  }

  .card {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 18px;
    flex: 1;
    min-width: 200px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
  }

  .small { font-size: 12px; color: #666; }
  .big-num { font-size: 28px; font-weight: 700; }

  .panel {
    border-radius: 8px;
    border: 1px solid #e1e1e1;
    padding: 14px;
    background: #fff;
  }

  .badge {
    padding: 6px 10px;
    border-radius: 999px;
    font-size: 12px;
    color: white;
}

  /* Active badge */
  .badge.bg-success {
    background-color: #26c281 !important; /* green */
    color: #fff !important;
  }

  /* Inactive badge */
  .badge.bg-secondary {
    background-color: #d33 !important; /* red */
    color: #fff !important;
  }

  .recent-list {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .recent-list li {
    padding: 8px 0;
    border-bottom: 1px dashed #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
</style>

  @stack('styles')
</head>

<body>
  <div class="app-wrapper" role="main">
    <aside class="sidebar">
      <h3>SFPMS</h3>
      <div class="menu">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
          <i class="bi bi-house-door"></i> Dashboard
        </a>
        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.index') ? 'active' : '' }}">
          <i class="bi bi-person-fill"></i> Students
        </a>
        <a href="{{ route('faculties.index') }}" class="{{ request()->routeIs('faculties.*') ? 'active' : '' }}">
          <i class="bi bi-person-workspace"></i> Faculty
        </a>
        <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
          <i class="bi bi-book-fill"></i> Courses
        </a>
        <a href="{{ route('reports') }}" class="{{ request()->routeIs('reports') ? 'active' : '' }}">
          <i class="bi bi-bar-chart-line-fill"></i> Reports
        </a>
        <a href="{{ route('settings') }}" class="{{ request()->routeIs('settings') ? 'active' : '' }}">
          <i class="bi bi-gear-fill"></i> Settings
        </a>
      </div>
    </aside>

    <main class="content">
      <div class="header">
        <h2>Student & Faculty Profile Management System</h2>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="logout-btn">Logout</button>
        </form>
      </div>

      @yield('content')
    </main>
  </div>
@stack('scripts')
</body>
</html>
