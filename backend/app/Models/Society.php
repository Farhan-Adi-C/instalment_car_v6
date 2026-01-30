<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;


class Society extends Authenticatable
{
    public $guarded = [];

    public function regional() {
        return $this->belongsTo(Regional::class);
    }
}
