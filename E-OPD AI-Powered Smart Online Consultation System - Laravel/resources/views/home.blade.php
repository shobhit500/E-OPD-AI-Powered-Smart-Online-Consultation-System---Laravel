@extends('layouts.app')
@section('title', 'Home')
@section('content')

<!-- Hero Section -->
<section class="hero text-white text-center d-flex align-items-center" style="background: linear-gradient(135deg, #0d6efd, #66c4ff); padding: 100px 0;">
  <div class="container">
    <h1 class="display-5 fw-bold">Welcome to E-OPD</h1>
    <p class="lead mb-4">AI-powered consultations at your fingertips. Fast, secure, and accurate.</p>
    <a href="{{ url('/consultation') }}" class="btn btn-light btn-lg">Start Consultation</a>
  </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row text-center g-4">
      <div class="col-md-4">
        <div class="icon-card">
          <i class="bi bi-robot"></i>
          <h5 class="mt-3">Gemini AI Engine</h5>
          <p>Backed by Gemini AI for high-quality symptom analysis and prescription suggestions.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="icon-card">
          <i class="bi bi-file-earmark-medical"></i>
          <h5 class="mt-3">Instant Prescription</h5>
          <p>Fill in your symptoms and receive a downloadable prescription immediately.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="icon-card">
          <i class="bi bi-shield-check"></i>
          <h5 class="mt-3">Privacy Focused</h5>
          <p>We don’t store your data. All consultations are secure and temporary.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="split-cta">
  <div class="text">
    <h2 class="fw-bold">Start Your Consultation Now</h2>
    <p class="lead">Get AI-generated suggestions from your symptoms in less than 30 seconds.</p>
  </div>
  <div class="action text-center">
    <a href="{{ url('/consultation') }}" class="btn btn-light btn-lg">Start Now</a>
  </div>
</section>

<!-- How It Works Section -->
<section class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">How It Works</h2>
    <div class="row g-4 text-center">
      <div class="col-md-3">
        <div class="icon-card">
          <i class="bi bi-person-fill"></i>
          <h6 class="mt-2 fw-bold">Step 1</h6>
          <p>Enter patient details like name, age, gender, and optional vitals.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="icon-card">
          <i class="bi bi-chat-left-text"></i>
          <h6 class="mt-2 fw-bold">Step 2</h6>
          <p>Describe symptoms using simple words and submit the form.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="icon-card">
          <i class="bi bi-cpu"></i>
          <h6 class="mt-2 fw-bold">Step 3</h6>
          <p>Gemini AI processes your input and generates a smart prescription.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="icon-card">
          <i class="bi bi-download"></i>
          <h6 class="mt-2 fw-bold">Step 4</h6>
          <p>Download or view your AI-based medical prescription instantly.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials Section -->
<section class="testimonial">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">What Users Say</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="testimonial-card">
          <p>“E-OPD helped me get medical suggestions at night when no doctor was available.”</p>
          <h6 class="fw-bold mt-3">– Anjali, Final Year Student</h6>
        </div>
      </div>
      <div class="col-md-4">
        <div class="testimonial-card">
          <p>“Our college project became top-rated because of this real-time consultation model.”</p>
          <h6 class="fw-bold mt-3">– Rohan, BCA Student</h6>
        </div>
      </div>
      <div class="col-md-4">
        <div class="testimonial-card">
          <p>“This platform is a game changer. It's like having a mini doctor in your pocket.”</p>
          <h6 class="fw-bold mt-3">– Dr. Meena, Project Guide</h6>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection