<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Order::select(
            'orders.id',
            'users.name as user_name',
            'orders.order_date',
            'orders.quantity',
            'orders.total_price',
            'orders.status',
            'train_schedules.origin',
            'train_schedules.destination',
            'trains.name as train_name'
        )
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->join('train_schedules', 'orders.train_schedule_id', '=', 'train_schedules.id')
            ->join('trains', 'train_schedules.train_id', '=', 'trains.id')
            ->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID Pemesanan',
            'Nama Pemesan',
            'Tanggal Pemesanan',
            'Jumlah Tiket',
            'Total Harga',
            'Status',
            'Stasiun Asal',
            'Stasiun Tujuan',
            'Nama Kereta'
        ];
    }

    /**
     * @param mixed $order
     * @return array
     */
    public function map($order): array
    {
        return [
            $order->id,
            $order->user_name,
            \Carbon\Carbon::parse($order->order_date)->format('d-m-Y H:i'),
            $order->quantity,
            'Rp ' . number_format($order->total_price, 0, ',', '.'),
            $order->status,
            $order->origin,
            $order->destination,
            $order->train_name,
        ];
    }

    /**
     * @param Worksheet $sheet
     */
    public function styles(Worksheet $sheet)
    {

        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'd90b3d',
                ],
            ],
            'font' => [
                'color' => ['rgb' => 'FFFFFF']
            ]
        ]);
        
        foreach (range('A', 'J') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
    }
}
