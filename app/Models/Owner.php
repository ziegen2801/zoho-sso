<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Owner extends Model
{
    use HasFactory;

    protected $fillable = ['name','phone','car_id'];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
