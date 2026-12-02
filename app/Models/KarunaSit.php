<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KarunaSit extends Model
{
    protected $table = 'karuna_sits';

    protected $fillable = ['practice_name', 'sat_on', 'held_who', 'minutes', 'metta', 'place_name', 'note'];

    protected $casts = ['sat_on' => 'date', 'metta' => 'boolean'];
}
