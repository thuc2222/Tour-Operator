<?php

namespace App\Filament\Resources\BookingResource\Pages;

use App\Filament\Resources\BookingResource;
use App\Models\TourDate;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBooking extends EditRecord
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * HÀM QUAN TRỌNG: Khôi phục dữ liệu môi trường (Tour, Giá) trước khi điền Form
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // 1. Kiểm tra Tour Date đã lưu
        $tourDateId = $data['tour_date_id'] ?? null;
        
        if ($tourDateId) {
            $tourDate = TourDate::find($tourDateId);
            
            if ($tourDate) {
                // Khôi phục Tour Program ID (để hiển thị đúng Dropdown/Lịch)
                $data['tour_program_id'] = $tourDate->tour_program_id;

                // 🔥 KHÔI PHỤC ĐƠN GIÁ (Để tính tiền không bị 0)
                // Ưu tiên lấy giá gốc từ TourDate để tính toán lại chính xác
                $data['unit_price'] = $tourDate->price;

                // Nếu là Daily Tour -> Điền ngày vào custom_date
                if ($tourDate->tourProgram && $tourDate->tourProgram->departure_mode === 'daily') {
                    $data['custom_date'] = $tourDate->start_date->format('Y-m-d');
                }
            }
        }

        return $data;
    }
}