@extends('layouts.admin')

@section('title', 'Layanan Penjualan Tiket')

@section('content')
<div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
    @if (session('success'))
        <div class="flex items-center p-4 mb-6 bg-green-50 border-l-4 border-green-500 rounded-lg shadow-sm">
            <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <div class="text-green-800 font-medium">{{ session('success') }}</div>
        </div>
    @endif

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Layanan Penjualan Tiket 🚂</h2>
    </div>

    <div class="mb-8 flex items-center justify-between relative">
        <div class="absolute inset-0 top-3 h-0.5 bg-gray-200 z-0 mx-4"></div>
        <div id="step-progress" class="absolute inset-0 top-3 h-0.5 bg-red-600 z-0 mx-4 transition-all duration-300 w-0"></div>

        <div class="flex flex-col items-center z-10 w-1/3">
            <div id="circle-1" class="w-8 h-8 flex items-center justify-center rounded-full border-2 border-red-600 bg-red-600 text-white font-bold transition-all duration-300">1</div>
            <p class="mt-2 text-sm text-red-600 font-medium text-center">Jadwal & Kelas</p>
        </div>

        <div class="flex flex-col items-center z-10 w-1/3">
            <div id="circle-2" class="w-8 h-8 flex items-center justify-center rounded-full border-2 border-gray-400 bg-white text-gray-400 font-bold transition-all duration-300">2</div>
            <p id="label-2" class="mt-2 text-sm text-gray-400 font-medium text-center">Detail Penumpang</p>
        </div>

        <div class="flex flex-col items-center z-10 w-1/3">
            <div id="circle-3" class="w-8 h-8 flex items-center justify-center rounded-full border-2 border-gray-400 bg-white text-gray-400 font-bold transition-all duration-300">3</div>
            <p id="label-3" class="mt-2 text-sm text-gray-400 font-medium text-center">Ringkasan & Bayar</p>
        </div>
    </div>

    <form action="{{ route('admin.transaction.store') }}" method="POST">
        @csrf
        <input type="hidden" name="total_price" id="total_price_input">
        <input type="hidden" name="schedule_price_id" id="schedule_price_id_input">
        <input type="hidden" name="carriage_id" id="carriage_id_input">

        <div id="step-1" class="step-content transition-all duration-500 ease-in-out">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="schedule_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Jadwal Perjalanan</label>
                    <select id="schedule_id" name="schedule_id" required
                        class="w-full py-2.5 px-4 border border-gray-300 bg-white rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        <option value="" disabled selected>Pilih Rute Perjalanan</option>
                        @foreach ($schedules as $schedule)
                            <option value="{{ $schedule->id }}">
                                {{ $schedule->origin }} → {{ $schedule->destination }} (Berangkat: {{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="carriage_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Kelas Gerbong</label>
                    <select id="carriage_select" name="carriage_select_placeholder" required disabled
                        class="w-full py-2.5 px-4 border border-gray-300 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        <option value="" disabled selected>Pilih Jadwal Terlebih Dahulu</option>
                    </select>
                </div>

                <div class="flex flex-col justify-between">
                    <div class="mb-4">
                        <p class="block text-sm font-medium text-gray-700 mb-1">Harga Per Tiket:</p>
                        <p id="price_display" class="text-xl font-bold text-red-600">-</p>
                    </div>

                    <div>
                        <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Tiket</label>
                        <input type="number" id="quantity" name="quantity" min="1" value="1" required disabled
                            class="w-full py-2.5 px-4 border border-gray-300 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-8">
                <button type="button" id="next-step-1" onclick="nextStep(1)"
                    class="px-5 py-2.5 border border-transparent text-sm font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                    Lanjut ke Detail Penumpang
                </button>
            </div>
        </div>

        <div id="step-2" class="step-content hidden transition-all duration-500 ease-in-out">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Data Penumpang</h3>
            <div id="passenger-details-container" class="space-y-4">
            </div>

            <div class="flex justify-between mt-8">
                <button type="button" onclick="prevStep(2)"
                    class="px-5 py-2.5 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                    Kembali
                </button>
                <button type="button" onclick="nextStep(2)"
                    class="px-5 py-2.5 border border-transparent text-sm font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                    Lanjut ke Ringkasan
                </button>
            </div>
        </div>

        <div id="step-3" class="step-content hidden transition-all duration-500 ease-in-out">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Ringkasan Transaksi</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dl class="space-y-3">
                        <div class="flex justify-between items-center text-gray-700">
                            <dt class="font-medium">Rute & Kelas:</dt>
                            <dd id="summary-route" class="text-red-600 font-semibold"></dd>
                        </div>
                        <div class="flex justify-between items-center text-gray-700">
                            <dt class="font-medium">Harga Satuan:</dt>
                            <dd id="summary-price"></dd>
                        </div>
                        <div class="flex justify-between items-center text-gray-700">
                            <dt class="font-medium">Jumlah Tiket:</dt>
                            <dd id="summary-quantity"></dd>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                            <dt class="text-base font-bold">TOTAL HARGA:</dt>
                            <dd id="summary-total" class="text-xl font-extrabold text-red-600"></dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h4 class="text-base font-semibold text-gray-800 mb-2">Daftar Penumpang:</h4>
                    <ul id="summary-passengers" class="bg-gray-50 p-3 rounded-lg border border-gray-100 space-y-2 text-sm">
                    </ul>
                </div>
            </div>

            <div class="flex justify-between mt-8">
                <button type="button" onclick="prevStep(3)"
                    class="px-5 py-2.5 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                    Kembali
                </button>
                <button type="submit"
                    class="px-5 py-2.5 border border-transparent text-sm font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                    Selesaikan Transaksi & Bayar
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
    let currentStep = 1;
    const totalSteps = 3;
    const allSchedules = @json($schedules);
    const occupiedSeats = @json($occupiedSeats ?? []);
    let currentScheduleId = null;
    let currentCarriageId = null;

    const schedulePriceInput = document.getElementById('schedule_price_id_input');
    const carriageIdInput = document.getElementById('carriage_id_input');
    const scheduleSelect = document.getElementById('schedule_id');
    const carriageSelect = document.getElementById('carriage_select');
    const quantityInput = document.getElementById('quantity');
    const priceDisplay = document.getElementById('price_display');
    const totalInput = document.getElementById('total_price_input');
    const passengerDetailsContainer = document.getElementById('passenger-details-container');

    function formatRupiah(number) {
        if (typeof number !== 'number' || isNaN(number) || number < 0) return 'Rp0';
        return 'Rp' + number.toLocaleString('id-ID');
    }

    function getAvailableSeatsCount(carriageId, totalSeats, usedSeats) {
        const availableCount = totalSeats - (usedSeats || 0);
        return Math.max(0, availableCount);
    }

    function generateCarriageOptions() {
        currentScheduleId = scheduleSelect.value;
        carriageSelect.innerHTML = '<option value="" disabled selected>Pilih Kelas Gerbong</option>';
        carriageSelect.disabled = true;
        carriageSelect.classList.remove('bg-white');
        carriageSelect.classList.add('bg-gray-100');

        quantityInput.value = 1;
        quantityInput.disabled = true;
        quantityInput.classList.remove('bg-white');
        quantityInput.classList.add('bg-gray-100');
        priceDisplay.textContent = '-';
        schedulePriceInput.value = '';
        carriageIdInput.value = '';
        totalInput.value = 0;

        if (!currentScheduleId) return;

        const selectedSchedule = allSchedules.find(s => s.id == currentScheduleId);

        if (selectedSchedule && selectedSchedule.schedule_prices.length > 0) {
            selectedSchedule.schedule_prices.forEach(priceItem => {
                const carriage = selectedSchedule.carriages.find(c => c.id === priceItem.carriage_id);
                if (carriage) {
                    const usedSeats = carriage.used_seats || 0;
                    const availableSeatsCount = getAvailableSeatsCount(carriage.id, carriage.seat_count, usedSeats);

                    if (availableSeatsCount > 0) {
                        const option = document.createElement('option');
                        option.value = carriage.id;
                        option.setAttribute('data-schedule-price-id', priceItem.id);
                        option.setAttribute('data-price', priceItem.price);
                        option.setAttribute('data-seat-count', carriage.seat_count);
                        option.setAttribute('data-available-seats', availableSeatsCount);
                        option.textContent = `${carriage.type} (${availableSeatsCount} kursi tersedia)`;
                        carriageSelect.appendChild(option);
                    }
                }
            });

            if (carriageSelect.options.length > 1) {
                carriageSelect.disabled = false;
                carriageSelect.classList.add('bg-white');
                carriageSelect.classList.remove('bg-gray-100');

                carriageSelect.options[1].selected = true;
                updateTotal();

            } else {
                 priceDisplay.textContent = 'Semua kursi pada jadwal ini sudah terisi atau belum memiliki harga.';
            }
        } else {
            priceDisplay.textContent = 'Jadwal ini belum memiliki harga.';
        }
    }

    function updateTotal() {
        const selectedOption = carriageSelect.options[carriageSelect.selectedIndex];
        if (carriageSelect.value === '' && carriageSelect.selectedIndex === 0) {
             priceDisplay.textContent = '-';
             quantityInput.disabled = true;
             return;
        }

        const price = parseFloat(selectedOption?.getAttribute('data-price')) || 0;
        const schedulePriceId = selectedOption?.getAttribute('data-schedule-price-id') || '';
        const selectedCarriageId = selectedOption?.value || '';
        const availableSeatsCount = parseInt(selectedOption?.getAttribute('data-available-seats')) || 0;

        currentCarriageId = selectedCarriageId;

        let quantity = parseInt(quantityInput.value) || 1;
        if (quantity < 1) quantity = 1;

        schedulePriceInput.value = schedulePriceId;
        carriageIdInput.value = selectedCarriageId;
        priceDisplay.textContent = formatRupiah(price);

        if (schedulePriceId) {
            quantityInput.disabled = false;
            quantityInput.classList.add('bg-white');
            quantityInput.classList.remove('bg-gray-100');

            quantityInput.max = availableSeatsCount;

            if (quantity > availableSeatsCount) {
                quantity = availableSeatsCount > 0 ? availableSeatsCount : 1;
            }
        } else {
            quantityInput.disabled = true;
            quantityInput.classList.add('bg-gray-100');
            quantityInput.classList.remove('bg-white');
        }

        const total = price * quantity;
        totalInput.value = total;
        quantityInput.value = quantity;
    }


    function updateStepIndicator(step) {
        document.querySelectorAll('.step-content').forEach(el => el.classList.add('hidden'));
        document.getElementById(`step-${step}`).classList.remove('hidden');

        const progress = (step - 1) / (totalSteps - 1) * 100;
        document.getElementById('step-progress').style.width = `${progress}%`;

        for (let i = 1; i <= totalSteps; i++) {
            const circle = document.getElementById(`circle-${i}`);
            const label = document.getElementById(`label-${i}`);

            const isActive = i <= step;

            if (isActive) {
                circle.classList.remove('border-gray-400', 'bg-white', 'text-gray-400');
                circle.classList.add('border-red-600', 'bg-red-600', 'text-white');
                if (label) label.classList.add('text-red-600');
                if (label) label.classList.remove('text-gray-400');
            } else {
                circle.classList.remove('border-red-600', 'bg-red-600', 'text-white');
                circle.classList.add('border-gray-400', 'bg-white', 'text-gray-400');
                if (label) label.classList.remove('text-red-600');
                if (label) label.classList.add('text-gray-400');
            }
        }
    }

    function validateStep(step) {
        if (step === 1) {
            const scheduleId = scheduleSelect.value;
            const carriageId = carriageSelect.value;
            const quantity = parseInt(quantityInput.value);
            const totalSeatsAvailable = parseInt(quantityInput.max) || 0;

            if (!scheduleId || !carriageId || isNaN(quantity) || quantity <= 0) {
                alert('Mohon lengkapi Jadwal, Kelas Gerbong, dan Jumlah Tiket yang valid.');
                return false;
            }
            if (quantity > totalSeatsAvailable) {
                alert(`Jumlah tiket (${quantity}) melebihi kursi yang tersedia (${totalSeatsAvailable}). Silakan kurangi jumlah tiket.`);
                return false;
            }
            return true;
        }

        else if (step === 2) {
            const passengerInputs = passengerDetailsContainer.querySelectorAll('input[name="passenger_name[]"]');
            let allValid = true;

            passengerInputs.forEach(input => {
                if (input.value.trim() === '') {
                    input.classList.add('border-red-500', 'ring-red-500');
                    allValid = false;
                } else {
                    input.classList.remove('border-red-500', 'ring-red-500');
                }
            });

            if (!allValid) {
                alert('Mohon perbaiki data penumpang. Pastikan semua Nama Lengkap terisi.');
                return false;
            }

            return true;
        }
        return true;
    }

    function generatePassengerFields() {
        const quantity = parseInt(quantityInput.value) || 0;
        const selectedOption = carriageSelect.options[carriageSelect.selectedIndex];
        const selectedCarriageId = selectedOption?.value;

        if (!selectedCarriageId || quantity === 0) {
            passengerDetailsContainer.innerHTML = '<p class="text-gray-500 italic">Silakan pilih jadwal, kelas, dan jumlah tiket di Langkah 1.</p>';
            return;
        }

        passengerDetailsContainer.innerHTML = '';

        for (let i = 1; i <= quantity; i++) {
            const html = `
                <div class="p-4 border border-gray-200 rounded-lg bg-gray-50 passenger-entry">
                    <h4 class="text-sm font-bold text-red-600 mb-3">Penumpang #${i}</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="passenger_name_${i}" class="block text-xs font-medium text-gray-700">Nama Lengkap (Wajib)</label>
                            <input type="text" id="passenger_name_${i}" name="passenger_name[]" required data-index="${i}"
                                class="mt-1 block w-full py-2 px-3 border border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500 text-sm">
                        </div>
                        <div>
                            <label for="passenger_id_${i}" class="block text-xs font-medium text-gray-700">No. Identitas (Opsional)</label>
                            <input type="text" id="passenger_id_${i}" name="passenger_id[]" data-index="${i}"
                                class="mt-1 block w-full py-2 px-3 border border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500 text-sm" placeholder="KTP/Paspor/SIM">
                        </div>
                    </div>
                </div>
            `;
            passengerDetailsContainer.insertAdjacentHTML('beforeend', html);
        }
    }

    function updateSummary() {
        const selectedSchedule = allSchedules.find(s => s.id == scheduleSelect.value);
        const selectedCarriageOption = carriageSelect.options[carriageSelect.selectedIndex];

        const price = parseFloat(selectedCarriageOption?.getAttribute('data-price')) || 0;
        const carriageNameText = selectedCarriageOption?.textContent.split('(')[0].trim();

        const routeText = `${selectedSchedule.origin} → ${selectedSchedule.destination}`;
        const quantity = parseInt(quantityInput.value) || 0;
        const total = formatRupiah(price * quantity);

        document.getElementById('summary-route').textContent = `${routeText} (${carriageNameText})`;
        document.getElementById('summary-price').textContent = formatRupiah(price);
        document.getElementById('summary-quantity').textContent = quantity + ' tiket';
        document.getElementById('summary-total').textContent = total;

        const summaryPassengersList = document.getElementById('summary-passengers');
        summaryPassengersList.innerHTML = '';

        const qty = parseInt(quantity);

        const nameInputs = document.querySelectorAll('input[name="passenger_name[]"]');
        const idInputs = document.querySelectorAll('input[name="passenger_id[]"]');

        for (let i = 0; i < qty; i++) {
            const name = nameInputs[i]?.value || 'Nama belum diisi';
            const idNumber = idInputs[i]?.value || '-';

            const listItem = document.createElement('li');
            listItem.className = 'flex justify-between border-b border-gray-100 py-1 text-xs';
            listItem.innerHTML = `
                <span class="font-medium">P-${i+1}: ${name}</span>
                <span class="text-gray-500">ID: ${idNumber}</span>
            `;
            summaryPassengersList.appendChild(listItem);
        }
    }

    function nextStep(current) {
        if (!validateStep(current)) return;

        if (current === 1) {
            generatePassengerFields();
        } else if (current === 2) {
            updateSummary();
        }

        currentStep = current + 1;
        updateStepIndicator(currentStep);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function prevStep(current) {
        currentStep = current - 1;
        updateStepIndicator(currentStep);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    window.onload = function() {
        updateStepIndicator(currentStep);
    };

    scheduleSelect.addEventListener('change', generateCarriageOptions);
    carriageSelect.addEventListener('change', updateTotal);
    quantityInput.addEventListener('input', updateTotal);
    quantityInput.addEventListener('change', updateTotal);
</script>
@endpush
