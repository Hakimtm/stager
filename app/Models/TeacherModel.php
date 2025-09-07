<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class TeacherModel extends Model
{
    use HasFactory;
    protected $table = 'teachers';
    protected $fillable = [
        'imager',
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'address',
        'subject',
        'level',
        'password',
        'hire_date',
        'status',
    ];
    protected $casts = [
        'hire_date' => 'date',
    ];
}
