<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Company; // Import Company để lấy Tỷ giá
use App\Settings\GeneralSettings; // Import Spatie Settings
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        // === 1. LẤY CẤU HÌNH TIỀN TỆ VÀ TỶ GIÁ ===
        $company = Company::first();
        $settings = app(GeneralSettings::class);
        
        // Lấy tỷ giá hối đoái (Mặc định 25000 nếu chưa cấu hình)
        $exchangeRate = (float) ($company->exchange_rate ?? 25000); 
        
        // Lấy mã tiền tệ và ký hiệu hiển thị
        $currencyCode = $settings->site_currency ?? 'VND';
        $currencySymbol = $settings->currency_symbol ?? '₫';

        // === 2. TÍNH TOÁN DOANH THU (ĐÃ CONFIRMED) ===
        
        // Lấy các Booking đã confirmed
        $confirmedBookings = Booking::where('status', 'confirmed')->get();

        $totalRevenue = $confirmedBookings->sum(function ($booking) use ($exchangeRate, $currencyCode) {
            
            // 🔥 SỬA LỖI: Dùng cột total_amount
            $amount = (float) $booking->total_amount; 

            // LOGIC CHUYỂN ĐỔI TIỀN TỆ: 
            // Giả định: Các booking cũ (lưu USD) có giá trị rất nhỏ (ví dụ: < 1000). 
            // Chúng ta nhân chúng với tỷ giá để đưa về VND
            if ($currencyCode === 'VND' && $amount > 0 && $amount < 1000) { 
                 return $amount * $exchangeRate; // Chuyển đổi USD sang VND
            }
            
            return $amount; // Nếu là VND (giá trị lớn) hoặc tiền tệ khác, giữ nguyên
        });

        // 3. Số đơn mới tháng này (Giữ nguyên)
        $newBookings = Booking::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // 4. Tổng khách hàng (Giữ nguyên)
        $totalCustomers = Customer::count();

        return [
            Stat::make('Total Revenue', $currencySymbol . ' ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Total confirmed bookings')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17]),

            Stat::make('New Bookings', $newBookings)
                ->description('Orders this month')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),

            Stat::make('Total Customers', $totalCustomers)
                ->description('Lifetime customers')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
        ];
    }
}