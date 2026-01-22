<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Album;
use App\Models\Cancion;
use App\Models\User;
use App\Models\Artista;
use Illuminat\Support\Facade\Hash;

class MusicaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        //artistas
        $artista = Artista::create(['nombre' => 'yolocolo']);
        $artista2 = Artista::create(['nombre' => 'motopomo']);

        //canciones

        $cancion = Cancion::create(['titulo' => 'locooooo', 'duracion' => 200]);
        $cancion1 = Cancion::create(['titulo' => 'poooooooooooo', 'duracion' => 110]);

        //albumes
        $album = Album::create(['titulo' => 'nombrealbum', 'user_id' => 1]);
        $album1 = Album::create(['titulo' => 'nombrealbum3232', 'user_id' => 2]);

        //relaciones caciones - artistas

        $cancion->artistas()->attach($artista->id);
        $cancion1->artistas()->attach($artista2->id);

        // relaciones canciones - album

        $album->canciones()->attach([$cancion->id, $cancion1->id]);
        $album1->canciones()->attach([$cancion->id, $cancion1->id]);

    }
}
