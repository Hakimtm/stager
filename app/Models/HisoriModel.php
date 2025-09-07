<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HisoriModel extends Model
{
    protected $fillable=[
        'child_name',
        'child_surname',
        'parents_name',
        'parents_surname',
        'date_registration',
        'date_payment',
        'child_email',
        'password',
        'Educational_level',
        'registration_number'
    ];
    protected $table='histori';
}
