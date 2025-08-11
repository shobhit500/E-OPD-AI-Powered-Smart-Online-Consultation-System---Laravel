<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title') Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">Admin Panel</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link {{ Route::currentRouteName() === 'dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link {{ Route::currentRouteName() === 'prescriptions' ? 'active' : '' }}" href="{{ route('admin.prescriptions') }}">Prescriptions</a></li>
          <li class="nav-item"><a class="nav-link {{ Route::currentRouteName() === 'contact-queries' ? 'active' : '' }}" href="{{ route('admin.contacts') }}">Contact Queries</a></li>
          <li class="nav-item"><a class="nav-link {{ Route::currentRouteName() === 'manage-content' ? 'active' : '' }}" href="{{ route('admin.content') }}">Manage Content</a></li>
        </ul>
        <span class="navbar-text text-white">Welcome, Admin</span>
      </div>
    </div>
  </nav>

  <!-- Dashboard Content -->
  @yield('content')

  <!-- Footer -->
  <footer class="bg-light py-3 text-center">
    <div class="container">
      <small class="text-muted">© 2025 CodingClave Development LLP. All rights reserved.</small>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>