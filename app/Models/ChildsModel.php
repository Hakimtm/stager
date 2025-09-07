<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChildsModel extends Model
{
    use HasFactory;

    protected $table = 'childs';

    protected $fillable = [
        'parent_id',
        'child_name',
        'child_surname',
        'child_birthdate',
        'child_address',
        'child_email',
        'Educational_level',
        'date_registration',
        'imager',
        'Group',
        'registration_number',
        'parents_name',
        'parents_surname',
        'parents_address',
        'parents_phone',
        'parents_email',
    ];

    /**
     * Get the parent that owns the child.
     */
 
      


}
