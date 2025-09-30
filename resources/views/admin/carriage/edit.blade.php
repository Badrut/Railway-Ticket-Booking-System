@extends('layouts.admin')

@section('title', 'Edit Gerbong')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Edit Gerbong</h2>
            <a href="{{ route('admin.carriages.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Kembali
            </a>
        </div>

        <form action="{{ route('admin.carriages.update', $carriage->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="train_id" class="block text-sm font-medium text-gray-700">Pilih Kereta</label>
                <div class="mt-1">
                    <select id="train_id" name="train_id" required
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                        <option value="" disabled selected>Pilih Kereta</option>
                        @foreach ($trains as $train)
                            <option value="{{ $train->id }}" @selected(old('train_id', $carriage->train_id) == $train->id)>{{ $train->name }}</option>
                        @endforeach
                    </select>
                    @error('train_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="carriage_number" class="block text-sm font-medium text-gray-700">Nomor Gerbong</label>
                <div class="mt-1">
                    <input id="carriage_number" name="carriage_number" type="number"
                        value="{{ old('carriage_number', $carriage->carriage_number) }}" required
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                    @error('carriage_number')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="type" class="block text-sm font-medium text-gray-700">Tipe Gerbong</label>
                <div class="mt-1">
                    <select id="type" name="type" required
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                        <option value="Executive" @selected(old('type', $carriage->type) == 'Executive')>Executive</option>
                        <option value="Business" @selected(old('type', $carriage->type) == 'Business')>Business</option>
                        <option value="Economy" @selected(old('type', $carriage->type) == 'Economy')>Economy</option>
                    </select>
                    @error('type')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="seat_count" class="block text-sm font-medium text-gray-700">Jumlah Kursi</label>
                <div class="mt-1">
                    <input id="seat_count" name="seat_count" type="number"
                        value="{{ old('seat_count', $carriage->seat_count) }}" required
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                    @error('seat_count')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#d90b3d] hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#d90b3d]">
                    Update Gerbong
                </button>
            </div>
        </form>
    </div>
@endsection
