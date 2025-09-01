<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carnet extends Model
{
    protected $fillable = ['amount', 'membre_id', 'user_id', 'etat', 'totalDepotAmount'];
    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function depots()
    {
        return $this->hasMany(Depot::class);
    }
    public function retraits()
    {
        return $this->hasMany(Retrait::class);
    }

    public function updateEtat()
    {
        $this->etat = 'termine';
        $this->save();
    }
    public function updateDeletedEtat()
    {
        $this->etat = 'encours';
        $this->save();
    }
    public function getTotalDepotsAttribute()
    {
        return $this->depots()->sum('amount');
    }

    public function getTotalRetraitsAttribute()
    {
        return $this->retraits()->sum('amount');
    }

}
