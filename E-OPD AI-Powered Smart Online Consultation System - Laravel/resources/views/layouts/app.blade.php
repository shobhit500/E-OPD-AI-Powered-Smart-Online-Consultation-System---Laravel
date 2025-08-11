<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>E-OPD | @yield('title', 'AI-Powered Healthcare')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
    }

    .icon-card {
      border: none;
      border-radius: 1rem;
      padding: 2rem;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
      transition: transform 0.3s ease-in-out;
    }

    .icon-card:hover {
      transform: translateY(-8px);
    }

    .icon-card i {
      font-size: 2.5rem;
      color: #0d6efd;
      margin-bottom: 1rem;
    }

    .testimonial {
      background: #f8f9fa;
      padding: 60px 0;
    }

    .testimonial-card {
      background: white;
      border-radius: 1rem;
      padding: 1.5rem;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
    }

    .split-cta {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      background: #0d6efd;
      color: white;
      padding: 50px 0;
    }

    .split-cta .text, .split-cta .action {
      flex: 1 1 50%;
      padding: 20px 40px;
    }

    footer {
      background: #212529;
      color: white;
      padding: 30px 0;
    }

    footer a {
      color: #adb5bd;
      margin-right: 15px;
      text-decoration: none;
    }

    footer a:hover {
      color: white;
    }

    @stack('styles')
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">E-OPD</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/consultation') }}">Start Consultation</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
        <li class="nav-item"><a class="nav-link btn btn-primary text-white ms-3 px-3" href="{{ route('login') }}">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Page Content -->
<main>
  @yield('content')
</main>

<!-- Footer -->
<footer class="text-center mt-5">
  <div class="container">
    <div class="mb-3">
      <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
      <a href="{{ url('/terms-and-conditions') }}">Terms & Conditions</a>
    </div>
    <p class="mb-0">&copy; {{ date('Y') }} E-OPD by CodingClave Development LLP. All rights reserved.</p>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>