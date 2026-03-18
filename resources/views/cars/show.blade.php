@extends('layouts.app')
@section('title', $carNew->brand->name . ' ' . $carNew->model)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6 flex-wrap">
        <a href="{{ route('cars.index') }}" class="hover:text-gray-600 transition">Voitures Neuves</a>
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <a href="{{ route('cars.brand', $carNew->brand) }}" class="hover:text-gray-600 transition">{{ $carNew->brand->name }}</a>
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="font-medium text-gray-700">{{ $carNew->model }}</span>
    </nav>

    <a href="{{ route('cars.brand', $carNew->brand) }}"
       class="inline-flex items-center gap-1.5 text-brand text-sm mb-6 hover:underline">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour aux modèles {{ $carNew->brand->name }}
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

        {{-- ── LEFT: Image carousel + description ── --}}
        <div>
            {{-- Main image --}}
            <div class="relative rounded-2xl overflow-hidden mb-3"
                 style="background-color: {{ $carNew->brand->color ?? '#3B82F6' }}; height: 340px;">
                <div class="absolute inset-0 flex items-center justify-center text-8xl">🚗</div>

                {{-- Nav arrows --}}
                <button class="absolute left-4 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 rounded-full flex items-center justify-center hover:bg-white transition shadow-sm">
                    <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button class="absolute right-4 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 rounded-full flex items-center justify-center hover:bg-white transition shadow-sm">
                    <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                <span class="absolute bottom-4 right-4 bg-black/40 text-white text-xs px-2.5 py-1 rounded-full">
                    1 / {{ max(1, $carNew->images->count()) }}
                </span>
            </div>

            {{-- Thumbnails --}}
            <div class="flex gap-3 mb-8">
                @for($i = 0; $i < 3; $i++)
                    <div class="flex-1 h-16 bg-gray-200 rounded-xl"></div>
                @endfor
            </div>

            {{-- Description --}}
            <div class="bg-white rounded-2xl p-6 border border-gray-100 mb-6">
                <h2 class="font-bold text-gray-900 mb-3">Description</h2>
                <p class="text-gray-600 text-sm leading-relaxed">{{ $carNew->description }}</p>
            </div>

            {{-- Options --}}
            @if($carNew->options)
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h2 class="font-bold text-gray-900 mb-4">Équipements & Options</h2>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($carNew->options as $opt)
                            <div class="flex items-center gap-2 text-sm text-gray-700">
                                <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ $opt }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- ── RIGHT: Price + specs + tech sheet ── --}}
        <div class="space-y-6">

            {{-- Brand badge + price --}}
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <span class="inline-block bg-blue-100 text-blue-700 text-xs font-semibold px-3 py-1 rounded-full mb-3">
                    {{ $carNew->brand->name }}
                </span>
                <h1 class="text-2xl font-bold text-gray-900 mb-0.5">
                    {{ $carNew->brand->name }} {{ $carNew->model }}
                </h1>
                <p class="text-gray-500 text-sm mb-5">{{ $carNew->year }} · {{ $carNew->fuel_type }}</p>

                <p class="text-xs text-gray-400 mb-1">Prix à partir de</p>
                <p class="text-3xl font-bold text-blue-600 mb-5">{{ $carNew->formatted_price }}</p>

                <button class="w-full bg-amber-500 hover:bg-amber-400 text-white font-semibold py-3.5 rounded-xl transition text-sm mb-3">
                    Demander un devis
                </button>
                <button class="w-full border border-gray-200 text-gray-700 hover:bg-gray-50 font-medium py-3 rounded-xl transition text-sm">
                    Ajouter au comparateur
                </button>
            </div>

            {{-- Key specs --}}
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h2 class="font-bold text-gray-900 mb-4">Caractéristiques clés</h2>
                <div class="grid grid-cols-2 gap-4">
                    @foreach([
                        ['⚡', 'Puissance',     $carNew->horsepower . ' ch'],
                        ['⛽', 'Carburant',     $carNew->fuel_type],
                        ['🔄', 'Consommation',  $carNew->consumption ? $carNew->consumption . ' L/100km' : '—'],
                        ['📅', 'Année',         $carNew->year],
                        ['👥', 'Places',        $carNew->seats ?? '—'],
                        ['🧳', 'Coffre',        $carNew->trunk_volume ? $carNew->trunk_volume . ' L' : '—'],
                    ] as [$icon, $label, $value])
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">{{ $icon }} {{ $label }}</p>
                            <p class="font-semibold text-gray-900 text-sm">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tech sheet --}}
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h2 class="font-bold text-gray-900 mb-4">Fiche Technique</h2>
                <div class="space-y-3">
                    @foreach([
                        ['Marque',          $carNew->brand->name],
                        ['Modèle',          $carNew->model],
                        ['Année',           $carNew->year],
                        ['Carburant',       $carNew->fuel_type],
                        ['Puissance',       $carNew->horsepower . ' ch'],
                        ['Couple',          $carNew->torque ? $carNew->torque . ' Nm' : '—'],
                        ['Transmission',    $carNew->transmission],
                        ['Consommation',    $carNew->consumption ? $carNew->consumption . ' L/100km' : '—'],
                        ['Nb de portes',    $carNew->doors ?? '—'],
                        ['Nb de places',    $carNew->seats ?? '—'],
                        ['Volume coffre',   $carNew->trunk_volume ? $carNew->trunk_volume . ' L' : '—'],
                        ['Couleur',         $carNew->color ?? '—'],
                        ['Kilométrage',     $carNew->mileage . ' km'],
                        ['Garantie',        $carNew->warranty_years ? $carNew->warranty_years . ' ans' : '—'],
                    ] as [$label, $value])
                        <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                            <span class="text-sm text-gray-500">{{ $label }}</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $value }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
