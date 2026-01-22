<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancion extends Model
{
    protected $fillable = ['titulo', 'duracion'];

    protected $table = 'canciones';
    public function albumes()
    {
        return $this->belongsToMany(Album::class);
    }

    public function artistas()
    {
        return $this->belongsToMany(Artista::class, 'cancion_artista');
    }

    public function getTotal2Attribute()
    {
        return gmdate('i:s', $this->duracion);
    }
}
