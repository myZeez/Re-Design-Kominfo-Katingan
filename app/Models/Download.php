<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    protected $fillable = [
        'title',
        'category',
        'file_type',
        'file_size',
        'published_at',
        'download_count',
        'summary',
    ];

    protected $casts = [
        'published_at' => 'date',
    ];
}
