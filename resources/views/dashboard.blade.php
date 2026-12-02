<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p style="font-size:18px; font-weight:700; color:#0B2447; margin:0 0 8px;">Bienvenue dans l’espace administrateur</p>
                    <p style="margin:0 0 20px; color:#5b6472;">Vous pouvez gérer les produits de la Mini-Boutique : ajouter, modifier ou supprimer un produit.</p>
                    <div style="display:flex; flex-wrap:wrap; gap:12px;">
                        <a href="{{ route('admin.produits.index') }}" style="background:#0B2447; color:#fff; text-decoration:none; padding:10px 16px; border-radius:8px; font-weight:600;">Gérer les produits</a>
                        <a href="{{ route('produits.index') }}" style="background:#eef1f6; color:#0B2447; text-decoration:none; padding:10px 16px; border-radius:8px; font-weight:600;">Voir le catalogue</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
