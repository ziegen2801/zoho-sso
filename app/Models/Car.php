<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Owner;
use App\Models\Service;

class Car extends Model
{
    use HasFactory;

    protected $fillable = ['name','brand','year','price'];

    public function owner()
    {
        return $this->hasOne(Owner::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}
