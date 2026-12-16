<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grids extends Model
{
    protected $guarded = [];

    public function profile() {
        return $this->belongsTo(Profiles::class);
    }
}
