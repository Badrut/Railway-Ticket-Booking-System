<?php

namespace App\Http\Controllers;

use App\Models\Carriage;
use App\Models\Train;
use Illuminate\Http\Request;

class CarriageController extends Controller
{
    public function index()
    {
        $carriages = Carriage::with('train')->get();

        return view('admin.carriage.index', compact('carriages'));
    }

    public function create()
    {
        $trains = Train::all();
        return view('admin.carriage.create', compact('trains'));
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'train_id' => 'required|exists:trains,id',
            'carriage_number' => 'required|integer|min:1',
            'type' => 'required|string|in:Executive,Business,Economy',
            'seat_count' => 'required|integer|min:1',
        ]);

        $carriage = Carriage::create([
            'train_id' => $credentials['train_id'],
            'carriage_number' => $credentials['carriage_number'],
            'type' => $credentials['type'],
            'seat_count' => $credentials['seat_count']
        ]);

        return redirect('/admin/carriages');
    }

    public function edit($id)
    {
        $trains = Train::all();
        $carriage = Carriage::findorfail($id);
        return view('admin.carriage.edit', compact('trains', 'carriage'));
    }

    public function update(Request $request, $id)
    {
        $carriage = Carriage::findorfail($id);

        $credentials = $request->validate([
            'train_id' => 'required|exists:trains,id',
            'carriage_name' => 'required|string|max:255',
            'carriage_number' => 'required|integer|min:1',
            'type' => 'required|string|in:Executive,Business,Economy',
            'seat_count' => 'required|integer|min:1',
        ]);

        $carriage->update([
            'train_id' => $credentials['train_id'],
            'carriage_name' => $credentials['carriage_name'],
            'carriage_number' => $credentials['carriage_number'],
            'type' => $credentials['type'],
            'seat_count' => $credentials['seat_count']
        ]);

        return redirect('/admin/carriages');
    }

    public function delete($id)
    {
        $carriage = Carriage::findorfail($id);
        $carriage->delete();

        return redirect('/admin/carriages');
    }
}
