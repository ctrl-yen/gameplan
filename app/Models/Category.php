<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function events()
    {
        //one to many relatie, een categorie heeft meerdere events
        return $this->hasMany(Event::class);
    }
}
