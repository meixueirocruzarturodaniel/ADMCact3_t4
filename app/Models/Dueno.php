<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dueno extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function pinkos()
    {
        return $this->hasMany(Pinko::class);
    }
}