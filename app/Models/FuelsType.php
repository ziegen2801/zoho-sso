<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FuelsType extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $fillable = [
        'fuel_name',
        'description',
    ];
    public $timestamps = false;


}
