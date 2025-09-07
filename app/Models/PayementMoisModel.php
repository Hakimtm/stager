<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayementMoisModel extends Model
{
    protected $fillable = [
        'child_name',
        'child_id',
        'child_surname',
        'parent_name',
        'parent_surname',
        'image',
        'registration_number',
        'phone',
        'Paiement',
        'status',
        'Month',
        'mois_traite',
    ];
    protected $table ='monthly_payment';
}
