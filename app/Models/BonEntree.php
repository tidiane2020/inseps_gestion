<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BonEntree extends Model
{
    protected $table = 'bons_entrees';
    protected $fillable = ['num_bon_entree','libelle','observation','date_entree','date_sortie'];
    protected $casts    = ['date_entree' => 'date', 'date_sortie' => 'date'];
}
