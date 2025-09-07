<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListFinalModel extends Model
{
    protected $fillable=[
        'child_id',
        'child_name',
        'child_surname',
        'parents_name',
        'parents_surname',
        'date_registration',
        'date_payment',
        'child_email',
        'password',
        'Educational_level',
        'registration_number',
        'Group',
        'imager',
        'parents_phone',
    ];
    protected $table='ListFinal';


    public function registration()
    {
        return $this->belongsTo(ChildsModel::class, 'child_id');
    }
    public function group()
    {
        return $this->hasOne(GroupModel::class, 'child_id');
    }

}
