<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaitingList extends Model
{
    protected $fillable = ['child_id', 'paid', 'added_at','Educational_level'];
    protected $table = 'waiting_list';

    public function registration()
    {
        return $this->belongsTo(ChildsModel::class, 'child_id');
    }
}
