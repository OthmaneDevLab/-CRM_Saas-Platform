<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadNote extends Model
{
    protected $fillable = [
        'company_id','lead_id','user_id','note'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

