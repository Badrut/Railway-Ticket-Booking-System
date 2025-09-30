@extends('layouts.admin')

@section('title', 'Edit Jadwal')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Edit Jadwal</h2>
            <a href="{{ route('admin.schedules.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Kembali
            </a>
        </div>

        <form action="{{ route('admin.schedules.update', $schedule->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')


            <div>
                <label for="train_id" class="block text-sm font-medium text-gray-700">Pilih Kereta</label>
                <div class="mt-1">
                    <select id="train_id" name="train_id" required
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                        <option value="" disabled>Pilih Kereta</option>
                        @foreach ($trains as $train)
                            <option value="{{ $train->id }}" @selected(old('train_id', $schedule->train_id) == $train->id)>{{ $train->name }}</option>
                        @endforeach
                    </select>
                    @error('train_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="origin" class="block text-sm font-medium text-gray-700">Stasiun Asal</label>
                <div class="mt-1">
                    <select id="origin" name="origin" required
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                        <option value="" disabled>Pilih Stasiun Asal</option>
                        <option value="Halim" @selected(old('origin', $schedule->origin) == 'Halim')>Halim</option>
                        <option value="Karawang" @selected(old('origin', $schedule->origin) == 'Karawang')>Karawang</option>
                        <option value="Padalarang" @selected(old('origin', $schedule->origin) == 'Padalarang')>Padalarang</option>
                        <option value="Tegalluar" @selected(old('origin', $schedule->origin) == 'Tegalluar')>Tegalluar</option>
                    </select>
                    @error('origin')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="destination" class="block text-sm font-medium text-gray-700">Stasiun Tujuan</label>
                <div class="mt-1">
                    <select id="destination" name="destination" required
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                        <option value="" disabled>Pilih Stasiun Tujuan</option>
                        <option value="Halim" @selected(old('destination', $schedule->destination) == 'Halim')>Halim</option>
                        <option value="Karawang" @selected(old('destination', $schedule->destination) == 'Karawang')>Karawang</option>
                        <option value="Padalarang" @selected(old('destination', $schedule->destination) == 'Padalarang')>Padalarang</option>
                        <option value="Tegalluar" @selected(old('destination', $schedule->destination) == 'Tegalluar')>Tegalluar</option>
                    </select>
                    @error('destination')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="departure_time" class="block text-sm font-medium text-gray-700">Waktu Keberangkatan</label>
                <div class="mt-1">
                    <input id="departure_time" name="departure_time" type="datetime-local"
                        value="{{ old('departure_time', \Carbon\Carbon::parse($schedule->departure_time)->format('Y-m-d\TH:i')) }}"
                        required
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                    @error('departure_time')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="arrival_time" class="block text-sm font-medium text-gray-700">Waktu Kedatangan</label>
                <div class="mt-1">
                    <input id="arrival_time" name="arrival_time" type="datetime-local"
                        value="{{ old('arrival_time', \Carbon\Carbon::parse($schedule->arrival_time)->format('Y-m-d\TH:i')) }}"
                        required
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                    @error('arrival_time')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#d90b3d] hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#d90b3d]">
                    Update Jadwal
                </button>
            </div>
        </form>
    </div>
@endsection
