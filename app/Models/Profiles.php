<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Profiles extends Model
{
    protected $guarded = [];

    public function photos() {
        return $this->hasMany(Photos::class);
    }

    public function grids() {
        return $this->hasMany(Grids::class);
    }
}