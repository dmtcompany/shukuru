<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Depot extends Model
{
    protected $fillable = ['amount', 'carnet_id','user_id'];
    public function carnet(){
        return $this->belongsTo(Carnet::class); 
    }
    }
