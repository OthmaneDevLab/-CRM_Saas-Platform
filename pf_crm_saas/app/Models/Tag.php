<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['company_id','name'];

    public function customers() {
        return $this->belongsToMany(Customer::class,'customer_tag');
    }
}
