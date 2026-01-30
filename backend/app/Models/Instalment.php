<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instalment extends Model
{
    public $guarded = [];

    public function available_month() {
        return $this->belongsToMany(Month::class, 'month_instalment');
    }
    
}
