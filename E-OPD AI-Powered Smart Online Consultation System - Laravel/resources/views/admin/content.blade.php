@extends('admin.master')
@section('title', 'Manage Hospital & Doctor Info')
@section('content')
<section class="container py-5">
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif
  <div class="row mb-4">
    <div class="col-12 text-center">
      <h2 class="fw-bold">Manage Hospital & Doctor Details</h2>
      <p class="text-muted">Update the static information that is used in the prescription generation prompt.</p>
    </div>
  </div>

  <form action="{{ route('admin.content.update') }}" method="POST" class="row g-4">
    @csrf
    <div class="col-md-6">
      <label class="form-label">Hospital Name</label>
      <input type="text" name="hospital_name" class="form-control" value="{{ old('hospital_name', $content->hospital_name ?? '') }}">
    </div>
    <div class="col-md-6">
      <label class="form-label">Doctor Name</label>
      <input type="text" name="doctor_name" class="form-control" value="{{ old('doctor_name', $content->doctor_name ?? '') }}">
    </div>
    <div class="col-md-6">
      <label class="form-label">Registration No</label>
      <input type="text" name="doctor_registration_no" class="form-control" value="{{ old('doctor_registration_no', $content->doctor_registration_no ?? '') }}">
    </div>
    <div class="col-md-6">
      <label class="form-label">Qualification</label>
      <input type="text" name="doctor_qualification" class="form-control" value="{{ old('doctor_qualification', $content->doctor_qualification ?? '') }}">
    </div>
    <div class="col-md-6">
      <label class="form-label">Doctor Contact</label>
      <input type="text" name="doctor_contact" class="form-control" value="{{ old('doctor_contact', $content->doctor_contact ?? '') }}">
    </div>
    <div class="col-12 text-center">
      <button type="submit" class="btn btn-primary px-5">Update</button>
    </div>
  </form>
</section>
@endsection