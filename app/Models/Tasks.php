<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tasks extends Model
{
    //
    use HasFactory;
    protected $table='categories';
    protected $fillable=['user_id' , 'titre' , 'statut'];

    public function users(){
        return $this->belongsTo(User::class);
    }
}

