@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800">Total User</h3>
            <p class="text-3xl font-bold text-[#d90b3d] mt-2">{{ $user }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800">Total Kereta</h3>
            <p class="text-3xl font-bold text-[#d90b3d] mt-2">{{ $train }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800">Total Jadwal</h3>
            <p class="text-3xl font-bold text-[#d90b3d] mt-2">{{ $schedule }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800">Total Order</h3>
            <p class="text-3xl font-bold text-[#d90b3d] mt-2">{{ $order }}</p>
        </div>

    </div>
@endsection
