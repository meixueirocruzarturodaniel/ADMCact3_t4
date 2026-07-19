<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinko extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function dueno()
    {
        return $this->belongsTo(Dueno::class);
    }

    public function delitos()
    {
        return $this->belongsToMany(Delito::class);
    }
}