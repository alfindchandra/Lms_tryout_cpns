<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $username = '';
    public string $phone = '';
    public string $password_confirmation = '';
    public bool $registrationSuccess = false;

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        event(new Registered($user));

        // Send email verification notification
        $user->sendEmailVerificationNotification();

        // Clear form
        $this->reset();
        $this->registrationSuccess = true;

        // Redirect to verify email page after 2 seconds
        $this->dispatch('registration-success');
    }
}; ?>

<div class="lg:my-10 my-3">
    <div class="mb-8 text-center">
        <div class="w-14 h-14 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-lg mx-auto lg:hidden">🦅</div>
        <h1 class="font-display font-extrabold text-[2rem] tracking-tight leading-tight mb-2 text-white">
            Selamat  <span class="text-amber-400">Datang</span>
        </h1>
        <p class="text-white/45 text-[.9rem] font-light">Buat akun baru untuk melanjutkan perjuanganmu menjadi abdi negara.</p>
    </div>
    @if ($registrationSuccess)
        <div class="bg-green-500/10 border border-green-500/20 rounded-lg p-4 mb-4">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-green-400 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h3 class="text-green-400 font-medium">Registrasi Berhasil!</h3>
                    <p class="text-green-300/70 text-sm mt-1">Silahkan cek email Anda untuk verifikasi akun. Email verifikasi telah dikirim ke <strong>{{ $email }}</strong></p>
                </div>
            </div>
        </div>
    @endif

     

    <form wire:submit="register" @if($registrationSuccess) style="display: none;" @endif class="bg-white/5 p-6 rounded-2xl border border-white/10">
        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input wire:model="name" id="name" class="block mt-1 w-full" type="text" name="name" required autofocus autocomplete="name" placeholder="Nama Kamu" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Username -->
        <div class="mt-4">
            <x-input-label for="username" :value="__('Username')" />
            <x-text-input wire:model="username" id="username" class="block mt-1 w-full" type="text" name="username" required autocomplete="username" placeholder="Username" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required autocomplete="email" placeholder="Email@gmail.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Phone -->
        <div class="mt-4">
            <x-input-label for="phone" :value="__('Phone')" />
            <x-text-input wire:model="phone" id="phone" class="block mt-1 w-full" type="tel" name="phone" required autocomplete="tel" placeholder="08..." />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input wire:model="password" id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" placeholder="*********" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" placeholder="*********" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-2 mt-6">
            <x-primary-button class="w-full flex items-center justify-center">
                {{ __('Register') }}
            </x-primary-button>
        </div>
        {{-- Footer link --}}
        <div class="mt-8 pt-6 border-t border-white/5">
            <p class="text-center text-[.88rem] text-white/35">
                Sudah punya akun?
                <a href="{{ route('login') }}" wire:navigate class="text-amber-400 font-bold hover:text-amber-300 transition-colors ml-1">
                    Login →
                </a>
            </p>
        </div>
    </form>

    @if ($registrationSuccess)
        <div class="mt-8 pt-6 border-t border-white/5">
            <p class="text-center text-[.88rem] text-white/35">
                Kembali ke halaman
                <a href="{{ route('login') }}" wire:navigate class="text-amber-400 font-bold hover:text-amber-300 transition-colors ml-1">
                    Login →
                </a>
            </p>
        </div>
    @endif
</div>
    </form>
</div>
