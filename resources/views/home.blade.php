@extends('layouts.app')
@section('title', 'Accueil')

@section('content')

{{-- ── HERO ── --}}
<section class="bg-gradient-to-br from-blue-900 via-blue-800 to-purple-900 text-white py-20">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold mb-4 leading-tight">
            Trouvez la voiture de vos rêves
        </h1>
        <p class="text-blue-200 text-lg mb-10">
            Comparez les meilleurs modèles, consultez les avis et trouvez la bonne
            affaire parmi des milliers d'annonces.
        </p>

        {{-- Search bar --}}
        <form action="{{ route('cars.index') }}" method="GET"
              class="bg-white rounded-2xl p-3 flex flex-col sm:flex-row gap-3 shadow-2xl">
            <select name="brand"
                    class="flex-1 px-4 py-3 text-gray-700 text-sm bg-transparent border-0 focus:outline-none focus:ring-0">
                <option value="">Toutes les marques</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                @endforeach
            </select>
            <div class="w-px bg-gray-200 hidden sm:block"></div>
            <select name="budget"
                    class="flex-1 px-4 py-3 text-gray-700 text-sm bg-transparent border-0 focus:outline-none focus:ring-0">
                <option value="">Budget max</option>
                <option value="15000">15 000 €</option>
                <option value="25000">25 000 €</option>
                <option value="40000">40 000 €</option>
                <option value="60000">60 000 €</option>
                <option value="100000">100 000 €</option>
            </select>
            <div class="w-px bg-gray-200 hidden sm:block"></div>
            <select name="fuel"
                    class="flex-1 px-4 py-3 text-gray-700 text-sm bg-transparent border-0 focus:outline-none focus:ring-0">
                <option value="">Carburant</option>
                <option value="Essence">Essence</option>
                <option value="Diesel">Diesel</option>
                <option value="Hybride">Hybride</option>
                <option value="Électrique">Électrique</option>
            </select>
            <button type="submit"
                    class="bg-amber-500 hover:bg-amber-400 text-white font-semibold px-8 py-3 rounded-xl transition flex items-center gap-2 justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                </svg>
                Rechercher
            </button>
        </form>
    </div>
</section>

{{-- ── BRANDS GRID ── --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h2 class="text-2xl font-bold text-gray-900 mb-1">Voitures Neuves</h2>
    <p class="text-gray-500 text-sm mb-8">Sélectionnez une marque pour explorer les modèles disponibles</p>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($brands as $brand)
            <a href="{{ route('cars.brand', $brand) }}"
               class="bg-white border border-gray-100 rounded-2xl p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                {{-- Brand logo / letter --}}
                <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4 text-white font-bold text-lg"
                     style="background-color: {{ $brand->color }}">
                    @if($brand->logo)
                        <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="w-8 h-8 object-contain">
                    @else
                        {{ strtoupper(substr($brand->name, 0, 1)) }}
                    @endif
                </div>

                <h3 class="font-semibold text-gray-900 text-sm">{{ $brand->name }}</h3>
                <p class="text-gray-400 text-xs mb-3">{{ $brand->country }}</p>

                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">
                        {{ $brand->cars_new_count }} modèle{{ $brand->cars_new_count > 1 ? 's' : '' }}
                    </span>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-brand transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- ── WHY US ── --}}
<section class="bg-white border-t border-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-12">Pourquoi nous choisir ?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">
            @foreach([
                ['🛡️', 'Garantie Certifiée', 'Tous nos véhicules sont inspectés et garantis pour votre tranquillité.', 'bg-blue-50'],
                ['🚚', 'Livraison à Domicile', 'Recevez votre nouvelle voiture directement chez vous, partout en France.', 'bg-green-50'],
                ['🎧', 'Service Client 24/7', 'Une équipe d\'experts à votre écoute pour vous accompagner.', 'bg-yellow-50'],
            ] as [$icon, $title, $desc, $bg])
                <div class="flex flex-col items-center">
                    <div class="w-14 h-14 {{ $bg }} rounded-2xl flex items-center justify-center text-2xl mb-4">
                        {{ $icon }}
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">{{ $title }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
