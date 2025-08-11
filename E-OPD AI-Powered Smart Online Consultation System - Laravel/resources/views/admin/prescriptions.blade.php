@extends('admin.master')
@section('title', 'Prescriptions')
@section('content')
<section class="container py-5">
  <div class="row mb-4">
    <div class="col-12 text-center">
      <h2 class="fw-bold">Generated Prescriptions</h2>
      <p class="text-muted">Below is the list of prescriptions generated through the E-OPD system.</p>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Patient Name</th>
          <th>Age</th>
          <th>Gender</th>
          <th>Symptoms</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($prescriptions as $index => $prescription)
        <tr>
          <td>{{ $prescriptions->firstItem() + $index }}</td>
          <td>{{ $prescription->name }}</td>
          <td>{{ $prescription->age }}</td>
          <td>{{ ucfirst($prescription->gender) }}</td>
          <td>{{ \Illuminate\Support\Str::limit($prescription->symptoms, 40) }}</td>
          <td>{{ $prescription->created_at->format('d M Y, h:i A') }}</td>
          <td>
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#responseModal{{ $prescription->id }}">
              View
            </button>
          </td>
        </tr>
        <!-- Modal for prescription ID {{ $prescription->id }} -->
        <div class="modal fade" id="responseModal{{ $prescription->id }}" tabindex="-1" aria-labelledby="responseModalLabel{{ $prescription->id }}" aria-hidden="true">
          <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="responseModalLabel{{ $prescription->id }}">Prescription Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                {!! $prescription->response !!}
              </div>
            </div>
          </div>
        </div>
        @empty
        <tr>
          <td colspan="7" class="text-center">No prescriptions found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">
    {{ $prescriptions->links() }}
  </div>

</section>

@endsection