<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThemeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'primary_color',
        'sidebar_color',
        'font_size',
        'font_family',
        'layout_mode',
    ];
}
