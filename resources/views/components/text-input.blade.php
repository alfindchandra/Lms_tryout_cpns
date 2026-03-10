@props(['disabled' => false, 'icon' => null])

@if($icon)
<div class="relative w-full">
    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-white/30 text-sm">{!! $icon !!}</span>
    <input @disabled($disabled) {{ $attributes->merge(['class' => 'glass-input w-full pl-11 pr-4 py-3.5 rounded-xl text-[.9rem] text-white focus:ring-amber-400']) }}>
</div>
@else
    <input @disabled($disabled) {{ $attributes->merge(['class' => 'glass-input w-full px-5 py-3.5 rounded-xl text-[.9rem] text-white focus:ring-amber-400']) }}>
@endif
