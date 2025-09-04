<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Music;
use Illuminate\Support\Facades\Storage;

class MusicController extends Controller
{
    public function index()
    {
        $musics = Music::latest()->get(); 
        return view('admin.music.index', compact('musics'));
    }


    public function create()
    {
        return view('admin.music.create'); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'singer'      => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'audio_file'  => 'nullable|mimes:mp3,wav,ogg|max:10240',
        ]);
    
        $music = Music::create([
            'title'       => $request->title,
            'singer'      => $request->singer,
            'description' => $request->description,
            'category'    => 'music', 
        ]);
    
        $folderPath = 'uploads/music/' . $music->id;
    
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store($folderPath, 'public');
            $music->cover_image = $coverPath;
        }
    
        if ($request->hasFile('audio_file')) {
            $audioPath = $request->file('audio_file')->store($folderPath, 'public');
            $music->audio_file = $audioPath;
        }
    
        $music->save();
    
        return redirect()->route('admin.dashboard')->with('success', 'Music added successfully!');
    }


    public function edit(Music $music)
    {
        return view('admin.music.edit', compact('music'));
    }

    public function update(Request $request, Music $music)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'singer'      => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'audio_file'  => 'nullable|mimes:mp3,wav,ogg|max:10240',
        ]);
    
        $music->title       = $request->title;
        $music->singer      = $request->singer;
        $music->description = $request->description;
        $music->category    = 'music';
    
        $folderPath = 'uploads/music/' . $music->id;
    
        if ($request->hasFile('cover_image')) {
            if ($music->cover_image && Storage::exists($music->cover_image)) {
                Storage::delete($music->cover_image);
            }
            $coverPath = $request->file('cover_image')->store($folderPath, 'public');
            $music->cover_image = $coverPath;        }


    
        if ($request->hasFile('audio_file')) {
            if ($music->audio_file && Storage::exists($music->audio_file)) {
                Storage::delete($music->audio_file);
            }
            $audioPath = $request->file('audio_file')->store($folderPath, 'public');
            $music->audio_file = $audioPath;        }
    
        $music->save();
    
        return redirect()->route('admin.music.index')->with('success', 'Music updated successfully!');
    }
    
    public function destroy(Music $music)
{
    if ($music->cover_image && Storage::exists($music->cover_image)) {
        Storage::delete($music->cover_image);
    }

    if ($music->audio_file && Storage::exists($music->audio_file)) {
        Storage::delete($music->audio_file);
    }

    $music->delete();

    return redirect()->route('admin.music.index')->with('success', 'Music deleted successfully!');
}


    
}
