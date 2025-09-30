<?php

namespace App\Http\Controllers;

use App\Models\Train;
use Illuminate\Http\Request;

class TrainController extends Controller
{
    public function index()
    {
        $trains = Train::withCount('carriages')->get();

        return view('admin.trains.index', compact('trains'));
    }

    public function create()
    {


        return view('admin.trains.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:trains,name',
            'max_carriages' => 'required'
        ]);

        $train = Train::create([
            'name' => $request->name,
            'max_carriages' => $request->max_carriages
        ]);

        return redirect()->route('admin.trains.index')->with('success', 'Train created successfully.');
    }

    public function edit($id)
    {
        $trains = Train::findorFail($id);

        return view('admin.trains.edit', compact('trains'));
    }

    public function update($id, Request $request)
    {
        $trains = Train::findorFail($id);

        $trains->name = $request->name;
        $trains->save();

        return redirect()->route('admin.trains.index')->with('success', 'Train updated successfully.');
    }

    public function destroy($id)
    {
        $trains = Train::findOrFail($id);

        $trains->delete();

        return redirect()->route('admin.trains.index')->with('success', 'Train Delete successfully.');
    }
}
