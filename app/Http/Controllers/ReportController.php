<?php

namespace App\Http\Controllers;

use App\Exports\OrdersExport;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function reports()
    {
        $orders = Order::with('user')->get();
        // dd($orders);
        return view('admin.report.index', compact('orders'));
    }

    public function show($reportId)
    {
        $order = Order::with([
            'user',
            'trainSchedule.schedulePrices',
            'tickets.carriage',
            'tickets.customer'
        ])->findOrFail($reportId);

        return view('admin.report.show', compact('order'));
    }

    public function exportPdf($reportId)
    {
        $order = Order::with([
            'user',
            'trainSchedule' => function ($query) {
                $query->with(['train', 'schedulePrices.carriage']);
            },
            'tickets' => function ($query) {
                $query->with(['carriage', 'customer']);
            }
        ])->findOrFail($reportId);

        // return view('admin.report.pdf', compact('order'));
        $pdf = Pdf::loadView('admin.report.pdf', compact('order'))
            ->setPaper('A4', 'portrait');

        return $pdf->download("laporan-order-{$order->id}.pdf");
    }

    public function exportExcel()
    {
        return Excel::download(new OrdersExport, 'laporan_pemesanan.xlsx');
    }
}
