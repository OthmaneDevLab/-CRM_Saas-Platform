<?php

namespace App\Models;

use App\Models\LeadNote;
use App\Models\LeadTimeline;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lead extends Model
{
    protected $fillable = [
        'company_id','name','email','phone',
        'source','status','assigned_to','created_by'
    ];

    public function notes()
    {
        return $this->hasMany(LeadNote::class);
    }

    public function timelines()
    {
        return $this->hasMany(LeadTimeline::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}

