<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Booking Invoice</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; } /* Font này hỗ trợ tiếng Việt cơ bản */
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #333; }
        .details { margin-bottom: 20px; width: 100%; border-collapse: collapse; }
        .details td { padding: 5px; }
        .box { border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; }
        .total { text-align: right; font-size: 18px; font-weight: bold; color: #d9534f; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table.data th, table.data td { border: 1px solid #000; padding: 8px; text-align: left; }
        table.data th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="header">
        <h1>TOUR BOOKING CONFIRMATION</h1>
        <p>Code: #{{ $booking->booking_code }}</p>
    </div>

    <div class="box">
        <h3>Customer Information</h3>
        <p><strong>Name:</strong> {{ $booking->customer->full_name }}</p>
        <p><strong>Phone:</strong> {{ $booking->customer->phone }}</p>
        <p><strong>Email:</strong> {{ $booking->customer->email }}</p>
    </div>

    <div class="box">
        <h3>Tour Details</h3>
        <p><strong>Program:</strong> {{ $booking->tourDate->tourProgram->name }}</p>
        <p><strong>Departure:</strong> {{ $booking->tourDate->start_date->format('d/m/Y') }}</p>
        <p><strong>Duration:</strong> {{ $booking->tourDate->tourProgram->duration_days }} Days / {{ $booking->tourDate->tourProgram->duration_nights }} Nights</p>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>Description</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Tour Ticket (Adult)</td>
                <td>{{ $booking->number_of_guests }}</td>
                <td>{{ number_format($booking->total_price) }} VND</td>
            </tr>
        </tbody>
    </table>

    <p class="total">TOTAL: {{ number_format($booking->total_price) }} VND</p>

    <div style="margin-top: 50px; text-align: center; font-size: 12px; color: #777;">
        <p>Thank you for choosing us!</p>
        <p>Hotline: 1900 1234 - Website: www.touroperator.com</p>
    </div>
</body>
</html>