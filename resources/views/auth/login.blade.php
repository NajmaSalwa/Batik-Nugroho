<x-guest-layout>
    {{-- CSS Injection untuk Styling Custom --}}
    <style>
        /* 1. Background Halaman jadi PUTIH BERSIH */
        .min-h-screen {
            background-color: #FFFFFF !important;
        }

        /* 2. Styling Card (Kotak Login) - LEBIH KECIL/COMPACT */
        .w-full.sm\:max-w-md {
            background-color: #F9F8F6 !important; /* Cream sangat muda */
            max-width: 450px !important;           /* UKURAN DIPERKECIL (sebelumnya 600px) */
            border-radius: 24px !important;        /* Sudut membulat smooth */
            box-shadow: 0 15px 35px rgba(0,0,0,0.08) !important; /* Shadow lembut */
            border: 1px solid #F0F0F0 !important;
            padding: 2.5rem !important;            /* Padding disesuaikan */
        }

        /* 3. Styling Input Field */
        .custom-input {
            background-color: #FFFFFF !important;
            border: 1px solid #E5E5E5 !important;
            color: #333333 !important;
            border-radius: 12px !important;
            padding: 12px 16px !important;  /* Sedikit lebih compact */
            transition: all 0.3s ease;
        }
        
        .custom-input:focus {
            border-color: #BCAAA4 !important;
            box-shadow: 0 0 0 4px rgba(188, 170, 164, 0.1) !important;
            outline: none !important;
        }

        /* Styling Judul */
        h2 {
            font-family: 'Figtree', sans-serif;
            letter-spacing: -0.5px;
        }
    </style>

    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            Selamat Datang
        </h2>
        <p class="text-gray-500 mt-1 text-sm">Silakan login akun kamu</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Email</label>
            <x-text-input id="email" 
                          class="block mt-1 w-full custom-input" 
                          type="email" 
                          name="email" 
                          :value="old('email')" 
                          required autofocus autocomplete="username" 
                          placeholder="email@contoh.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Password</label>
            <x-text-input id="password" 
                          class="block mt-1 w-full custom-input" 
                          type="password" 
                          name="password" 
                          required autocomplete="current-password" 
                          placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-2 mb-6">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" 
                       class="rounded border-gray-300 text-[#BCAAA4] shadow-sm focus:ring-[#BCAAA4]" 
                       name="remember">
                <span class="ms-2 text-xs text-gray-600">{{ __('Ingat saya') }}</span>
            </label>
            
            @if (Route::has('password.request'))
                <a class="underline text-xs text-[#BCAAA4] hover:text-[#8D6E63] font-medium transition duration-150" href="{{ route('password.request') }}">
                    {{ __('Lupa password?') }}
                </a>
            @endif
        </div>

        <div class="mt-4">
            <x-primary-button class="w-full bg-[#BCAAA4] hover:bg-[#8D6E63] text-white font-bold py-3 rounded-xl text-md shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 justify-center">
                {{ __('LOGIN') }}
            </x-primary-button>
        </div>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-[#BCAAA4] hover:text-[#8D6E63] hover:underline ml-1 transition duration-150">
                    Daftar
                </a>
            </p>
        </div>

    </form>
</x-guest-layout>