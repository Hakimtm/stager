<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsenceHistoriqueModel extends Model
{
    protected $table = 'absencehistorique';

    protected $fillable = [
        'absence_id',
        'operation',
        'old_data',
        'new_data',
        'performed_at',
        'child_id',
        'teacher_id', // ← أضف هذا
    
    ];

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
        'performed_at' => 'datetime',
    ];

    public $timestamps = false;

    public function absence()
    {
        return $this->belongsTo(Absence_recordModel::class);
    }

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

