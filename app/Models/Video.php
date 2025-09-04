<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


    class Video extends Model
    {
        use HasFactory;
    
        protected $table = 'videos'; // ensure table name correct
    
        protected $fillable = [
            'title',
            'singer',
            'description',
            'video_file',
        ];
    }
