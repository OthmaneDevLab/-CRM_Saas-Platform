<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadTimeline extends Model
{
    protected $fillable = [
        'company_id','lead_id','user_id','action','meta'
    ];

    protected $casts = [
        'meta' => 'array'
    ];
}

