<div class="bg-white rounded-2xl shadow p-4">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-bold">{{ $title ?? '' }}</h3>
        {{ $actions ?? '' }}
    </div>
    <div>
        {{ $slot }}
    </div>
</div>
