<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $isLoading = false;
    public bool $resetSuccess = false;

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->isLoading = true;

        try {
            $this->validate([
                'token' => ['required'],
                'email' => ['required', 'string', 'email'],
                'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            ]);

            // Attempt to reset the password
            $status = Password::reset(
                [
                    'email' => $this->email,
                    'password' => $this->password,
                    'password_confirmation' => $this->password_confirmation,
                    'token' => $this->token,
                ],
                function ($user) {
                    $user->forceFill([
                        'password' => Hash::make($this->password),
                        'remember_token' => Str::random(60),
                    ])->save();

                    event(new PasswordReset($user));
                }
            );

            if ($status === Password::PASSWORD_RESET) {
                $this->resetSuccess = true;
                Session::flash('status', __($status));
            } else {
                $this->addError('email', __($status));
                $this->isLoading = false;
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->isLoading = false;
            throw $e;
        } catch (\Exception $e) {
            $this->addError('email', 'Terjadi kesalahan: ' . $e->getMessage());
            $this->isLoading = false;
        }
    }
}; ?>

<div class="lg:my-10 my-3">
    {{-- Header --}}
    <div class="mb-8 text-center">
        <div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-lg mx-auto lg:hidden">🔑</div>
        <h1 class="font-display font-extrabold text-[2rem] tracking-tight leading-tight mb-2 text-white">
            Reset <span class="text-purple-400">Password</span>
        </h1>
        <p class="text-white/45 text-[.9rem] font-light">Buat password baru yang kuat untuk keamanan akun Anda</p>
    </div>

    {{-- Success Message --}}
    @if ($resetSuccess)
        <div class="mb-6 bg-gradient-to-r from-green-500/10 to-emerald-500/10 border border-green-500/20 rounded-xl p-5 backdrop-blur-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-green-400 animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-green-400">Password Berhasil Direset!</h3>
                    <p class="text-sm text-green-300/80 mt-1">Sedang mengalihkan Anda ke halaman login...</p>
                </div>
            </div>
        </div>

        <script>
            setTimeout(() => {
                window.location.href = "{{ route('login') }}";
            }, 2000);
        </script>
    @endif

    {{-- Form Container --}}
    <div class="bg-gradient-to-br from-white/5 to-white/[0.02] p-6 rounded-2xl border border-white/10 backdrop-blur-xl shadow-xl" @if($resetSuccess) style="opacity: 0.5; pointer-events: none;" @endif>
        {{-- Error Message --}}
        @if ($errors->has('email'))
            <div class="mb-6 bg-red-500/10 border border-red-500/20 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-red-400 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-red-400">Gagal Mereset Password</h3>
                        <p class="text-sm text-red-300/80 mt-1">
                            @foreach ($errors->get('email') as $error)
                                {{ $error }}<br>
                            @endforeach
                        </p>
                        <p class="text-sm text-red-300/80 mt-2"><strong>Solusi:</strong></p>
                        <ul class="text-sm text-red-300/80 list-disc list-inside mt-1">
                            <li>Link reset mungkin sudah expired (berlaku 60 menit)</li>
                            <li>Silahkan request link reset baru dari halaman
                                <a href="{{ route('password.request') }}" class="text-red-400 underline font-medium">lupa password</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Info Box --}}
        <div class="mb-6 bg-blue-500/10 border border-blue-500/20 rounded-lg p-4">
            <p class="text-sm text-blue-300">
                Masukkan email Anda dan buat password baru yang kuat. Pastikan password terdiri dari minimal 8 karakter dengan kombinasi huruf, angka, dan simbol.
            </p>
        </div>

        <form wire:submit="resetPassword">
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
                    autocomplete="username"
                    :disabled="$resetSuccess"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password Baru')" />
                <x-text-input 
                    wire:model="password" 
                    id="password" 
                    class="block mt-2 w-full" 
                    type="password" 
                    name="password" 
                    placeholder="Minimal 8 karakter"
                    required 
                    autocomplete="new-password"
                    :disabled="$resetSuccess"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />

                <x-text-input 
                    wire:model="password_confirmation" 
                    id="password_confirmation" 
                    class="block mt-2 w-full"
                    type="password"
                    name="password_confirmation" 
                    placeholder="Ulangi password baru"
                    required 
                    autocomplete="new-password"
                    :disabled="$resetSuccess"
                />

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            {{-- Submit Button --}}
            <div class="pt-4 mt-6">
                <button 
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="resetPassword"
                    :disabled="$resetSuccess"
                    class="w-full px-4 py-2.5 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105 active:scale-95 flex items-center justify-center"
                >
                    <span wire:loading.remove wire:target="resetPassword">Reset Password</span>
                    <span wire:loading wire:target="resetPassword" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Sedang memproses...
                    </span>
                </button>
            </div>
        </form>
    </div>

    {{-- Footer Links --}}
    <div class="mt-8 pt-6 border-t border-white/5 text-center">
        <p class="text-[.88rem] text-white/35">
            Ingat password Anda?
            <a href="{{ route('login') }}" wire:navigate class="text-purple-400 font-bold hover:text-purple-300 transition-colors ml-1">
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
