<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function downloadInvoice($id)
    {
        // 1. Tìm đơn hàng
        $booking = Booking::with(['customer', 'tourDate.tourProgram'])->findOrFail($id);

        // 2. Load view và truyền dữ liệu
        $pdf = Pdf::loadView('pdf.invoice', ['booking' => $booking]);

        // 3. Tải file về máy (tên file: booking-code.pdf)
        return $pdf->download('invoice-' . $booking->booking_code . '.pdf');
        
        // Hoặc muốn xem trên trình duyệt thì dùng: return $pdf->stream();
    }
}