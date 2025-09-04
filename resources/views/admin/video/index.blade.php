@extends('admin.layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>All Videos</h2>
    <a href="{{ route('admin.video.create') }}" class="btn btn-primary">Add Video</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Singer</th>
                <th>Category</th>
                <th>Video</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($videos as $index => $video)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $video->title }}</td>
                    <td>{{ $video->singer }}</td>
                    <td>{{ ucfirst($video->category) }}</td>
                    <td>
                        @if($video->video_file)
                            <video width="200" height="120" controls>
                                <source src="{{ asset('storage/' . $video->video_file) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.video.edit', $video->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.video.destroy', $video->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No videos found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
