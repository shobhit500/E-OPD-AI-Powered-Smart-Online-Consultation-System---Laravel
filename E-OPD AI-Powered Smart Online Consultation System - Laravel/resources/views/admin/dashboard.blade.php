@extends('admin.master')
@section('title', 'Dashboard')
@section('content')
<section class="container py-5">
    <div class="row text-center">
      <div class="col-12 mb-4">
        <h2 class="fw-bold">Admin Dashboard</h2>
        <p class="text-muted">Monitor activity and manage the E-OPD platform from here.</p>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm p-4">
          <div class="card-body">
            <h5>Total Prescriptions</h5>
            <h2 class="text-primary fw-bold">{{ $totalPrescriptions }}</h2>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm p-4">
          <div class="card-body">
            <h5>Contact Messages</h5>
            <h2 class="text-success fw-bold">{{ $totalContacts }}</h2>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm p-4">
          <div class="card-body">
            <h5>Manage Website Content</h5>
            <a href="{{ route('admin.content') }}" class="btn btn-outline-primary mt-2">Open Editor</a>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection