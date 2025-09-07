<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentModel extends Model
{
    use HasFactory;

    protected $table = 'payment';

    protected $fillable = [
        'child_name',
        'child_id',
        'registration_number',
        'child_surname',
        'parent_name',
        'parent_surname',
        'image',
        'phone',
        'Paiement',
        'status',
        'Month',
    ];
    public function registration()
    {
        return $this->belongsTo(ListFinalModel::class, 'child_id');
    }

}
