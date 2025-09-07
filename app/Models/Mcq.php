<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mcq extends Model
{
    //
    function Quiz(){
        return $this->belongsTo(Quiz::class);
    }
}
