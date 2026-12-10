@php
    $tones = [
        'amber'  => 'from-yellow-400 to-yellow-600',
        'blue'   => 'from-blue-400 to-blue-600',
        'green'  => 'from-green-400 to-green-600',
        'violet' => 'from-purple-400 to-purple-600',
    ];
@endphp
<div class="flex items-center gap-4 rounded-2xl bg-white p-6 shadow transition hover:shadow-xl">
    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-gradient-to-tr {{ $tones[$tone ?? 'amber'] }} text-white">
        <i class="fas {{ $icon }} fa-lg"></i>
    </div>
    <div>
        <p class="font-medium text-gray-500">{{ $label }}</p>
        <p class="text-2xl font-bold text-primary">{{ $value }}@isset($unit) <span class="text-sm font-medium text-gray-400">{{ $unit }}</span>@endisset</p>
        @isset($note)<p class="text-xs text-gray-400">{{ $note }}</p>@endisset
    </div>
</div>
