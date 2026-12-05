<x-layout>

    <div class="max-w-xl mx-auto mt-10 p-6 bg-white rounded-xl shadow-sm border border-gray-100">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            La produit est : <span class="text-blue-600">{{ $produit->nom}}</span>
        </h1>

        <p> Le produit appartient à : {{ $user->name}}</p>

    </div>

</x-layout>