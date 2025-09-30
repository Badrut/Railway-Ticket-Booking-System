@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')
    <div class="bg-white rounded-xl shadow-lg p-8">
        <div class="flex justify-between items-center mb-8 border-b border-slate-100 pb-4">
            <h2 class="text-3xl font-extrabold text-gray-900">Detail Pesanan #{{ $order->id }}</h2>
            <div class="space-x-4">
                <a href="{{ route('admin.reports.generate', $order->id) }}"
                    class="inline-flex items-center px-4 py-2 bg-[#d90b3d] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="fas fa-file-pdf mr-2"></i> Export PDF
                </a>
                <a href="{{ route('admin.reports') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-lg font-semibold text-sm text-gray-700 uppercase tracking-wider hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>

            </div>

        </div>

        {{-- Informasi Umum Pesanan --}}
        <div class="mb-8 p-6 bg-gray-50 rounded-lg shadow-inner">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Ringkasan Pesanan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500">Pemesan</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $order->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tanggal Pesan</p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status Pembayaran</p>
                    <p class="text-lg font-semibold text-gray-900">
                        <span
                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            {{ $order->status == 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $order->status }}
                        </span>
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Harga</p>
                    <p class="text-lg font-semibold text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Daftar Tiket dalam Pesanan --}}
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Daftar Tiket</h3>
        @if ($order->tickets->isEmpty())
            <div class="p-6 text-center text-gray-500 italic border rounded-lg">
                Tidak ada tiket yang terdaftar untuk pesanan ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Penumpang</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Jadwal</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Gerbong & Kursi</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Harga Tiket</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($order->tickets as $ticket)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $ticket->customer->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $order->trainSchedule->origin }} &rarr; {{ $order->trainSchedule->destination }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $ticket->carriage->carriage_number }} - Kursi {{ $ticket->seat_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    Rp
                                    {{ number_format($order->trainSchedule->schedulePrices->first()->price ?? 0, 0, ',', '.') }}

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
