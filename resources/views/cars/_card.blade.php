<div class="bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
    {{-- Image area --}}
    <div class="relative h-44 flex items-center justify-center"
         style="background-color: {{ $car->brand->color ?? '#3B82F6' }}">
        <span class="text-6xl">🚗</span>
        <span class="absolute top-3 right-3 bg-white/90 text-gray-700 text-xs font-semibold px-2.5 py-1 rounded-full">
            {{ $car->year }}
        </span>
    </div>

    <div class="p-5">
        <h3 class="font-bold text-gray-900 text-lg">{{ $car->model }}</h3>

        <div class="flex items-center gap-3 mt-1.5 mb-4 text-xs text-gray-500">
            <span class="flex items-center gap-1">⚡ {{ $car->horsepower }} ch</span>
            <span class="flex items-center gap-1">⛽ {{ $car->fuel_type }}</span>
        </div>

        <div class="flex items-center justify-between">
            <span class="text-blue-600 font-bold text-xl">{{ $car->formatted_price }}</span>
            <a href="{{ route('cars.show', $car) }}"
               class="flex items-center gap-1 text-sm text-gray-500 hover:text-brand font-medium transition">
                Voir la fiche
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</div>
