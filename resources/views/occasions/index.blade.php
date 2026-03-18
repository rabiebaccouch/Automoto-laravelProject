@extends('layouts.app')
@section('title', 'Voitures d\'occasion')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Tab switcher --}}
    <div class="flex bg-gray-100 rounded-xl p-1 max-w-xs mb-8">
        <a href="{{ route('occasions.index') }}"
           class="flex-1 text-center py-2.5 rounded-lg text-sm font-semibold bg-blue-600 text-white shadow transition">
            Voir les annonces
        </a>
        <a href="{{ route('occasions.create') }}"
           class="flex-1 text-center py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 transition">
            Déposer une annonce
        </a>
    </div>

    {{-- Search bar --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-4 mb-8 shadow-sm">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Rechercher (ex: Peugeot 208)"
                   class="flex-1 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
            <select name="brand"
                    class="border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                <option value="">Toutes marques</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ request('brand') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>
            <select name="budget"
                    class="border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                <option value="">Prix max</option>
                @foreach([10000 => '10 000 €', 15000 => '15 000 €', 20000 => '20 000 €', 30000 => '30 000 €'] as $val => $label)
                    <option value="{{ $val }}" {{ request('budget') == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit"
                    class="bg-brand text-white px-6 py-3 rounded-xl text-sm font-medium hover:bg-blue-700 transition shrink-0">
                Rechercher
            </button>
        </form>
    </div>

    {{-- Listing grid --}}
    @if($listings->isEmpty())
        <div class="text-center py-20 text-gray-400">
            <p class="text-xl mb-2">Aucune annonce trouvée.</p>
            <a href="{{ route('occasions.create') }}" class="text-brand hover:underline text-sm">Déposer la première annonce</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($listings as $car)
                @php
                    $colors = ['#3B82F6','#6B7280','#F97316','#1F2937','#6D28D9','#EF4444','#10B981'];
                    $bg = $colors[$loop->index % count($colors)];
                @endphp
                <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg transition-all duration-200">
                    {{-- Image area --}}
                    <div class="relative h-44 flex items-center justify-center" style="background-color: {{ $bg }}">
                        <span class="text-6xl">🚙</span>
                        <span class="absolute top-3 left-3 bg-black/40 text-white text-xs px-2.5 py-1 rounded-full">
                            {{ $car->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <div class="p-5">
                        {{-- Title + price --}}
                        <div class="flex items-start justify-between mb-3">
                            <h3 class="font-bold text-gray-900">{{ $car->brand->name }} {{ $car->model }}</h3>
                            <span class="text-amber-500 font-bold text-lg shrink-0 ml-2">{{ $car->formatted_price }}</span>
                        </div>

                        {{-- Meta --}}
                        <div class="grid grid-cols-2 gap-y-1.5 text-xs text-gray-500 mb-4">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0M5 9l1.5-5h11L19 9H5z"/>
                                </svg>
                                {{ $car->formatted_mileage }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $car->year }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                {{ $car->fuel_type }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                {{ $car->city }}
                            </span>
                        </div>

                        {{-- Seller + contact --}}
                        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 bg-gray-200 rounded-full flex items-center justify-center text-xs font-semibold text-gray-600">
                                    {{ strtoupper(substr($car->seller_name ?? 'U', 0, 1)) }}
                                </div>
                                <span class="text-xs text-gray-600">{{ $car->seller_name }}</span>
                            </div>
                            @if($car->phone)
                                <a href="tel:{{ $car->phone }}"
                                   class="text-xs text-brand font-semibold hover:underline transition">
                                    Contacter
                                </a>
                            @endif
                        </div>

                        {{-- Delete own listing --}}
                        @auth
                            @if(auth()->id() === $car->user_id || auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('occasions.destroy', $car) }}" class="mt-3"
                                      onsubmit="return confirm('Supprimer cette annonce ?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-red-400 hover:text-red-600 transition">Supprimer l'annonce</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10">{{ $listings->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
