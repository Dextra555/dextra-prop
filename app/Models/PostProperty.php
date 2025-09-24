<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostProperty extends Model
{
    use HasFactory;
    protected $table = 'post_properties';
    protected $fillable = [
        'title', 'name', 'email', 'mobile', 'city', 'property_purpose', 'property_category', 'property_type', 'date', 'status',
    ];
}
