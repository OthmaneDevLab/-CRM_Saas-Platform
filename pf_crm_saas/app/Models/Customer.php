<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'company_id',
        'name',
        'email',
        'phone',
        'address',
        'notes'
    ];

    public function company() {
        return $this->belongsTo(Company::class);
    }
    public function notes() {
    return $this->hasMany(CustomerNote::class);
}

public function tags() {
    return $this->belongsToMany(Tag::class,'customer_tag');
}

public function attachments() {
    return $this->hasMany(CustomerAttachment::class);
}

public function timelines() {
    return $this->hasMany(CustomerTimeline::class);
}

}

