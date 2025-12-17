<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $booking->booking_code }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.5; font-size: 14px; }
        .container { max-width: 800px; margin: 0 auto; padding: 40px; border: 1px solid #eee; }
        
        /* HEADER STYLES */
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; border: none; }
        .header-table td { border: none; vertical-align: top; }
        
        .company-logo img { max-height: 80px; max-width: 200px; margin-bottom: 10px; }
        .company-info h2 { margin: 0; color: #111; font-size: 1.4em; }
        .company-info p { margin: 5px 0; color: #555; font-size: 0.9em; }
        
        .invoice-details { text-align: right; }
        .invoice-details h1 { margin: 0; color: #d97706; font-size: 2em; letter-spacing: 1px; }
        .invoice-details .badge { 
            background: #f3f4f6; padding: 5px 10px; border-radius: 4px; 
            font-weight: bold; font-size: 1.1em; color: #333; display: inline-block; margin-top: 5px;
        }

        /* SECTION STYLES */
        .section-title { 
            border-bottom: 2px solid #eee; padding-bottom: 5px; margin-bottom: 15px; margin-top: 30px;
            font-size: 1.1em; font-weight: bold; color: #111; text-transform: uppercase;
        }

        .info-grid { display: flex; justify-content: space-between; gap: 20px; }
        .box { flex: 1; background: #fafafa; padding: 15px; border-radius: 5px; }
        .box p { margin: 0 0 5px 0; }
        .label { font-weight: bold; color: #555; width: 80px; display: inline-block; }

        /* TABLE STYLES */
        .items-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .items-table th { background: #333; color: #fff; text-align: left; padding: 10px; }
        .items-table td { border-bottom: 1px solid #eee; padding: 10px; }
        .items-table .total-row td { border-top: 2px solid #333; font-weight: bold; font-size: 1.2em; background: #fff; }

        .footer { margin-top: 60px; text-align: center; font-size: 0.85em; color: #777; border-top: 1px solid #eee; padding-top: 20px; }
        
        @media print {
            .no-print { display: none !important; }
            .container { border: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="no-print" style="text-align: right; margin-bottom: 20px;">
            <button onclick="window.print()" style="padding: 10px 20px; background: #2563eb; color: white; border: none; cursor: pointer; border-radius: 5px; font-weight: bold;">🖨 Print Invoice</button>
        </div>

        <table class="header-table">
            <tr>
                <td width="60%">
                    <div class="company-info">
                        @if($company && $company->logo)
                            <div class="company-logo">
                                @php
                                    // 1. Lấy đường dẫn từ DB
                                    $logoPath = $company->logo;
                                    // 2. Loại bỏ tiền tố 'public/' nếu tồn tại, để đảm bảo đường dẫn sạch
                                    if (str_starts_with($logoPath, 'public/')) {
                                        $logoPath = substr($logoPath, 7);
                                    }
                                @endphp
                                
                                <img src="{{ asset('storage/' . $logoPath) }}" 
                                    alt="Company Logo"
                                    style="max-height: 80px;">
                            </div>
                        @endif

                        <h2>{{ $company->name ?? 'TOUR OPERATOR NAME' }}</h2>
                        <p>📍 {{ $company->address ?? '123 Street Name, City, Country' }}</p>
                        <p>📞 {{ $company->phone ?? '+84 912 345 678' }} | ✉️ {{ $company->email ?? 'contact@company.com' }}</p>
                        @if(isset($company->website)) <p>🌐 {{ $company->website }}</p> @endif
                    </div>
                </td>

                <td width="40%" class="invoice-details">
                    <h1>INVOICE</h1>
                    <div class="badge">#{{ $booking->booking_code }}</div>
                    <p style="margin-top: 10px; color: #555;">
                        Date: {{ $booking->created_at->format('d/m/Y') }}<br>
                        Status: <span style="text-transform: capitalize;">{{ $booking->payment_status }}</span>
                    </p>
                </td>
            </tr>
        </table>

        <div class="info-grid">
            <div class="box">
                <div class="section-title" style="margin-top: 0; border: none; padding-bottom: 0;">BILL TO</div>
                <p><strong>{{ $booking->customer_name }}</strong></p>
                <p>{{ $booking->customer_phone }}</p>
                <p>{{ $booking->customer_email }}</p>
                @if($booking->customer_notes)
                    <p style="margin-top: 10px; font-style: italic; color: #666;">Note: {{ $booking->customer_notes }}</p>
                @endif
            </div>

            <div class="box">
                <div class="section-title" style="margin-top: 0; border: none; padding-bottom: 0;">TRIP DETAILS</div>
                <p><span class="label">Tour:</span> {{ $booking->tourDate->tourProgram->name ?? 'Unknown Tour' }}</p>
                <p><span class="label">Depart:</span> {{ $booking->tourDate->start_date->format('d/m/Y') }}</p>
                <p><span class="label">Duration:</span> {{ $booking->tourDate->tourProgram->days ?? 1 }} Days</p>
            </div>
        </div>

        <div class="section-title">PAYMENT SUMMARY</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th width="50%">Description</th>
                    <th width="15%" style="text-align: center;">Qty</th>
                    <th width="35%" style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Adult Ticket</td>
                    <td style="text-align: center;">{{ $booking->pax_adult }}</td>
                    <td style="text-align: right;">
                        -
                    </td>
                </tr>

                @if($booking->pax_child > 0)
                <tr>
                    <td>Child Ticket</td>
                    <td style="text-align: center;">{{ $booking->pax_child }}</td>
                    <td style="text-align: right;">-</td>
                </tr>
                @endif

                @if($booking->pax_infant > 0)
                <tr>
                    <td>Infant Ticket</td>
                    <td style="text-align: center;">{{ $booking->pax_infant }}</td>
                    <td style="text-align: right;">-</td>
                </tr>
                @endif

                <tr class="total-row">
                    <td colspan="2" style="text-align: right;">TOTAL AMOUNT DUE</td>
                    <td style="text-align: right; color: #d97706;">
                        {{ number_format($booking->total_amount, 0, ',', '.') }} {{ config('app.currency', 'VND') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <p><strong>Thank you for choosing {{ $company->name ?? 'us' }}!</strong></p>
            <p>If you have any questions about this invoice, please contact<br>
            {{ $company->phone ?? '...' }} or {{ $company->email ?? '...' }}</p>
        </div>
    </div>
</body>
</html>