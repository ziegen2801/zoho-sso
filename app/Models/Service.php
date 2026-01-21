<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;


class Service extends Model
{
    use HasFactory;

    protected $fillable = ['car_id','service_type','cost'];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
