@extends('layouts.app')

@section('title', 'Consultation')

@push('styles')
<style>
  .page-header {
    background-color: #f8f9fa;
    padding: 40px 0;
    text-align: center;
    border-bottom: 1px solid #dee2e6;
  }

  .page-header h2 {
    font-size: 2.2rem;
  }

  .consultation-form {
    padding: 60px 0;
  }

  .form-section {
    background: white;
    border-radius: 1rem;
    padding: 40px;
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.05);
  }

  textarea.form-control {
    height: 150px;
    resize: none;
  }
</style>
@endpush

@section('content')

<!-- Page Title Header -->
<section class="page-header">
  <div class="container">
    <div class="d-flex flex-column justify-content-center align-items-center" style="min-height: 160px;">
      <h2 class="fw-bold text-dark mb-2">AI Health Consultation</h2>
      <p class="text-muted">Fill out your details and symptoms to receive an instant AI-generated prescription. All fields marked with * are mandatory.</p>
    </div>
  </div>
</section>

<!-- Consultation Form Section -->
<section class="consultation-form">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="form-section">
          <form method="POST" action="{{ route('consultation.submit') }}">
            @csrf

            <!-- Patient Details -->
            <h5 class="fw-bold mb-3 text-primary">Patient Information</h5>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Full Name *</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <div class="col-md-3 mb-3">
                <label for="age" class="form-label">Age *</label>
                <input type="number" id="age" name="age" class="form-control" value="{{ old('age') }}" required>
                @error('age')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <div class="col-md-3 mb-3">
                <label class="form-label">Gender *</label>
                <select name="gender" class="form-select" required>
                  <option value="">Select Gender</option>
                  <option {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                  <option {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                  <option {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('gender')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="bp" class="form-label">Blood Pressure (Optional)</label>
                <input type="text" id="bp" name="bp" class="form-control" placeholder="e.g., 120/80" value="{{ old('bp') }}">
                @error('bp')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <div class="col-md-6 mb-3">
                <label for="sugar" class="form-label">Sugar Level (Optional)</label>
                <input type="text" id="sugar" name="sugar" class="form-control" placeholder="e.g., 98 mg/dL" value="{{ old('sugar') }}">
                @error('sugar')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>
            </div>

            <hr class="my-4" />

            <!-- Symptom Details -->
            <h5 class="fw-bold mb-3 text-primary">Symptom Description</h5>
            <p class="text-muted">Describe your symptoms in simple language. Mention how long you've had them and any associated issues.</p>

            <div class="mb-4">
              <textarea id="symptoms" name="symptoms" class="form-control" placeholder="e.g., I have been experiencing mild chest pain and shortness of breath for the past 2 days..." required>{{ old('symptoms') }}</textarea>
              @error('symptoms')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>

            <!-- Medical Disclaimer -->
            <div class="alert alert-warning mb-4" role="alert">
              <strong>Note:</strong> This AI-generated prescription is for informational purposes only. For serious medical concerns, please consult a licensed doctor.
            </div>

            <div class="text-end">
              <button type="submit" class="btn btn-primary px-5">Generate Prescription</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

@if(session('htmlContent'))
  <!-- Gemini Result Modal -->
  <div class="modal fade" id="geminiResultModal" tabindex="-1" aria-labelledby="geminiResultLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="geminiResultLabel">AI-Generated Prescription</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          {!! session('htmlContent') !!}
        </div>
      </div>
    </div>
  </div>

  <!-- Trigger modal with script -->
  @push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var geminiModal = new bootstrap.Modal(document.getElementById('geminiResultModal'));
      geminiModal.show();
    });
  </script>
  @endpush
@endif

@endsection