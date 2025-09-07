<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoteModel extends Model
{
    protected $fillable = [
        'child_id',
        'subject_id',
        'note',
        'period',
        'year',
        'teacher_id',
    ];

    protected $table='notes';

    // علاقات
    public function child()
    {
        return $this->belongsTo(ChildsModel::class,'child_id');
    }

    public function subject()
    {
        return $this->belongsTo(SubjectsModel::class,'subject_id');
    }

    public function teacher()
    {
        return $this->belongsTo(TeacherModel::class,'teacher_id');
    }
}
