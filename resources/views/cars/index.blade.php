@extends('layouts.app')
@section('title', 'Voitures Neuves')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Header + filter --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Voitures Neuves</h1>
            <p class="text-gray-500 text-sm">{{ $cars->total() }} modèles disponibles</p>
        </div>

        <form method="GET" class="flex flex-wrap gap-3">
            <select name="brand" class="border border-gray-200 rounded-xl px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand/30">
                <option value="">Toutes les marques</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ request('brand') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>
            <select name="fuel" class="border border-gray-200 rounded-xl px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand/30">
                <option value="">Carburant</option>
                @foreach(['Essence','Diesel','Hybride','Électrique','GPL'] as $f)
                    <option value="{{ $f }}" {{ request('fuel') === $f ? 'selected' : '' }}>{{ $f }}</option>
                @endforeach
            </select>
            <select name="budget" class="border border-gray-200 rounded-xl px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand/30">
                <option value="">Budget max</option>
                @foreach([20000,30000,50000,80000] as $b)
                    <option value="{{ $b }}" {{ request('budget') == $b ? 'selected' : '' }}>{{ number_format($b,0,',',' ') }} €</option>
                @endforeach
            </select>
            <button type="submit" class="bg-brand text-white px-5 py-2 rounded-xl text-sm font-medium hover:bg-blue-700 transition">
                Filtrer
            </button>
        </form>
    </div>

    {{-- Brand cards --}}
    @if(!request()->hasAny(['brand','fuel','budget']))
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mb-12">
            @foreach($brands as $brand)
                <a href="{{ route('cars.brand', $brand) }}"
                   class="bg-white border border-gray-100 rounded-2xl p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4 text-white font-bold text-lg"
                         style="background-color: {{ $brand->color }}">
                        {{ strtoupper(substr($brand->name, 0, 1)) }}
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
    @else
        {{-- Filtered results --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($cars as $car)
                @include('cars._card', compact('car'))
            @empty
                <div class="col-span-3 text-center py-16 text-gray-400">
                    <p class="text-lg">Aucun véhicule trouvé pour ces critères.</p>
                </div>
            @endforelse
        </div>
        <div class="mt-8">{{ $cars->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
