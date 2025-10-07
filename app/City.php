<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $table = 'city';

    protected $fillable = ['location_id','name','status'];

    public $timestamps = false;

    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id', 'id');
    }
}


