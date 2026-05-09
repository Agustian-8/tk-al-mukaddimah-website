<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    // Mengizinkan kolom-kolom ini diisi data dari Filament
    protected $fillable = [
        'title', 
        'icon', 
        'description', 
        'color_theme'
    ];
}