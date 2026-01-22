<x-app-layout>

    <h2>{{$album->titulo}}</h2>
        <p>Propietario  {{ $album->user->name }}</p>
        <p>Duracion total: {{ $album->total }}</p>

    @php
    dd($album)
    @endphp
    <h3>canciones</h3>

    <table>
        <thead>
            <tr>
                <th>titulo</th>
                <th>artistas</th>
                <th>Duracion</th>
                <th>accion</th>
            </tr>

        </thead>
        <tbody>
            @foreach($album->canciones as $cancion)
            <tr>
                <td>{{$cancion->titulo}}</td>

                <td>{{ $cancion->artistas->pluck('nombre')->join(', ')}}</td>
                <td>{{ $cancion->total2 }}</td>
            </tr>

            @endforeach
        </tbody>
    </table>











</x-app-layout>
