<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Booking</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        h1 { text-align: center; margin-bottom: 5px; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Booking</h1>
    <p style="text-align: center; color: #666;">ArenaHub - {{ now()->format('d M Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>User</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>{{ $booking->booking_code }}</td>
                <td>{{ $booking->user->name }}</td>
                <td>{{ $booking->field->name }}</td>
                <td>{{ $booking->booking_date->format('d M Y') }}</td>
                <td>{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                <td>{{ $booking->status }} / {{ $booking->payment_status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
