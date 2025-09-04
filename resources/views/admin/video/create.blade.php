@extends('admin.layouts.master')

@section('content')
<div class="container">
    <h2 class="mb-4">Add New Video</h2>

    <form action="{{ route('admin.video.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Video Title -->
        <div class="mb-3">
            <label for="title" class="form-label">Video Title</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Enter video title" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter description"></textarea>
        </div>

        <!-- Singer / Artist -->
        <div class="mb-3">
            <label for="artist" class="form-label">Artist / Creator</label>
            <input type="text" class="form-control" id="artist" name="singer" placeholder="Enter artist/creator name" required>
        </div>


        <!-- Video File -->
        <div class="mb-3">
            <label for="video_file" class="form-label">Video File</label>
            <input type="file" class="form-control" id="video_file" name="video_file" accept="video/*" required>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Add Video</button>
    </form>
</div>
@endsection
