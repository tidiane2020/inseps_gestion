<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Consommation extends Model
{
    protected $fillable = [
        'imm','bon_entree','annee_budget','ref_agent','prenom',
        'code','designation','nature','quantite','type_bon',
        'date_remise','date_reprise'
    ];
    protected $casts = ['date_remise' => 'date', 'date_reprise' => 'date'];
}
