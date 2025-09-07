<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class paiement_mensuelModel extends Model
{
    protected $table = 'paiement_mensuel';

    protected $fillable = [
        'child_id', 'child_name', 'child_surname',
        'parent_name', 'parent_surname', 'registration_number',
        'phone','image', 'Month', 'status', 'Paiement', 'mois_traite'
    ];
}
