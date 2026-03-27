<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'bill_number',
        'bill_date',
        'total_amount',
        'tds_amount',
        'paid_amount',
        'pending_amount',
        'status',
        'remarks',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
