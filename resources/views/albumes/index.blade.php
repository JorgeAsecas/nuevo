<x-app-layout>
    <table>
        <thead>
            <tr>
                <th>titulo</th>
                <th>duracion</th>
                <th>accion</th>
            </tr>
        </thead>
        <tbody>

            @foreach($albumes as $album)
            <tr>

                <td>{{ $album->titulo }}</td>
                <td>{{ $album->total }}</td>
                <td>
                    <a href="{{ route('albumes.show', $album) }}">Ver Album</a>
                </td>
            </tr>

            @endforeach
        </tbody>
    </table>
</x-app-layout>
