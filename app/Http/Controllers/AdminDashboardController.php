<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Train;
use App\Models\TrainSchedule;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = User::count();
        $train = Train::count();
        $schedule = TrainSchedule::count();
        $order = Order::count();

        return view('admin.dashboard', compact('user', 'train', 'schedule', 'order'));
    }
}
