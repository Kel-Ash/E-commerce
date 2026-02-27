<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;





class Categories extends Model
{
     use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'image',
        'is-active',
    ];
    
    public function products() {
        return $this->hasMany(Products::class);
    }
}
