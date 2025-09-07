<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectsModel extends Model
{
    protected $fillable = [
        'level',     // السنة الدراسية
        'subject',   // اسم المادة (Français, Mathématiques...)
        'type',      // core أو additional
    ];

    protected $table = 'subjects';
}
