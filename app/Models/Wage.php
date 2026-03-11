<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wage extends Model
{
    use HasFactory;

    protected $fillable = [
        'labour_id',
        'amount',
        'payment_date',
        'payment_status',
        'remarks',
    ];

    public function labour()
    {
        return $this->belongsTo(Labour::class);
    }

}
