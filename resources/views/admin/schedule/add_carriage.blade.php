@extends('layouts.admin')

@section('title', 'Tambah Gerbong ke Jadwal')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">
                Tambah Gerbong untuk Rute {{ $schedule->origin }} - {{ $schedule->destination }}
            </h2>
            <a href="{{ route('admin.schedules.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Kembali ke Jadwal
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.schedules.carriages.store', $schedule->id) }}" method="POST" class="space-y-4">
            @csrf

            <div id="carriage-fields">
                <div class="grid grid-cols-2 gap-4 items-end mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pilih Gerbong</label>
                        <select name="carriages[0][id]" required
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                            <option value="" disabled selected>Pilih Tipe Gerbong</option>
                            @foreach ($availableCarriages as $carriage)
                                <option value="{{ $carriage->id }}">{{ $carriage->carriage_code }} - {{ $carriage->type }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Harga Gerbong</label>
                        <input type="number" name="carriages[0][price]" min="0" required
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    </div>
                </div>
            </div>

            <button type="button" id="add-carriage-btn"
                class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600">
                Tambah Gerbong
            </button>

            <button type="submit"
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#d90b3d] hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#d90b3d]">
                Simpan Konfigurasi
            </button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const addCarriageBtn = document.getElementById('add-carriage-btn');
            const carriageFieldsContainer = document.getElementById('carriage-fields');
            let carriageCount = 1;
            // Dapatkan data gerbong yang tersedia dari PHP
            const availableCarriages = @json($availableCarriages);

            function createCarriageField() {
                const carriageGroup = document.createElement('div');
                carriageGroup.className = 'grid grid-cols-2 gap-4 items-end mb-4';

                carriageGroup.innerHTML = `
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pilih Gerbong</label>
                        <select name="carriages[${carriageCount}][id]" required
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                            <option value="" disabled selected>Pilih Tipe Gerbong</option>
                            ${availableCarriages.map(carriage => `<option value="${carriage.id}">${carriage.carriage_number} - ${carriage.type}</option>`).join('')}
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Harga Gerbong</label>
                        <input type="number" name="carriages[${carriageCount}][price]" min="0" required
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    </div>
                `;
                return carriageGroup;
            }

            addCarriageBtn.addEventListener('click', function() {
                const newField = createCarriageField();
                carriageFieldsContainer.appendChild(newField);
                carriageCount++;
            });
        });
    </script>
@endpush
