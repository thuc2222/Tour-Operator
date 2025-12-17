<?php

namespace App\Filament\Resources\BookingResource\Pages;

use App\Filament\Resources\BookingResource;
use App\Models\TourDate;
use App\Models\TourProgram;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateBooking extends CreateRecord
{
    protected static string $resource = BookingResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['tour_date_id'])) {
            if (!empty($data['tour_program_id']) && !empty($data['custom_date'])) {
                $tourDate = TourDate::firstOrCreate(
                    [
                        'tour_program_id' => $data['tour_program_id'],
                        'start_date' => $data['custom_date'],
                    ],
                    [
                        'end_date' => $data['custom_date'],
                        'price' => 0,
                        'capacity' => 100,
                        'status' => 'open',
                        'sold_seats' => 0,
                    ]
                );

                if ($tourDate->price == 0 && $tourDate->tourProgram) {
                    $tourDate->update(['price' => $tourDate->tourProgram->price]);
                }

                $data['tour_date_id'] = $tourDate->id;
                
            } else {
            }
        }

        $finalTourDateId = $data['tour_date_id'] ?? null;

        if ($finalTourDateId) {
            $tourDate = TourDate::find($finalTourDateId);
            
            if ($tourDate) {
                $tourProgram = $tourDate->tourProgram;
                
                $price = $tourDate->price;
                $adults = (int) ($data['pax_adult'] ?? 1);
                $children = (int) ($data['pax_child'] ?? 0);
                $infants = (int) ($data['pax_infant'] ?? 0);

                $childCost = 0;
                if ($tourProgram) {
                    if ($tourProgram->child_price_type === 'fixed') {
                        $childCost = $tourProgram->child_price_value * $children;
                    } else {
                        $childCost = ($price * ($tourProgram->child_price_value / 100)) * $children;
                    }
                } else {
                    $childCost = ($price * 0.75) * $children;
                }

                $infantCost = 0;
                if ($tourProgram) {
                    if ($tourProgram->infant_price_type === 'fixed') {
                        $infantCost = $tourProgram->infant_price_value * $infants;
                    } else {
                        $infantCost = ($price * ($tourProgram->infant_price_value / 100)) * $infants;
                    }
                }

                $grandTotal = ($price * $adults) + $childCost + $infantCost;

                $currency = config('app.currency', 'USD');
                if ($currency === 'VND') {
                    $grandTotal = ceil($grandTotal / 1000) * 1000;
                } else {
                    $grandTotal = round($grandTotal, 2);
                }

                $data['total_amount'] = $grandTotal;
                $data['pax_adult'] = $adults;
            }
        }

        return $data;
    }
}