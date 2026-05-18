<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Affectation extends Model
{
    protected $fillable = ['user_id','type_stock','stock_id','quantite','date_affectation','observation'];
    protected $casts    = ['date_affectation' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
}
