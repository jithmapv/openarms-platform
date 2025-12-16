@props([
    'targetType' => null,
    'targetId' => null,
    'reportedUserId' => null,
    'buttonText' => 'Report',
    'buttonClass' => 'text-red-600 hover:text-red-800 text-sm font-medium',
    'iconOnly' => false
])

<a href="{{ route('reports.create', [
        'target_type' => $targetType,
        'target_id' => $targetId,
        'reported_user_id' => $reportedUserId
    ]) }}"
   class="{{ $buttonClass }}"
   title="Report this content">
    @if($iconOnly)
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
    @else
        <span class="flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            {{ $buttonText }}
        </span>
    @endif
</a>
