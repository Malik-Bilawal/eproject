@extends('admin.layouts.master')

@section('content')
<h1>Welcome to SOUND Admin Dashboard</h1>
<p>This is your central panel to manage Music, Videos, Categories, Users, and Website Settings.</p>

<!-- Add Music / Video Buttons -->
<div class="my-4">
  <a href="{{ route('admin.music.create') }}" class="btn btn-primary btn-add">Add Music</a>
  <a href="{{ route('admin.video.create') }}" class="btn btn-success btn-add">Add Video</a>
</div>

<!-- Dashboard Cards -->
<div class="row mt-4 g-4">
  <div class="col-md-3">
    <div class="card text-white bg-primary">
      <div class="card-body d-flex flex-column justify-content-center align-items-center">
        <h5 class="card-title">Total Music</h5>
        <p class="card-text fs-4">{{ $totalMusic ?? 0 }}</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white bg-success">
      <div class="card-body d-flex flex-column justify-content-center align-items-center">
        <h5 class="card-title">Total Videos</h5>
        <p class="card-text fs-4">{{ $totalVideos }}</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
  <div class="card text-white bg-danger">
    <div class="card-body d-flex flex-column justify-content-center align-items-center">
      <h5 class="card-title">Total Contacts</h5>
      <p class="card-text fs-4">{{ $totalContacts ?? 0 }}</p>
    </div>
  </div>
</div>

  <div class="col-md-3">
    <div class="card text-white bg-info">
      <div class="card-body d-flex flex-column justify-content-center align-items-center">
        <h5 class="card-title">Total Categories</h5>
        <p class="card-text fs-4">{{ $totalCategories ?? 2 }}</p>
      </div>
    </div>
  </div>
</div>


<h2 class="mb-4" style="margin-top:50px;">Contact Form Submissions</h2>

<div class="card shadow">
  <div class="card-body">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Message</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse($contacts as $key => $contact)
          <tr>
            <td>{{ $contacts->firstItem() + $key }}</td>
            <td>{{ $contact->name }}</td>
            <td>{{ $contact->email }}</td>
            <td>{{ Str::limit($contact->message, 50) }}</td>
            <td>{{ $contact->created_at->format('d M Y, h:i A') }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center text-muted">No contacts found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <div class="mt-3">
      {{ $contacts->links() }}
    </div>
  </div>
</div>
@endsection

@push("script")
<script>
    function updateCounts() {
        fetch("{{ url('/admin/dashboard-counts') }}")
            .then(response => response.json())
            .then(data => {
                document.getElementById("musicCount").innerText = data.music;
                document.getElementById("videoCount").innerText = data.videos;
                document.getElementById("contactCount").innerText = data.contacts;
                document.getElementById("categoryCount").innerText = data.categories;
            });
    }

    // Update every 5 seconds
    setInterval(updateCounts, 5000);
    updateCounts(); // Initial call
</script>

@endpush