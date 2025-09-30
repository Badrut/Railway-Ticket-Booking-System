@extends('layouts.admin')

@section('title', 'Manajemen Jadwal Kereta')

@section('content')
    <div class="bg-white rounded-2xl shadow-md p-6 mx-auto">
        {{-- Success Message --}}
        @if (session('success'))
            <div class="flex items-center p-4 mb-6 bg-green-50 border-l-4 border-green-500 rounded-lg shadow-sm transition-all duration-300 hover:shadow-md"
                role="alert">
                <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <div class="text-green-800 font-medium">{{ session('success') }}</div>
            </div>
        @endif

        <div
            class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-xl font-bold text-gray-900">Daftar Jadwal Kereta</h2>
            <a href="{{ route('admin.schedules.create') }}"
                class="inline-flex items-center px-4 py-2 bg-[#d90b3d] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Jadwal
            </a>
        </div>

        <div class="overflow-x-auto rounded-lg border border-gray-100">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Kereta
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Rute
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Waktu
                        </th>
                        <th scope="col"
                            class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($schedules as $schedule)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $schedule->train->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                <div class="flex items-center">
                                    <span class="font-semibold text-gray-900">{{ $schedule->origin }}</span>
                                    <svg class="h-4 w-4 mx-2 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7"></path>
                                    </svg>
                                    <span class="font-semibold text-gray-900">{{ $schedule->destination }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <div class="flex flex-col space-y-1">
                                    <div><span class="font-semibold text-gray-900">Berangkat:</span>
                                        {{ \Carbon\Carbon::parse($schedule->departure_time)->format('d M Y, H:i') }}</div>
                                    <div><span class="font-semibold text-gray-900">Tiba:</span>
                                        {{ \Carbon\Carbon::parse($schedule->arrival_time)->format('d M Y, H:i') }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                                <a href="{{ route('admin.schedules.show', $schedule->id) }}"
                                    class="text-blue-600 hover:text-blue-800 transition-colors duration-200">
                                    <i class="fas fa-info-circle mr-1"></i> Detail
                                </a>
                                <a href="{{ route('admin.schedules.edit', $schedule->id) }}"
                                    class="text-indigo-600 hover:text-indigo-800 transition-colors duration-200">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <form action="{{ route('admin.schedules.destroy', $schedule->id) }}" method="POST"
                                    class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-800 transition-colors duration-200"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">
                                        <i class="fas fa-trash-alt mr-1"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500 italic">
                                Belum ada jadwal yang tersedia. Silakan tambahkan jadwal baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
