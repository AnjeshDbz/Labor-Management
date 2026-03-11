<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabourCategory extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    public function labours()
    {
        return $this->hasMany(Labour::class, 'labour_category_id');
    }
}
