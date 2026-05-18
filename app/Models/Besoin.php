<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Besoin extends Model
{
    protected $fillable = ['ref_matiere','designation','nature','quantite'];
}
