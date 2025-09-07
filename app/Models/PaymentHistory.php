<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_name',
        'child_surname',
        'child_id',
        'month',
        'amount_paid',
        'registration_number',
    ];
}
