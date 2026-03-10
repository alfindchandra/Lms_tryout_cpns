<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public bool $verificationSent = false;
    
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
            return;
        }

        Auth::user()->sendEmailVerificationNotification();
        $this->verificationSent = true;
        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(): void
    {
        Auth::logout();
        Session::invalidate();
        Session::regenerateToken();
        $this->redirect(route('login'), navigate: true);
    }
}; ?>

<div class="lg:my-10 my-3">
    {{-- Header --}}
    <div class="mb-8 text-center">
        <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-lg mx-auto lg:hidden">✉️</div>
        <h1 class="font-display font-extrabold text-[2rem] tracking-tight leading-tight mb-2 text-white">
            Verifikasi <span class="text-blue-400">Email</span>
        </h1>
        <p class="text-white/45 text-[.9rem] font-light">Selesaikan verifikasi email untuk melanjutkan</p>
    </div>

    <div class="bg-white/5 p-6 rounded-2xl">
        {{-- Email Icon & Message --}}
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-500/10 border border-blue-500/20 rounded-full mb-4">
                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            
            <h2 class="text-xl font-semibold text-white mb-2">Email Verifikasi Telah Dikirim</h2>
            <p class="text-white/50 text-sm mb-4">
                Kami telah mengirim email verifikasi ke:
            </p>
            <p class="text-base font-medium text-blue-400 break-all">
                {{ Auth::user()->email }}
            </p>
        </div>

        {{-- Success Message --}}
        @if (session('status') == 'verification-link-sent')
            <div class="mb-6 bg-green-500/10 border border-green-500/20 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-green-400 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-green-400">Email verifikasi baru telah dikirim!</p>
                        <p class="text-sm text-green-300/70 mt-1">Silahkan cek inbox atau folder spam Anda</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Instructions --}}
        <div class="bg-white/5 rounded-lg p-4 mb-6 border border-white/5">
            <h3 class="text-sm font-semibold text-white mb-3">Langkah selanjutnya:</h3>
            <ol class="text-sm text-white/60 space-y-2 list-decimal list-inside">
                <li>Buka email Anda</li>
                <li>Cari email dari kami dengan subjek "Email Verification"</li>
                <li>Klik tombol "Verify Email" di dalam email</li>
                <li>Akun Anda akan terverifikasi dan siap digunakan</li>
            </ol>
        </div>

        {{-- Troubleshooting --}}
        <div class="bg-amber-500/10 rounded-lg p-4 mb-6 border border-amber-500/20">
            <h3 class="text-sm font-semibold text-amber-400 mb-2">Tidak menerima email?</h3>
            <ul class="text-sm text-amber-300/70 space-y-1 list-disc list-inside">
                <li>Cek folder spam atau junk mail</li>
                <li>Pastikan email Anda benar</li>
                <li>Tunggu beberapa saat dan cek kembali</li>
            </ul>
        </div>

        {{-- Action Buttons --}}
        <div class="space-y-3">
            <button 
                wire:click="sendVerification" 
                class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors"
            >
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"/>
                </svg>
                Kirim Ulang Email Verifikasi
            </button>
        </div>
    </div>

    {{-- Back to Login --}}
    <div class="mt-8 pt-6 border-t border-white/5 text-center">
        <p class="text-[.88rem] text-white/35">
            Sudah verifikasi email?
            <a href="{{ route('login') }}" wire:navigate class="text-blue-400 font-bold hover:text-blue-300 transition-colors ml-1">
                Kembali ke Login →
            </a>
        </p>
    </div>
</div>
