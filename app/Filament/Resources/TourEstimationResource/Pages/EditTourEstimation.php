<?php

namespace App\Filament\Resources\TourEstimationResource\Pages;

use App\Filament\Resources\TourEstimationResource;
use App\Models\TourProgram;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditTourEstimation extends EditRecord
{
    protected static string $resource = TourEstimationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Nút Đồng bộ giá (Sync)
            Actions\Action::make('sync_price_to_program')
                ->label(__('Apply Price to Tour')) // Chuẩn hóa
                ->icon('heroicon-o-arrow-path')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading(__('Update Tour Base Price')) // Chuẩn hóa
                ->modalDescription(__('Are you sure you want to update the Tour Program base price with this estimation selling price?')) // Chuẩn hóa
                ->modalSubmitActionLabel(__('Yes, Update It')) // Chuẩn hóa
                ->action(function () {
                    $estimation = $this->getRecord();
                    
                    // 1. Kiểm tra liên kết Tour
                    if (!$estimation->tour_program_id) {
                        Notification::make()
                            ->title(__('Error'))
                            ->body(__('This estimation is not linked to any Tour Program.')) // Chuẩn hóa
                            ->danger()
                            ->send();
                        return;
                    }

                    // 2. Tìm Tour Program
                    $tourProgram = TourProgram::find($estimation->tour_program_id);

                    if (!$tourProgram) {
                        Notification::make()
                            ->title(__('Tour Not Found')) // Chuẩn hóa
                            ->danger()
                            ->send();
                        return;
                    }

                    // 3. Lấy giá (Ưu tiên price_per_pax, nếu không có thì lấy 0)
                    // Lưu ý: Đảm bảo tên cột 'price_per_pax' đúng với DB của bạn
                    $newPrice = $estimation->price_per_pax ?? 0;

                    if ($newPrice <= 0) {
                        Notification::make()
                            ->title(__('Invalid Price'))
                            ->body(__('Price must be greater than 0.')) // Chuẩn hóa
                            ->warning()
                            ->send();
                        return;
                    }

                    // 4. Cập nhật
                    $tourProgram->update([
                        'price' => $newPrice
                    ]);

                    Notification::make()
                        ->title(__('Price Updated Successfully')) // Chuẩn hóa
                        ->body(__('Tour base price is now: :price', ['price' => number_format($newPrice) . ' VND'])) // Chuẩn hóa có tham số
                        ->success()
                        ->send();
                }),

            // Nút Xóa mặc định
            Actions\DeleteAction::make()
                ->label(__('Delete')),
        ];
    }
}