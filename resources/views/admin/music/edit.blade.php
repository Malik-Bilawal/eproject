@extends('admin.layouts.master')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Music</h2>

    <form action="{{ route('admin.music.update', $music->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Music Title -->
        <div class="mb-3">
            <label for="title" class="form-label">Music Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $music->title) }}" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $music->description) }}</textarea>
        </div>

        <!-- Singer -->
        <div class="mb-3">
            <label for="singer" class="form-label">Singer / Artist</label>
            <input type="text" class="form-control" id="singer" name="singer" value="{{ old('singer', $music->singer) }}" required>
        </div>

     

        <!-- Audio File -->
        <div class="mb-3">
            <label for="audio_file" class="form-label">Audio File</label>
            @if($music->audio_file)
                <p>Current File: <a href="{{ asset('storage/' . $music->audio_file) }}" target="_blank">Listen</a></p>
            @endif
            <input type="file" class="form-control" id="audio_file" name="audio_file" accept="audio/*">
            <small class="text-muted">Leave empty to keep current audio.</small>
        </div>

        <!-- Cover Image -->
        <div class="mb-3">
            <label for="cover_image" class="form-label">Cover Image</label>
            @if($music->cover_image)
                <p>Current Image:</p>
                <img src="{{ asset('storage/' . $music->cover_image) }}" alt="Cover" width="100" class="mb-2 rounded">
            @endif
            <input type="file" class="form-control" id="cover_image" name="cover_image" accept="image/*">
            <small class="text-muted">Leave empty to keep current image.</small>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Update Music</button>
    </form>
</div>
@endsection
