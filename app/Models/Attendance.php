<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'labour_id',
        'date',
        'status',
        'overtime_hours',
        'remarks',
    ];

    public function labour()
    {
        return $this->belongsTo(Labour::class);
    }
}
