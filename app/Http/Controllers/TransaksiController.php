<?php

namespace App\Http\Controllers;

use App\Models\Carriage;
use App\Models\Customer;
use App\Models\Order;
use App\Models\SchedulePrice;
use App\Models\TrainSchedule;
use App\Models\TrainTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function index()
    {
        $transactions = [];
        $routes = [];
        $schedules = TrainSchedule::with('schedulePrices', 'carriages')->where('departure_time', '>=', now()->toDateString())->get();

        return view('admin.transaksi.index' , compact('transactions' , 'routes', 'schedules'));
    }


    public function store(Request $request)
    {
        // --- 1. Persiapan Awal ---
        $code_order = strtoupper('KCIC' . date('ymd') . rand(100, 999));
        $userId = Auth::user()->id;

        // dd(1, 'Initial Request Data', $request->all()); // DD 1: Melihat semua data dari form

        // --- 2. Validasi Input yang Disesuaikan dengan Tampilan Blade ---
        $request->validate([
            'carriage_id' => 'required|integer|exists:carriages,id',
            'schedule_id' => 'required|integer|exists:train_schedules,id',
            'schedule_price_id' => 'required|integer|exists:schedule_prices,id',
            'quantity' => 'required|integer|min:1',

            'passenger_name' => 'required|array',
            'passenger_name.*' => 'required|string|max:255',

            'passenger_id' => 'nullable|array',
            'passenger_id.*' => 'nullable|string|digits_between:10,20',
        ]);

        // dd(2, 'After Validation', $request->only('carriage_id', 'schedule_id', 'quantity', 'passenger_name', 'passenger_id')); // DD 2: Memastikan Validasi Lolos

        $carriageId = $request->carriage_id;
        $scheduleId = $request->schedule_id;
        $totalTickets = (int) $request->quantity;

        $passengerNames = $request->input('passenger_name', []);
        $passengerIds = $request->input('passenger_id', []);

        // Cek Konsistensi Kuantitas
        if (count($passengerNames) !== $totalTickets) {
            return redirect()->back()->withErrors([
                'quantity' => 'Jumlah data Nama Penumpang tidak konsisten dengan jumlah tiket.'
            ])->withInput();
        }

        $schedulePrice = SchedulePrice::findOrFail($request->schedule_price_id);
        $totalPrice = $schedulePrice->price * $totalTickets;

        // dd(3, 'Price Calculation', compact('schedulePrice', 'totalPrice')); // DD 3: Cek perhitungan harga

        DB::beginTransaction();

        try {
            // --- 3. Concurrency Check (Lock Gerbong) ---
            $carriage = Carriage::where('id', $carriageId)->lockForUpdate()->first();

            // dd(4, 'Carriage Lock & Availability', ['carriage' => $carriage, 'available_seats' => $carriage->seat_count - $carriage->used_seat, 'needed_seats' => $totalTickets]); // DD 4: Cek ketersediaan kursi

            if (!$carriage) {
                throw new \Exception("Gerbong tidak ditemukan.");
            }

            $availableSeats = $carriage->seat_count - $carriage->used_seat;

            if ($availableSeats < $totalTickets) {
                DB::rollBack();
                return redirect()->back()->withErrors([
                    'quantity' => 'Jumlah tiket melebihi kursi yang tersedia saat ini. Silakan ulangi transaksi.'
                ])->withInput();
            }

            // --- 4. Tentukan Nomor Kursi Awal ---
            $maxSeat = TrainTicket::where('carriage_id', $carriageId)
                ->whereHas('order', function ($query) use ($scheduleId) {
                    $query->where('train_schedule_id', $scheduleId);
                })
                ->max(DB::raw('CAST(seat_number AS UNSIGNED)'));

            $currentSeatNumber = ($maxSeat) ? $maxSeat + 1 : 1;

            // dd(5, 'Seat Number Logic', compact('maxSeat', 'currentSeatNumber')); // DD 5: Cek logika penentuan nomor kursi

            // --- 5. Simpan Order Utama ---
            $order = Order::create([
                'train_schedule_id' => $scheduleId,
                'user_id' => $userId,
                'order_date' => now()->toDateString(),
                'quantity' => $totalTickets,
                'total_price' => $totalPrice,
                'status' => 'success',
            ]);

            // dd(6, 'Order Created', $order); // DD 6: Order berhasil dibuat

            // --- 6. Simpan Detail Tiket dan Customer ---
            for ($i = 0; $i < $totalTickets; $i++) {
                $name = $passengerNames[$i];
                $nik = $passengerIds[$i] ?? null;

                if (!empty($nik)) {
                    $customer = Customer::firstOrCreate(
                        ['nik' => $nik],
                        ['name' => $name, 'user_id' => $userId]
                    );
                } else {
                    $customer = Customer::create([
                        'name' => $name,
                        'user_id' => $userId,
                        'nik' => null
                    ]);
                }
                // $code = strtoupper('KCIC' . date('ymd') . rand(100, 999));
                // dd(7, "Before creating Ticket #{$i}", compact('customer', 'currentSeatNumber' , 'code')); // DD 7: Cek data Customer dan Nomor Kursi sebelum buat tiket

                // dd($code);
                TrainTicket::create([
                    'order_id' => $order->id,
                    'customer_id' => $customer->id,
                    'carriage_id' => $carriageId,
                    'code_oder' => $order->id,
                    'status' => 'used',
                ]);
            }

            // --- 7. Update Kursi Terpakai di Gerbong ---
            $carriage->used_seats = $carriage->used_seats + $totalTickets;
            $carriage->save();

            // dd(8, 'Carriage Updated & Committing', $carriage); // DD 8: Cek status gerbong sebelum commit

            DB::commit();

            // --- 8. Redirect Sukses ---
            return redirect()->route('admin.transaction.index')
                ->with('success', 'Transaksi dengan kode ' . strtoupper('KCIC' . date('ymd') . rand(100, 999)) .
                    ' berhasil diselesaikan. Total Bayar: ' .
                    'Rp ' . number_format($totalPrice, 0, ',', '.'));
        } catch (\Exception $e) {
            DB::rollBack();

            dd(9, 'Transaction Rolled Back', $e->getMessage()); // DD 9: Menangkap dan menampilkan error jika terjadi exception

            return redirect()->back()->withErrors([
                'error' => 'Terjadi kesalahan pada proses transaksi: ' . $e->getMessage()
            ])->withInput();
        }
    }
}
