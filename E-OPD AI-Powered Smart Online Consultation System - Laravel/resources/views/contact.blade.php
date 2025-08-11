@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

<!-- Page Header -->
<section class="page-header">
  <div class="container text-center py-5">
    <h2 class="fw-bold">Contact Us</h2>
    <p class="text-muted">We'd love to hear from you. Reach out for any queries or support.</p>
  </div>
</section>

<!-- Contact Form and Info -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-5">
      <!-- Contact Form -->
      <div class="col-md-7">
        <div class="bg-white p-4 rounded shadow-sm">
          <h4 class="mb-4 fw-bold">Send Us a Message</h4>
          <form method="POST" action="{{ route('contact.send') }}">
            @csrf
            @if(session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="mb-3">
              <label for="name" class="form-label">Your Name *</label>
              <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
              @error('name')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Your Email *</label>
              <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
              @error('email')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Your Message *</label>
              <textarea class="form-control" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
              @error('message')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
          </form>
        </div>
      </div>

      <!-- Contact Details -->
      <div class="col-md-5">
        <div class="p-4 bg-white rounded shadow-sm">
          <h4 class="fw-bold mb-3">Get in Touch</h4>
          <p class="mb-2"><i class="bi bi-geo-alt-fill me-2 text-primary"></i> CodingClave Development LLP, Lucknow, India</p>
          <p class="mb-2"><i class="bi bi-telephone-fill me-2 text-primary"></i> +91 7007833314</p>
          <p class="mb-2"><i class="bi bi-envelope-fill me-2 text-primary"></i> support@codingclave.com</p>
          <p class="mb-0"><i class="bi bi-globe me-2 text-primary"></i> www.codingclave.com</p>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection