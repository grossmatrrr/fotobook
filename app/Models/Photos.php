<?php

namespace App\Models;

use App\Models\Profiles;
use Illuminate\Database\Eloquent\Model;

class Photos extends Model
{
    protected $guarded = [];


    public function profiles() {
        return $this->belongsTo(Profiles::class);
    }

}
