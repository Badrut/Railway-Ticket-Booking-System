<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Pemesanan #{{ $order->id }}</title>

    <style>
        /* Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #1b1b18;
            background: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* Header Styling - Updated */
        .header {
            background: white;
            color: #1b1b18;
            padding: 25px;
            text-align: center;
            position: relative;
            border-bottom: 2px solid #e3e3e0;
        }

        .header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #d90b3d, #b21f1f);
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .logo {
            width: 100px;
            height: 80px;
            background: white;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo img {
            width: 80px;
            height: auto;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 600;
            color: #d90b3d;
        }

        .title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
            color: #1b1b18;
        }

        .subtitle {
            font-size: 16px;
            color: #706f6c;
        }

        .order-id {
            background: #f5f5f5;
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            margin-top: 15px;
            font-weight: 600;
            color: #d90b3d;
        }

        /* Content Styling */
        .content {
            padding: 30px;
        }

        .section {
            margin-bottom: 30px;
            padding: 20px;
            border-radius: 8px;
            background: #fdfdfc;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border: 1px solid #e3e3e0;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #d90b3d;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e3e3e0;
            display: flex;
            align-items: center;
        }

        .section-title svg {
            margin-right: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .info-item {
            display: flex;
            margin-bottom: 10px;
        }

        .info-label {
            font-weight: 600;
            min-width: 140px;
            color: #706f6c;
        }

        .info-value {
            font-weight: 500;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-paid {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .status-pending {
            background: #fff3e0;
            color: #ef6c00;
        }

        .status-cancelled {
            background: #ffebee;
            color: #c62828;
        }

        /* Ticket Styling - Updated */
        .tickets-container {
            display: grid;
            gap: 20px;
        }

        .ticket {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-left: 4px solid #d90b3d;
            position: relative;
            overflow: hidden;
        }

        .ticket::before {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 0;
            height: 0;
            border-style: solid;
            border-width: 0 40px 40px 0;
            border-color: transparent #d90b3d transparent transparent;
        }

        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #e3e3e0;
            position: relative;
        }

        .passenger-name {
            font-size: 18px;
            font-weight: 600;
            color: #1b1b18;
            flex: 1;
        }

        .ticket-logos {
            display: flex;
            flex-direction: row;
            align-items: flex-end;
            gap: 5px;
            position: absolute;
            top: 0;
            right: 0;
        }

        .ticket-logos img {
            width: 60px;
            height: auto;
        }

        .ticket-id {
            font-size: 12px;
            color: #706f6c;
            background: #f5f5f5;
            padding: 3px 8px;
            border-radius: 4px;
            margin-top: 5px;
        }

        .ticket-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 10px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 12px;
            color: #706f6c;
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: 600;
            font-size: 15px;
        }

        .route {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: #1b1b18;
        }

        .route-arrow {
            margin: 0 10px;
            color: #d90b3d;
            font-weight: bold;
        }

        .price {
            font-size: 18px;
            font-weight: 700;
            color: #d90b3d;
            text-align: right;
        }

        /* Summary Styling */
        .summary {
            background: linear-gradient(135deg, #d90b3d, #b21f1f);
            color: white;
            padding: 20px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-label {
            font-size: 16px;
        }

        .summary-value {
            font-size: 24px;
            font-weight: 700;
        }

        /* Footer Styling */
        .footer {
            padding: 20px;
            text-align: center;
            background: #f5f5f5;
            border-top: 1px solid #e3e3e0;
            font-size: 12px;
            color: #706f6c;
        }

        .signature {
            margin-top: 40px;
            text-align: right;
        }

        .signature-line {
            display: inline-block;
            width: 200px;
            border-top: 1px solid #706f6c;
            margin-bottom: 5px;
        }

        /* Utility Classes */
        .text-center {
            text-align: center;
        }

        .mb-10 {
            margin-bottom: 10px;
        }

        .mt-20 {
            margin-top: 20px;
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                border-radius: 0;
            }

            .header {
                background: white !important;
                -webkit-print-color-adjust: exact;
            }

            .summary {
                background: #d90b3d !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo-container">
                <div class="logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Whoosh">
                </div>
                <div class="logo-text">WHOOSH RAILWAY</div>
                <div class="logo">
                    <img src="{{ asset('images/kcic.png') }}" alt="Logo KCIC">
                </div>
            </div>
            <h1 class="title">TIKET KERETA API</h1>
            <p class="subtitle">Laporan Pemesanan Tiket Perjalanan</p>
            <div class="order-id">Nomor Pemesanan: #{{ $order->id }}</div>
        </div>

        <div class="content">
            <!-- Informasi Pemesan -->
            <div class="section">
                <h2 class="section-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z"
                            fill="#d90b3d" />
                    </svg>
                    INFORMASI PEMESAN
                </h2>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Nama Lengkap:</span>
                        <span class="info-value">{{ $order->user->name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value">{{ $order->user->email }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Tanggal Pemesanan:</span>
                        <span class="info-value">{{ date('d/m/Y H:i', strtotime($order->order_date)) }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status:</span>
                        <span class="info-value">
                            <span
                                class="status-badge status-{{ strtolower($order->status) }}">{{ ucfirst($order->status) }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Informasi Perjalanan -->
            <div class="section">
                <h2 class="section-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12 2C8.13 2 5 5.13 5 9C5 14.25 12 22 12 22C12 22 19 14.25 19 9C19 5.13 15.87 2 12 2ZM12 11.5C10.62 11.5 9.5 10.38 9.5 9C9.5 7.62 10.62 6.5 12 6.5C13.38 6.5 14.5 7.62 14.5 9C14.5 10.38 13.38 11.5 12 11.5Z"
                            fill="#d90b3d" />
                    </svg>
                    INFORMASI PERJALANAN
                </h2>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Nama Kereta:</span>
                        <span class="info-value">{{ $order->trainSchedule->train->name ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Rute:</span>
                        <span class="info-value route">
                            <span>{{ $order->trainSchedule->origin }}</span>
                            <span class="route-arrow">→</span>
                            <span>{{ $order->trainSchedule->destination }}</span>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Waktu Keberangkatan:</span>
                        <span
                            class="info-value">{{ date('d/m/Y H:i', strtotime($order->trainSchedule->departure_time)) }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Waktu Kedatangan:</span>
                        <span
                            class="info-value">{{ date('d/m/Y H:i', strtotime($order->trainSchedule->arrival_time)) }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Durasi Perjalanan:</span>
                        <span class="info-value">
                            @php
                                $departure = \Carbon\Carbon::parse($order->trainSchedule->departure_time);
                                $arrival = \Carbon\Carbon::parse($order->trainSchedule->arrival_time);
                                $duration = $departure->diff($arrival);
                                echo $duration->format('%h jam %i menit');
                            @endphp
                        </span>
                    </div>
                </div>
            </div>

            <!-- Detail Tiket -->
            <div class="section">
                <h2 class="section-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M15 5V12H9V5H11V10H13V5H15ZM20 5H17V3C17 2.45 16.55 2 16 2H8C7.45 2 7 2.45 7 3V5H4C2.9 5 2 5.9 2 7V19C2 20.1 2.9 21 4 21H20C21.1 21 22 20.1 22 19V7C22 5.9 21.1 5 20 5ZM20 19H4V7H7V8H9V7H15V8H17V7H20V19Z"
                            fill="#d90b3d" />
                    </svg>
                    DETAIL TIKET ({{ count($order->tickets) }} Tiket)
                </h2>
                <div class="tickets-container">
                    @foreach ($order->tickets as $index => $ticket)
                        <div class="ticket">
                            <div class="ticket-header">
                                <div class="passenger-info">
                                    <div class="passenger-name">{{ $ticket->customer->name }}</div>
                                    <div class="ticket-id">Tiket #{{ $index + 1 }}</div>
                                </div>
                                <div class="ticket-logos">
                                    <img src="{{ asset('images/logo.png') }}" alt="Logo Whoosh">
                                    <img src="{{ asset('images/kcic.png') }}" alt="Logo KCIC">
                                </div>
                            </div>
                            <div class="ticket-details">
                                <div class="detail-item">
                                    <span class="detail-label">Rute Perjalanan</span>
                                    <span class="detail-value route">
                                        <span>{{ $order->trainSchedule->origin }}</span>
                                        <span class="route-arrow">→</span>
                                        <span>{{ $order->trainSchedule->destination }}</span>
                                    </span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Gerbong & Kursi</span>
                                    <span class="detail-value">Gerbong {{ $ticket->carriage->carriage_number }} - Kursi
                                        {{ $ticket->seat_number }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Waktu Keberangkatan</span>
                                    <span
                                        class="detail-value">{{ date('d/m/Y H:i', strtotime($order->trainSchedule->departure_time)) }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Harga Tiket</span>
                                    <span class="detail-value price">Rp
                                        {{ number_format($order->trainSchedule->schedulePrices->first()->price ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Ringkasan Pembayaran -->
            <div class="summary">
                <div class="summary-label">TOTAL PEMBAYARAN</div>
                <div class="summary-value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
            </div>

            <!-- Tanda Tangan -->
            <div class="signature">
                <div class="signature-line"></div>
                <div>Tanda Tangan Petugas</div>
            </div>
        </div>

        <div class="footer">
            <p>Dokumen ini dicetak secara otomatis oleh sistem. Untuk pertanyaan lebih lanjut, hubungi customer service
                kami.</p>
            <p>Terima kasih telah menggunakan layanan Whoosh Railway</p>
        </div>
    </div>
</body>

</html>
