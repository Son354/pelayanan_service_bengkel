<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-r from-indigo-600 to-indigo-800 flex justify-center items-center">
        <div class="w-full max-w-md p-8 bg-white shadow-lg rounded-lg">
            <div class="text-center mb-8">
                <img src="{{ asset('images/logo regist.png') }}" alt="Logo" class="mx-auto h-16 mb-4">
                <h2 class="text-3xl font-semibold text-gray-800">Daftar Akun</h2>
                <p class="text-sm text-gray-500">Bergabung dengan kami untuk menggunakan sistem manajemen bengkel profesional</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-6">
                    <x-input-label for="name" value="Nama" class="block text-sm font-medium text-gray-700"/>
                    <x-text-input id="name" class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama Lengkap" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email Address -->
                <div class="mb-6">
                    <x-input-label for="email" value="Email" class="block text-sm font-medium text-gray-700"/>
                    <x-text-input id="email" class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="contoh@email.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <x-input-label for="password" value="Password" class="block text-sm font-medium text-gray-700"/>
                    <x-text-input id="password" class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <x-input-label for="password_confirmation" value="Konfirmasi Password" class="block text-sm font-medium text-gray-700"/>
                    <x-text-input id="password_confirmation" class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Submit Button -->
                <div class="mt-6">
                    <x-primary-button class="w-full py-3 text-lg font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 rounded-md">
                        {{ __('Daftar') }}
                    </x-primary-button>
                </div>
            </form>

            <!-- Login Link -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-500 font-medium">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
