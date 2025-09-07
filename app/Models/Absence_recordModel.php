<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absence_recordModel extends Model
{
    protected $fillable = [
        'child_id',
        'teacher_id',
        'date',
        'status',
        'note',
        'warning',
    ];

    protected $table='absence_record';

    // Relation with Student
    public function child()
    {
        return $this->belongsTo(ListFinalModel::class,'child_id');
    }

    // Relation with Teacher
    public function teacher()
    {
        return $this->belongsTo(TeacherModel::class,'teacher_id');
    }
}
