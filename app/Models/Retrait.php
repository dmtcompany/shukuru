<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retrait extends Model
{
    protected $fillable = ['amount', 'motif', 'user_id', 'carnet_id'];
    public function carnet()
    {
        return $this->belongsTo(Carnet::class);
    }
    protected static function booted()
    {
        // Quand un dépôt est ajouté
        static::created(function ($retrait) {
            $retrait->carnet->updateEtat();
        });

        // Quand un dépôt est modifié
        static::updated(function ($retrait) {
            $retrait->carnet->updateEtat();
        });

        // Quand un dépôt est supprimé
        static::deleted(function ($retrait) {
            $retrait->carnet->updateDeletedEtat();
        });
    }
}
