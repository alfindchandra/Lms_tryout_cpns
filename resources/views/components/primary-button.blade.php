@props(['loadingText'])

<button {{ $attributes->merge([
    'type' => 'submit', 
    'wire:loading.attr' => 'disabled',
    'class' => 'w-full py-4 bg-gradient-to-r from-amber-400 to-amber-600 text-slate-900 font-extrabold text-[1rem] rounded-2xl hover:-translate-y-1 hover:shadow-glow-amber transition-all duration-300 disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center'
]) }}>
    
    {{-- Container untuk menjaga lebar tombol tetap konsisten --}}
    <div class="flex items-center justify-center gap-3">
        {{-- Label Normal --}}
        <span wire:loading.remove class="flex items-center gap-3">
            {{ $slot }}
        </span>

        {{-- Label Loading --}}
        <span wire:loading class="flex items-center gap-3">
            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
            <span class="text-[.95rem] font-bold tracking-wide">
                {{ $loadingText ?? 'Loading...' }}
            </span>
        </span>
    </div>
</button>