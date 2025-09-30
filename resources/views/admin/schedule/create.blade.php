@extends('layouts.admin')

@section('title', 'Tambah Jadwal Baru')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Tambah Jadwal Baru</h2>
            <a href="{{ route('admin.schedules.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Kembali
            </a>
        </div>

        <form action="{{ route('admin.schedules.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="train_id" class="block text-sm font-medium text-gray-700">Pilih Kereta</label>
                <select id="train_id" name="train_id" required
                    class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                    <option value="" disabled selected>Pilih Kereta</option>
                    @foreach ($trains as $train)
                        <option value="{{ $train->id }}" data-max-carriages="{{ $train->max_carriages }}">
                            {{ $train->name }} (Max {{ $train->max_carriages }} Gerbong)
                        </option>
                    @endforeach
                </select>
                @error('train_id')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="origin" class="block text-sm font-medium text-gray-700">Stasiun Asal</label>
                <div class="mt-1">
                    <select id="origin" name="origin" required
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                        <option value="" disabled>Pilih Stasiun Asal</option>
                        <option value="Halim">Halim</option>
                        <option value="Karawang">Karawang</option>
                        <option value="Padalarang">Padalarang</option>
                        <option value="Tegalluar">Tegalluar</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="destination" class="block text-sm font-medium text-gray-700">Stasiun Tujuan</label>
                <div class="mt-1">
                    <select id="destination" name="destination" required
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                        <option value="" disabled>Pilih Stasiun Tujuan</option>
                        <option value="Halim">Halim</option>
                        <option value="Karawang">Karawang</option>
                        <option value="Padalarang">Padalarang</option>
                        <option value="Tegalluar">Tegalluar</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="departure_date" class="block text-sm font-medium text-gray-700">Tanggal Berangkat</label>
                    <input type="date" id="departure_date" name="departure_date" value="{{ old('departure_date') }}"
                        required
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                </div>
                <div>
                    <label for="departure_time" class="block text-sm font-medium text-gray-700">Waktu Berangkat</label>
                    <input type="time" id="departure_time" name="departure_time" value="{{ old('departure_time') }}"
                        required
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="arrival_date" class="block text-sm font-medium text-gray-700">Tanggal Tiba</label>
                    <input type="date" id="arrival_date" name="arrival_date" value="{{ old('arrival_date') }}" required
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                </div>
                <div>
                    <label for="arrival_time" class="block text-sm font-medium text-gray-700">Waktu Tiba</label>
                    <input type="time" id="arrival_time" name="arrival_time" value="{{ old('arrival_time') }}" required
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#d90b3d] focus:border-[#d90b3d] sm:text-sm">
                </div>
            </div>

            <div id="carriage-container" class="space-y-4">
                <h3 class="text-lg font-medium text-gray-900">Konfigurasi Gerbong</h3>
                <div id="carriage-fields"></div>
                <button type="button" id="add-carriage"
                    class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 disabled:opacity-50">
                    Tambah Gerbong
                </button>
            </div>

            <button type="submit"
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#d90b3d] hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#d90b3d]">
                Simpan Jadwal
            </button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const trainSelect = document.getElementById('train_id');
            const addCarriageBtn = document.getElementById('add-carriage');
            const carriageFieldsContainer = document.getElementById('carriage-fields');

            const trainsWithCarriages = @json($trains);
            let carriageCount = 0;
            let maxCarriages = 0;

            trainSelect.addEventListener('change', function() {
                const selectedTrainId = parseInt(this.value);
                const selectedTrain = trainsWithCarriages.find(train => train.id === selectedTrainId);
                carriageFieldsContainer.innerHTML = '';
                carriageCount = 0;
                if (selectedTrain) {
                    maxCarriages = selectedTrain.max_carriages;
                    addCarriageBtn.disabled = false;
                } else {
                    maxCarriages = 0;
                    addCarriageBtn.disabled = true;
                }
            });

            addCarriageBtn.addEventListener('click', function() {
                if (carriageCount < maxCarriages) {
                    const selectedTrainId = parseInt(trainSelect.value);
                    const selectedTrain = trainsWithCarriages.find(train => train.id === selectedTrainId);
                    if (!selectedTrain) return;

                    carriageCount++;
                    const div = document.createElement('div');
                    div.classList.add('flex', 'space-x-2');
                    div.innerHTML = `
                <select name="carriages[${carriageCount}][id]" class="flex-1 border border-gray-300 rounded-md p-2">
                    <option value="">-- Pilih Gerbong --</option>
                    ${selectedTrain.carriages.map(c => `<option value="${c.id}">${c.carriage_number} - ${c.type}</option>`).join('')}
                </select>
                <input type="number" name="carriages[${carriageCount}][price]" placeholder="Harga" class="w-32 border border-gray-300 rounded-md p-2">
            `;
                    carriageFieldsContainer.appendChild(div);

                    if (carriageCount >= maxCarriages) {
                        addCarriageBtn.disabled = true;
                    }
                }
            });

            addCarriageBtn.disabled = true;
        });
    </script>
@endpush
