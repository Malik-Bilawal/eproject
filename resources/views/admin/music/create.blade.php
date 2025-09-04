@extends('admin.layouts.master') <!-- assuming master.blade.php is in admin/layouts -->

@section('content')
<div class="container">
    <h2 class="mb-4">Add New Music</h2>

    <form action="{{ route('admin.music.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Music Title -->
        <div class="mb-3">
            <label for="title" class="form-label">Music Title</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Enter music title" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter description"></textarea>
        </div>

        <!-- Singer -->
        <div class="mb-3">
            <label for="singer" class="form-label">Singer / Artist</label>
            <input type="text" class="form-control" id="singer" name="singer" placeholder="Enter singer name" required>
        </div>

        <!-- Category -->



        <!-- Audio File -->
        <div class="mb-3">
            <label for="audio_file" class="form-label">Audio File</label>
            <input type="file" class="form-control" id="audio_file" name="audio_file" accept="audio/*" required>
        </div>

        <!-- Cover Image -->
        <div class="mb-3">
            <label for="cover_image" class="form-label">Cover Image</label>
            <input type="file" class="form-control" id="cover_image" name="cover_image" accept="image/*" required>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Add Music</button>
    </form>
</div>
@endsection
