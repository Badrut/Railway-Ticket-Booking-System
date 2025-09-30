@extends('layouts.admin')

@section('title', 'Tambah Kereta Baru')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Tambah Kereta Baru</h2>
            <a href="{{ route('admin.trains.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Kembali
            </a>
        </div>

        <form action="{{ route('admin.trains.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Input Nama Kereta --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Kereta</label>
                <div class="mt-1">
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Input Maksimal Gerbong --}}
            <div>
                <label for="max_carriages" class="block text-sm font-medium text-gray-700">Jumlah Maksimal Gerbong</label>
                <div class="mt-1">
                    {{-- Ubah type menjadi "number" untuk membatasi input hanya angka --}}
                    <input id="max_carriages" name="max_carriages" type="number" min="0"
                        value="{{ old('max_carriages', 0) }}" required
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                    @error('max_carriages')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#d90b3d] hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#d90b3d]">
                    Simpan Kereta
                </button>
            </div>
        </form>
    </div>
@endsection
