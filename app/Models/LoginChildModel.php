<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginChildModel extends Model
{
    protected $fillable=['email','password','listchild_id'];
    protected $table='logins';

    public function listfinalchild()
    {
        return $this->belongsTo(ChildsModel::class, 'listchild_id');
    }
}
