<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    protected $fillable = ['code','imm','designation','quantite','prix','montant','datef','dater'];
    protected $casts    = ['datef' => 'date', 'dater' => 'date'];
}
