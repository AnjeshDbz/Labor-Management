<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advance extends Model
{
    protected $fillable = [
        'labour_id',
        'amount',
        'date',
        'remarks',
    ];

    public function labour()
    {
        return $this->belongsTo(Labour::class);
    }
}
