@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-[.82rem] font-medium text-white/60 mb-1.5 ml-1']) }}>
    {{ $value ?? $slot }}
</label>
 