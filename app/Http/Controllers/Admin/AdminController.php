<?php

namespace App\Http\Controllers\Admin;

use App\Models\Music;
use App\Models\Video;
use App\Models\Contact;
use App\Models\Category;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    public function dashboard()
    {

        $totalMusic = Music::count();
        $totalVideos = Video::count();
        $totalContacts = Contact::count();
        $contacts = Contact::latest()->paginate(10); // pagination

        return view('admin.dashboard',compact('totalMusic', 'totalVideos', 'totalContacts', 'contacts'));

    }


}
