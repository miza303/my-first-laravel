@props([
    'title' => null,
    'size' => 'md',      // sm | md | lg | xl
    'variant' => 'slate' // slate | sky | emerald | amber | rose | zinc | dark | transparent
])

@php
$sizes = [
    'sm' => 'p-3 text-sm rounded-xl',
    'md' => 'p-4 text-base rounded-2xl',
    'lg' => 'p-6 text-lg rounded-2xl',
    'xl' => 'p-8 text-xl rounded-3xl',
];

$variants = [
    'slate'       => 'bg-slate-50 text-slate-800 border border-slate-200',
    'sky'         => 'bg-sky-50 text-sky-900 border border-sky-200',
    'emerald'     => 'bg-emerald-50 text-emerald-900 border border-emerald-200',
    'amber'       => 'bg-amber-50 text-amber-900 border border-amber-200',
    'rose'        => 'bg-rose-50 text-rose-900 border border-rose-200',
    'zinc'        => 'bg-white text-zinc-800 border border-zinc-200',   // netral terang
    'dark'        => 'bg-zinc-900 text-zinc-50 border border-zinc-700', // mode gelap
    'transparent' => 'bg-transparent text-current border-0',
];

$sizeClass = $sizes[$size] ?? $sizes['md'];
$variantClass = $variants[$variant] ?? $variants['slate'];
@endphp

<div {{ $attributes->merge(['class' => "shadow-sm $sizeClass $variantClass"]) }}>
    @if($title)
        <h3 class="font-semibold mb-1">{{ $title }}</h3>
    @endif

    <div class="leading-relaxed">
        {{ $slot }}
    </div>
</div>
