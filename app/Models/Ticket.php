<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_code',
        'type',
        'category',
        'applicant_name',
        'agency_unit',
        'email',
        'phone',
        'subject',
        'description',
        'target_date',
        'attachment_path',
        'status',
        'admin_note',
    ];

    protected $casts = [
        'target_date' => 'date',
    ];
}
