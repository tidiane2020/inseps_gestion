<?php
// app/Models/Fourniture.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Fourniture extends Model
{
    protected $fillable = ['code','imm','designation','quantite','prix','montant','datef','dater'];
    protected $casts    = ['datef' => 'date', 'dater' => 'date'];
}
