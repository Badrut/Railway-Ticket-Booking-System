@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="relative min-h-screen bg-gray-100 flex items-center justify-end p-8">


        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/poster.png') }}" alt="Poster Kereta Cepat" class="w-full h-full object-cover">
        </div>


        <div class="relative z-10 max-w-sm w-full bg-white rounded-lg shadow-lg p-8 space-y-6">
            <div class="text-center">
                <img class="mx-auto h-12 w-auto" src="{{ asset('images/logo.png') }}" alt="Whoosh Logo">
                <h2 class="mt-4 text-2xl font-bold text-gray-900">Masuk ke Akun Anda</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Lanjutkan pemesanan tiket kereta cepat.
                </p>
            </div>

            <form class="space-y-4" action="{{ route('login.post') }}" method="POST">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox"
                            class="h-4 w-4 text-[#d90b3d] focus:ring-[#d90b3d] border-gray-300 rounded">
                        <label for="remember-me" class="ml-2 block text-sm text-gray-900">
                            Ingat saya
                        </label>
                    </div>
                    <div class="text-sm">
                        <a href="#" class="font-medium text-[#d90b3d] hover:text-red-500">
                            Lupa password?
                        </a>
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#d90b3d] hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#d90b3d]">
                        Masuk
                    </button>
                </div>
            </form>

            <div class="text-sm text-center">
                <p class="text-gray-600">Belum punya akun?
                    <a href="{{ route('register') }}" class="font-medium text-[#d90b3d] hover:text-red-500">Daftar
                        sekarang</a>
                </p>
            </div>
        </div>
    </div>
@endsection
