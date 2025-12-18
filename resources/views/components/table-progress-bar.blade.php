@props(['record'])

@php
    $progress = $record->progress_percentage ?? 0;
@endphp

<div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
    <div class="bg-primary-500 h-2.5 rounded-full" style="width: {{ $progress }}%"></div>
</div>

<span class="text-sm text-gray-700 ml-2">{{ $progress }}%</span>
