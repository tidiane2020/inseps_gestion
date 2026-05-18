<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    protected $fillable = ['ref_agent','designation','nature','quantite','statut'];
}
