@extends('admin.master')
@section('title', 'Contact Queries')
@section('content')
<section class="container py-5">
  <div class="row mb-4">
    <div class="col-12 text-center">
      <h2 class="fw-bold">Contact Messages</h2>
      <p class="text-muted">Below is the list of contact messages submitted via the E-OPD website.</p>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Message</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse($contacts as $index => $contact)
        <tr>
          <td>{{ $contacts->firstItem() + $index }}</td>
          <td>{{ $contact->name }}</td>
          <td>{{ $contact->email }}</td>
          <td>{{ \Illuminate\Support\Str::limit($contact->message, 50) }}</td>
          <td>{{ $contact->created_at->format('d M Y, h:i A') }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="text-center">No contact messages found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">
    {{ $contacts->links() }}
  </div>

</section>

@endsection