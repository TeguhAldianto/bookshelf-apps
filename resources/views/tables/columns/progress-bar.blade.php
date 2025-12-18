@php
    $state = $getRecord()->progress_percentage;
    $color = match (true) {
        $state >= 100 => 'bg-green-600',
        $state >= 70 => 'bg-blue-600',
        $state >= 40 => 'bg-yellow-600',
        default => 'bg-gray-600',
    };
@endphp

<div class="flex items-center space-x-2">
    <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
        <div class="{{ $color }} h-2.5 rounded-full" style="width: {{ $state }}%"></div>
    </div>
    <span class="text-xs font-medium text-gray-700 dark:text-gray-300">{{ number_format($state, 0) }}%</span>
</div>
