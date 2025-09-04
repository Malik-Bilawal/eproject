@extends('admin.layouts.master')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Video</h2>

    <form action="{{ route('admin.video.update', $video->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Video Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $video->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $video->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="singer" class="form-label">Artist / Creator</label>
            <input type="text" class="form-control" id="singer" name="singer" value="{{ old('singer', $video->singer) }}" required>
        </div>

        <div class="mb-3">
            <label for="video_file" class="form-label">Video File</label>
            <input type="file" class="form-control" id="video_file" name="video_file" accept="video/*">

            @if($video->video_file)
                <p class="mt-2 mb-0">Current Video:</p>
                <video width="320" height="180" controls class="mt-1">
                    <source src="{{ asset('storage/' . $video->video_file) }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            @endif
        </div>

        <button type="submit" class="btn btn-success">Update Video</button>
    </form>
</div>
@endsection
