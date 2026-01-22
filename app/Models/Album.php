<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cancion;

class Album extends Model
{
    protected $fillable = ['user_id', 'titulo'];

    protected $table = 'albumes';
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function canciones()
    {
        return $this->belongsToMany(Cancion::class);
    }

    public function getTotalAttribute()
    {
        $segundos = $this->canciones->sum('duracion');
        return gmdate('i:s', $segundos);
    }

}
