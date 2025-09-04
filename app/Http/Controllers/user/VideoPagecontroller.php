<?php

namespace App\Http\Controllers\user;

use App\Models\Video;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VideoPagecontroller extends Controller
{
    public function index()
    {
        // Latest 8 videos
        $videos = Video::latest()->take(100)->get();
        return view('user.video', compact('videos'));
    }
}
