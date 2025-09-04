<?php

namespace App\Http\Controllers\Admin;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{

    public function index()
    {
        $videos = Video::all();
        return view('admin.video.index', compact('videos'));
    }
    
    public function create()
    {
        return view('admin.video.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'singer'      => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_file'  => 'nullable|mimes:mp4,mov,avi,mkv|max:51200',
        ]);
    
        $video = Video::create([
            'title'       => $request->title,
            'singer'      => $request->singer,
            'description' => $request->description,
            'category'    => 'video',
        ]);
    
        if ($request->hasFile('video_file')) {
            $folderPath = 'uploads/videos/' . $video->id;
            $videoPath = $request->file('video_file')->store($folderPath, 'public');
            $video->video_file = $videoPath;
            $video->save();
        }
    
        return redirect()->route('admin.video.index')->with('success', 'Video added successfully!');
    }
    
    public function edit(Video $video)
    {
        return view('admin.video.edit', compact('video'));
    }
    
    public function update(Request $request, Video $video)
    {
        // dd($request->all());
        $request->validate([
            'title'       => 'required|string|max:255',
            'singer'      => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_file'  => 'nullable|mimes:mp4,mov,avi,mkv|max:51200',
        ]);
    
        $video->title       = $request->title;
        $video->singer      = $request->singer;
        $video->description = $request->description;
        $video->category    = 'video';
    
        $folderPath = 'public/uploads/videos/' . $video->id;
    
        if ($request->hasFile('video_file')) {
            if ($video->video_file && Storage::exists($video->video_file)) {
                Storage::delete($video->video_file);
            }
            $video->video_file = $request->file('video_file')->store($folderPath);
        }
    
        $video->save();
    
        return redirect()->route('admin.video.index')->with('success', 'Video updated successfully!');
    }
    
    public function destroy(Video $video)
    {
        if ($video->video_file && Storage::exists($video->video_file)) {
            Storage::delete($video->video_file);
        }
        $video->delete();
        return redirect()->route('admin.video.index')->with('success', 'Video deleted successfully!');
    }
    
}
