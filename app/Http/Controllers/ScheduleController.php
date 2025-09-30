<?php

namespace App\Http\Controllers;

use App\Models\Carriage;
use App\Models\SchedulePrice;
use App\Models\Train;
use App\Models\TrainSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;


class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = TrainSchedule::with('train', 'carriages')->get();
        return view('admin.schedule.index', compact('schedules'));
    }

    public function create()
    {
        $trains = Train::with('carriages')->get();
        return view('admin.schedule.create', compact('trains'));
    }

    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'train_id' => 'required|exists:trains,id',
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255|different:origin',
            'departure_date' => 'required|date',
            'departure_time' => 'required|date_format:H:i',
            'arrival_date' => 'required|date|after_or_equal:departure_date',
            'arrival_time' => 'required|date_format:H:i',
            'carriages' => 'nullable|array',
            'carriages.*.id' => 'required|exists:carriages,id',
            'carriages.*.price' => 'required|numeric|min:0',
        ]);

        $departureDateTime = Carbon::parse($validatedData['departure_date'] . ' ' . $validatedData['departure_time']);
        $arrivalDateTime   = Carbon::parse($validatedData['arrival_date'] . ' ' . $validatedData['arrival_time']);

        if ($arrivalDateTime->lessThanOrEqualTo($departureDateTime)) {
            dd('step 3 - gagal karena waktu kedatangan <= keberangkatan', $arrivalDateTime, $departureDateTime, $validatedData);
        }

        $schedule = TrainSchedule::create([
            'train_id' => $validatedData['train_id'],
            'origin' => $validatedData['origin'],
            'destination' => $validatedData['destination'],
            'departure_time' => $departureDateTime,
            'arrival_time' => $arrivalDateTime,
        ]);

        if (!empty($validatedData['carriages'])) {
            foreach ($validatedData['carriages'] as $carriage) {
                SchedulePrice::create([
                    'train_schedule_id' => $schedule->id,
                    'carriage_id' => $carriage['id'],
                    'price' => $carriage['price'],
                ]);
            }
        }

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan dengan konfigurasi gerbong.');
    }



    public function edit($id)
    {
        $schedule = TrainSchedule::findOrFail($id);
        $trains = Train::all();
        return view('admin.schedule.edit', compact('schedule', 'trains'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'train_id' => 'required|exists:trains,id',
            'origin_station' => 'required|string',
            'destination_station' => 'required|string|different:origin_station',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
        ]);

        $departureDateTime = Carbon::parse($validatedData['departure_time']);
        $arrivalDateTime = Carbon::parse($validatedData['arrival_time']);

        $schedule = TrainSchedule::findOrFail($id);
        $schedule->update([
            'train_id' => $request->input('train_id'),
            'origin' => $request->input('origin_station'),
            'destination' => $request->input('destination_station'),
            'departure_date' => $departureDateTime->toDateString(),
            'departure_time' => $departureDateTime->toTimeString(),
            'arrival_time' => $arrivalDateTime->toTimeString(),
        ]);

        return redirect()->route('admin.schedules.index')->with('success', 'Schedule updated successfully.');
    }

    public function delete($id)
    {
        $schedule = TrainSchedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('success', 'Schedule deleted successfully.');
    }

    public function show($id)
    {
        $schedule = TrainSchedule::findOrFail($id);
        return view('admin.schedule.show', compact('schedule'));
    }

    public function addCarriages(TrainSchedule $schedule)
    {
        // Get all available carriages from the database

        $existingCarriageIds = $schedule->carriages()->pluck('carriages.id')->toArray();
        $availableCarriages = Carriage::whereNotIn('id', $existingCarriageIds)->get();
        $schedulePrice = SchedulePrice::all();

        return view('admin.schedule.add_carriage', compact('schedule', 'availableCarriages'));
    }

    public function storeCarriages(Request $request, TrainSchedule $schedule)
    {
        $request->validate([
            'carriages' => 'required|array|min:1',
            'carriages.*.id' => 'required|exists:carriages,id',
            'carriages.*.price' => 'required|numeric|min:0',
        ], [
            'carriages.required' => 'Konfigurasi gerbong wajib diisi.',
            'carriages.min' => 'Setidaknya harus ada satu gerbong.',
        ]);

        $train = $schedule->train;
        if (count($request->input('carriages')) + $schedule->carriages()->count() > $train->max_carriages) {
            return back()->withErrors(['carriages' => 'Jumlah gerbong melebihi batas maksimum untuk kereta ini.'])->withInput();
        }

        foreach ($request->input('carriages') as $carriageData) {
            $schedule->carriages()->attach($carriageData['id'], [
                'price' => $carriageData['price']
            ]);
        }

        return redirect()->route('admin.schedule.show', $schedule->id)->with('success', 'Gerbong berhasil ditambahkan ke jadwal.');
    }
}
