<x-guest-layout>
    {{-- CSS Injection (Sama Persis dengan Login) --}}
    <style>
        /* 1. Background Halaman jadi PUTIH BERSIH */
        .min-h-screen {
            background-color: #FFFFFF !important;
        }

        /* 2. Styling Card (Kotak Register) - Compact & Rapi */
        .w-full.sm\:max-w-md {
            background-color: #F9F8F6 !important;
            max-width: 450px !important;           /* Ukuran Compact */
            border-radius: 24px !important;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08) !important;
            border: 1px solid #F0F0F0 !important;
            padding: 2.5rem !important;
        }

        /* 3. Styling Input Field */
        .custom-input {
            background-color: #FFFFFF !important;
            border: 1px solid #E5E5E5 !important;
            color: #333333 !important;
            border-radius: 12px !important;
            padding: 12px 16px !important;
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
            Buat Akun Baru
        </h2>
        <p class="text-gray-500 mt-1 text-sm">Silakan isi data diri Anda</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Nama Lengkap</label>
            <x-text-input id="name" 
                          class="block mt-1 w-full custom-input" 
                          type="text" 
                          name="name" 
                          :value="old('name')" 
                          required autofocus autocomplete="name" 
                          placeholder="Nama Anda" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Email</label>
            <x-text-input id="email" 
                          class="block mt-1 w-full custom-input" 
                          type="email" 
                          name="email" 
                          :value="old('email')" 
                          required autocomplete="username" 
                          placeholder="email@contoh.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Password</label>
            <x-text-input id="password" 
                          class="block mt-1 w-full custom-input" 
                          type="password" 
                          name="password" 
                          required autocomplete="new-password" 
                          placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mb-6">
            <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ml-1">Konfirmasi Password</label>
            <x-text-input id="password_confirmation" 
                          class="block mt-1 w-full custom-input" 
                          type="password" 
                          name="password_confirmation" 
                          required autocomplete="new-password" 
                          placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-primary-button class="w-full bg-[#BCAAA4] hover:bg-[#8D6E63] text-white font-bold py-3 rounded-xl text-md shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 justify-center">
                {{ __('DAFTAR SEKARANG') }}
            </x-primary-button>
        </div>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-[#BCAAA4] hover:text-[#8D6E63] hover:underline ml-1 transition duration-150">
                    Login di sini
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>