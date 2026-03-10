<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false));
    }
}; ?>

<div class="lg:my-10 my-3">
    {{-- Header --}}
    <div class="mb-8 text-center">
        <div class="w-14 h-14 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-glow-amber mx-auto lg:hidden">🦅</div>
        <h1 class="font-display font-extrabold text-[2rem] tracking-tight leading-tight mb-2 text-white">
            Selamat Datang <span class="text-amber-400">Kembali</span>
        </h1>
        <p class="text-white/45 text-[.9rem] font-light">Masuk untuk melanjutkan perjuanganmu menjadi abdi negara.</p>
    </div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" class="bg-white/5 p-5 rounded-2xl">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="form.email" icon="🔑" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input wire:model="form.password" icon="@" id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

         {{-- Options: Remember Me & Forgot Password --}}
        <div class="flex items-center justify-between px-1 my-5">
            <label for="remember" class="inline-flex items-center cursor-pointer group">
                <input wire:model="form.remember" id="remember" type="checkbox" 
                       class="w-4 h-4 rounded border-white/10 bg-white/5 text-amber-500 focus:ring-amber-500 focus:ring-offset-slate-900">
                <span class="ms-2 text-[.82rem] text-white/40 group-hover:text-white/60 transition-colors">{{ __('Ingat saya') }}</span>
            </label>
            
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" wire:navigate class="text-[.82rem] text-amber-400/80 hover:text-amber-400 font-medium transition-colors">
                    Lupa Password?
                </a>
            @endif
        </div>

        {{-- Login Button --}}
        <div class="pt-2">
            <x-primary-button :loading-text="__('Memverifikasi...')">
                {{ __('Masuk Sekarang') }} 🦅
            </x-primary-button>
        </div>

        {{-- Divider --}}
        <div class="relative my-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-white/10"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-gradient-to-b from-slate-900 to-slate-950 text-white/40">Atau</span>
            </div>
        </div>

        {{-- Google Login --}}
        <div>
            <a href="{{ route('google.redirect') }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-white text-slate-900 hover:bg-white/90 font-medium rounded-lg transition-colors border border-white/20">
                <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24">
                    <path fill="#1F2937" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                Login dengan Google
            </a>
        </div>
    </form>

    {{-- Footer link --}}
    <div class="mt-8 pt-6 border-t border-white/5">
        <p class="text-center text-[.88rem] text-white/35">
            Belum punya akun?
            <a href="{{ route('register') }}" wire:navigate class="text-amber-400 font-bold hover:text-amber-300 transition-colors ml-1">
                Daftar Gratis →
            </a>
        </p>
    </div>
</div>
