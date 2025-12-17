<?php

namespace App\Http\Controllers;

use App\Models\TourProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TourItineraryController extends Controller
{
    public function show($id)
    {
        $tour = TourProgram::with(['days'])->findOrFail($id);
        $sales = Auth::user(); // Lấy thông tin người đang đăng nhập (Sale/Điều hành)
        
        // Thông tin công ty (Có thể lấy từ Settings Table nếu đã làm, tạm thời hardcode mẫu)
        $company = [
            'name' => 'Amazing Travel Corp',
            'address' => '123 Beach Road, Danang City, Vietnam',
            'phone' => '(+84) 905 123 456',
            'email' => 'booking@amazingtravel.com',
            'website' => 'www.amazingtravel.com',
            'logo' => asset('images/logo-placeholder.png'), // Bạn nhớ để file logo vào public/images
        ];

        return view('tour-itinerary', compact('tour', 'sales', 'company'));
    }
}