<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public function category()
    {
        //one to many relatie
        return $this->belongsTo(Category::class);
    }

    //many to many relatie, gebruikers die de event willen bijwonen
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

}
