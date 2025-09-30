@extends('layouts.admin')

@section('title', 'Detail Jadwal Kereta')

@section('content')
    <div class="bg-white rounded-xl shadow-lg p-8">

        {{-- Header dan tombol kembali --}}
        <div class="flex justify-between items-center mb-8 border-b border-slate-300 pb-4">
            <h2 class="text-3xl font-extrabold text-gray-900">Detail Jadwal</h2>
            <a href="{{ route('admin.schedules.index') }}"
                class="inline-flex items-center px-6 py-3 bg-gray-200 border border-transparent rounded-lg font-semibold text-sm text-gray-700 uppercase tracking-wider hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-300 transform hover:scale-105">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Kembali
            </a>
        </div>

        {{-- Detail Jadwal --}}
        <div class="mb-8 p-6 bg-gray-50 rounded-lg shadow-inner">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Utama</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500">Kereta</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $schedule->train->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Rute</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $schedule->origin }} &rarr;
                        {{ $schedule->destination }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Waktu Berangkat</p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ \Carbon\Carbon::parse($schedule->departure_time)->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Waktu Tiba</p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ \Carbon\Carbon::parse($schedule->arrival_time)->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>

        {{-- Bagian Manajemen Gerbong --}}
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold text-gray-900">Gerbong yang Tersedia ({{ $schedule->carriages->count() }})</h3>
            <a href="{{ route('admin.schedules.carriages.create', $schedule->id) }}"
                class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-lg font-semibold text-sm hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 transition-all duration-300 transform hover:scale-105">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Gerbong
            </a>
        </div>

        @if ($schedule->carriages->isEmpty())
            <div class="p-6 text-center text-gray-500 italic border rounded-lg">
                Belum ada gerbong yang ditambahkan ke jadwal ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Nomor Gerbong</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Tipe Gerbong</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Harga</th>
                            <th class="relative px-6 py-3">
                                <span class="sr-only">Aksi</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($schedule->carriages as $carriage)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $carriage->carriage_number }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $carriage->type }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">Rp
                                    {{ number_format($carriage->pivot->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <form
                                        action="{{ route('admin.schedules.carriages.destroy', ['schedule' => $schedule->id, 'carriage' => $carriage->id]) }}"
                                        method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:text-red-800 transition-colors duration-200"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus gerbong ini dari jadwal?')">
                                            <i class="fas fa-trash-alt"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
