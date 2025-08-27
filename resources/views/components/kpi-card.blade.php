@props([
    'title' => 'Judul KPI',
    'value' => '0',
    'icon' => 'fas fa-star',
    'color' => 'blue',
    'change' => '+0%'
])

<div class="bg-white rounded-lg shadow-md p-4 card-hover fade-in border-l-4 border-{{ $color }}-500">
    <div class="flex items-center">
        <div class="flex-shrink-0">
            <div class="w-10 h-10 bg-{{ $color }}-100 rounded-md flex items-center justify-center">
                <i class="{{ $icon }} text-{{ $color }}-600 text-lg"></i>
            </div>
        </div>
        <div class="ml-3">
            <p class="text-xs font-medium text-gray-600">{{ $title }}</p>
            <p class="text-lg font-bold text-gray-900" id="{{ Str::camel($title) }}">{{ $value }}</p>
            <p class="text-[10px] text-green-600 mt-0.5">
                <i class="fas fa-arrow-up"></i> {{ $change }}
            </p>
        </div>
    </div>
</div>
