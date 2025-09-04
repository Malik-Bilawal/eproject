<?php

namespace App\Http\Controllers\User;

use App\Models\Song;
use App\Models\Music;
use App\Models\Video;
use App\Http\Controllers\Controller;

class DashBoardController extends Controller
{
    public function index()
    {
      
        $music = Music::latest()->take(6)->get();
        $videos = Video::latest()->take(3)->get();

        return view('user.welcome', compact('music', 'videos'));
    }
}

