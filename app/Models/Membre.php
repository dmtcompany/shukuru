<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membre extends Model
{
    protected $fillable = ['name', 'phone', 'adresse', 'dateNaissance', 'user_id'];
    public function carnets()
    {
        return $this->hasMany(Carnet::class);
    }
}
