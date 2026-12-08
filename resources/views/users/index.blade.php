<x-layout>
    
    <h1>Les utilisateurs</h1>
    <br>
   <table border="3">
    <thead>
        <tr>
            <th>Id</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Produits</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $key => $user)
            <tr>
                <td>{{ $key }}</td>
                <td>{{ $user['name'] }}</td>
                <td>{{ $user['email'] }}</td>
                {{-- <td><a href="{{ route('users.show',$user->id) }}" class="underline text-blue-500">Voir</a></td> --}}
            </tr>
        @endforeach
    </tbody>
</table>

</x-layout>