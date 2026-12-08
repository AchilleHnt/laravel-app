<x-layout>

    <div class="max-w-xl mx-auto mt-10 p-6 bg-white rounded-xl shadow-sm border border-gray-100">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            La produit est : <span class="text-blue-600">{{ $produit->nom}}</span>
        </h1>


        <h2 class="text-2xl text-black-500 mb-7">Liste des Utilisateurs</h2>

        @forelse ($user as $u)
            <li>{{ $u->name }} ({{ $u->email }})</li>
        @empty
        <li>Aucun utilisateur n'a encore acheté ce produit.</li>
        @endforelse

        {{-- <p> Le produit appartient à : {{ $user->name}}</p> --}}

    </div>

</x-layout>