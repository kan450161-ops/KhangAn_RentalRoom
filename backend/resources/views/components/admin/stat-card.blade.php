@props([
    'title',
    'value',
    'icon' => 'activity',
    'color' => 'terracotta',
    'change' => null,
    'description' => 'so với tháng trước',
])

@php
    $colors = [
        'terracotta' => 'bg-[#F7E9E2] text-[#C86D51]',
        'sage' => 'bg-[#EAF0E8] text-[#7A8B7A]',
        'amber' => 'bg-[#F7F0DF] text-[#B28A45]',
        'charcoal' => 'bg-[#EEECE8] text-[#514B43]',
    ];
    $colorClass = $colors[$color] ?? $colors['terracotta'];
    $isPositive = is_null($change) || (float) $change >= 0;
@endphp

<div class="rounded-2xl border border-[#E6E1D6] bg-white p-5 transition hover:-translate-y-1">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-sm text-[#6E6A63]">{{ $title }}</p>
            <h3 class="mt-3 font-heading text-3xl font-bold text-[#1F1F1D]">
                {{ $value }}
            </h3>
        </div>

        <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $colorClass }}">
            <i data-lucide="{{ $icon }}" class="h-[23px] w-[23px]" stroke-width="1.7"></i>
        </div>
    </div>

    @if (!is_null($change))
        <div class="mt-5 flex items-center gap-2">
            <span class="flex items-center gap-1 text-xs font-semibold {{ $isPositive ? 'text-[#71896E]' : 'text-[#C86D51]' }}">
                @if ($isPositive)
                    <i data-lucide="arrow-up-right" class="h-[15px] w-[15px]"></i>
                @else
                    <i data-lucide="arrow-down-right" class="h-[15px] w-[15px]"></i>
                @endif
                {{ abs((float) $change) }}%
            </span>

            <span class="text-xs text-[#999187]">
                {{ $description }}
            </span>
        </div>
    @endif
</div>
