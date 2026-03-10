<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $email = '';
    public bool $linkSent = false;

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);
            $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->linkSent = true;
        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div class="lg:my-10 my-3">
    {{-- Header --}}
    <div class="mb-8 text-center">
        <div class="w-14 h-14 bg-gradient-to-br from-pink-400 to-rose-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-lg mx-auto lg:hidden">🔐</div>
        <h1 class="font-display font-extrabold text-[2rem] tracking-tight leading-tight mb-2 text-white">
            Lupa <span class="text-rose-400">Password?</span>
        </h1>
        <p class="text-white/45 text-[.9rem] font-light">Masukkan email Anda untuk menerima tautan reset password</p>
    </div>

    {{-- Success Message --}}
    @if ($linkSent || session('status'))
        <div class="mb-6 bg-gradient-to-r from-green-500/10 to-emerald-500/10 border border-green-500/20 rounded-xl p-5 backdrop-blur-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-green-400">Email Terkirim!</h3>
                    <div class="mt-2 text-sm text-green-300/80">
                        <p>Kami telah mengirimkan tautan reset password ke email Anda.</p>
                        <p class="mt-1">Jika tidak melihat email, periksa folder spam atau coba lagi dalam beberapa menit.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Form --}}
    <div class="bg-gradient-to-br from-white/5 to-white/[0.02] p-6 rounded-2xl border border-white/10 backdrop-blur-xl shadow-xl">
        @if (!$linkSent && !session('status'))
            <div class="mb-6 bg-blue-500/10 border border-blue-500/20 rounded-lg p-4">
                <p class="text-sm text-blue-300">
                    Tidak ada masalah. Cukup beritahu kami alamat email Anda dan kami akan mengirimkan tautan reset password yang akan memungkinkan Anda memilih kata sandi baru.
                </p>
            </div>

            <form wire:submit="sendPasswordResetLink">
                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Alamat Email')" />
                    <x-text-input 
                        wire:model="email" 
                        id="email" 
                        class="block mt-2 w-full" 
                        type="email" 
                        name="email" 
                        placeholder="nama@example.com"
                        required 
                        autofocus 
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="pt-4 mt-6">
                    <button 
                        type="submit"
                        class="w-full px-4 py-2.5 bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white font-semibold rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105 active:scale-95"
                    >
                        Kirim Tautan Reset
                    </button>
                </div>
            </form>
        @else
            <div class="text-center py-6">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-green-500/10 border border-green-500/20 rounded-full mb-4">
                    <svg class="w-10 h-10 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">Berhasil!</h3>
                <p class="text-white/60 mb-6">
                    Tautan reset password telah dikirim ke email Anda.<br>
                    Silahkan cek bagian inbox atau folder spam.
                </p>
                
                <div class="space-y-3">
                    <button 
                        wire:click="$refresh"
                        class="w-full px-4 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold rounded-lg transition-all duration-200"
                    >
                        Kirim Ulang
                    </button>
                    <a 
                        href="{{ route('login') }}"
                        wire:navigate
                        class="w-full flex items-center justify-center px-4 py-2.5 bg-white/5 hover:bg-white/10 text-white font-semibold rounded-lg transition-all duration-200 border border-white/10"
                    >
                        Kembali ke Login
                    </a>
                </div>
            </div>
        @endif
    </div>

    {{-- Footer Links --}}
    <div class="mt-8 pt-6 border-t border-white/5 text-center">
        <p class="text-[.88rem] text-white/35">
            Ingat password Anda?
            <a href="{{ route('login') }}" wire:navigate class="text-rose-400 font-bold hover:text-rose-300 transition-colors ml-1">
                Masuk →
            </a>
        </p>
        <p class="text-[.88rem] text-white/35 mt-2">
            Belum punya akun?
            <a href="{{ route('register') }}" wire:navigate class="text-amber-400 font-bold hover:text-amber-300 transition-colors ml-1">
                Daftar Gratis →
            </a>
        </p>
    </div>
</div>
