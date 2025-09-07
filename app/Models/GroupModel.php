<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupModel extends Model
{
    use HasFactory;

    // Spécifie la table si elle n'est pas le pluriel du nom du modèle
    protected $table = 'groups';


    protected $fillable = [
       'child_id',
        'name_child',
        'surname_child',
        'group',
        'Educational_level',
        'email_child',
        'registration_number'
    ];

    public function inscription()
    {
        return $this->belongsTo(ListFinalModel::class, 'child_id');  // Assuming the model for the inscription table is 'Inscription'
    }

}



