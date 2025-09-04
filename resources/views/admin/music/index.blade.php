@extends('admin.layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>All Music</h2>
    <a href="{{ route('admin.music.create') }}" class="btn btn-primary">Add Music</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Singer</th>
                <th>Category</th>
                <th>Cover</th>
                <th>Audio</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($musics as $index => $music)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $music->title }}</td>
                    <td>{{ $music->singer }}</td>
                    <td>{{ ucfirst($music->category) }}</td>
                    <td>
                        @if($music->cover_image)
                            <img src="{{ asset('storage/' . $music->cover_image) }}" alt="Cover" width="50" height="50" class="rounded">
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        @if($music->audio_file)
                            <audio controls>
                                <source src="{{ asset('storage/' . $music->audio_file) }}" type="audio/mpeg">
                                Your browser does not support the audio element.
                            </audio>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.music.edit', $music->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.music.destroy', $music->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No music found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
