<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Labour extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'gender',
        'per_day_salary',
        'labour_category_id',
        'phone',
        'aadhaar_number',
        'address',
        'project_id',
        'profile_photo',
        'id_proof',
    ];

    public function category()
    {
        return $this->belongsTo(LabourCategory::class, 'labour_category_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function wages()
    {
        return $this->hasMany(Wage::class);
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function advances()
    {
        return $this->hasMany(Advance::class);
    }
}
