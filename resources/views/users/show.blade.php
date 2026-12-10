<x-layout>
    
    <h2>Liste de Produits de l'utilisateur {{ $user->name}}</h2> 
    <ul class="space-y-3">
       
        @foreach ($produits as $p)
            <li class="flex items-center gap-2 p-1 rounded-lg">
                <span class="w-2 h-2 bg-blue-500 rounded-full"></span> 
                {{ $p->nom }} 
            </li>
        @endforeach    
    </ul>   


</x-layout>