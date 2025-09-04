<?php

namespace App\Http\Controllers\User;

use App\Models\Music;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MusicPageController extends Controller
{
    public function index()
    {
        // Latest 8 tracks
        $tracks = Music::latest()->take(8)->get();
        return view('user.music', compact('tracks'));
    }
}
