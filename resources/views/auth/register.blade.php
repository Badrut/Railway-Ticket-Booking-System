@extends('layouts.auth')


@section('title', 'Register')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-100 p-4 sm:p-6 lg:p-8">
        <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8 space-y-6">
            <div class="text-center">
                <img class="mx-auto h-12 w-auto" src="{{ asset('images/logo.png') }}" alt="Whoosh Logo">
                <h2 class="mt-4 text-2xl font-bold text-gray-900">Buat Akun Baru</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Daftar untuk memesan tiket kereta api dengan mudah.
                </p>
            </div>

            <form class="space-y-4" action="{{ route('register.post') }}" method="POST">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <div class="mt-1">
                        <input id="name" name="name" type="text" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="nik" class="block text-sm font-medium text-gray-700">NIK (Nomor Induk
                        Kependudukan)</label>
                    <div class="mt-1">
                        <input id="nik" name="nik" type="text" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="new-password" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi
                        Password</label>
                    <div class="mt-1">
                        <input id="password_confirmation" name="password_confirmation" type="password"
                            autocomplete="new-password" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#d90b3d] hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#d90b3d]">
                        Daftar
                    </button>
                </div>
            </form>

            <div class="text-sm text-center">
                <p class="text-gray-600">Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-medium text-[#d90b3d] hover:text-red-500">Masuk sekarang</a>
                </p>
            </div>
        </div>
    </div>
@endsection
