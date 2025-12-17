<?php

namespace App\Filament\Resources\BookingResource\Pages;

use App\Filament\Resources\BookingResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Fieldset;
use Filament\Infolists\Components\ViewEntry;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry\TextEntrySize;

use App\Models\Company;
use Illuminate\Support\Facades\Schema;

class ViewBooking extends ViewRecord
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
    return [

        Actions\Action::make('print')
            ->label('Print Invoice')
            ->icon('heroicon-o-printer')
            ->url(fn ($record) => route('booking.print', $record))
            ->openUrlInNewTab(),
            
        Actions\EditAction::make(),
    ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        $company = null;
        try {
            if (Schema::hasTable('companies')) {
                $company = Company::first();
            }
        } catch (\Exception $e) {}

        return $infolist
            ->schema([
                // === HEADER ===
                Section::make()
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Fieldset::make('Company Info')
                                    ->schema([
                                        ViewEntry::make('invoice_header')
                                            ->view('filament.components.invoice-header')
                                            ->viewData(['company' => $company])
                                            ->columnSpanFull(),
                                    ])->columnSpan(1)->hiddenLabel(),

                                Fieldset::make('Booking Info')
                                    ->schema([
                                        TextEntry::make('booking_code')
                                            ->label('INVOICE NO.')
                                            ->badge()
                                            ->color('primary')
                                            ->size(TextEntrySize::Large)
                                            ->weight('bold'),

                                        TextEntry::make('created_at')
                                            ->label('Booking Date')
                                            ->date('d/m/Y H:i'),
                                    ])
                                    ->columnSpan(1)
                                    ->hiddenLabel()
                                    ->extraAttributes(['class' => 'flex flex-col items-end text-right']),
                            ]),
                    ]),

                // === BODY ===
                Grid::make(3)
                    ->schema([
                        // 1. CUSTOMER DETAILS
                        Section::make('Customer Details')
                            ->icon('heroicon-o-user')
                            ->schema([
                                // 🔥 SỬA: Fallback về quan hệ nếu snapshot rỗng
                                TextEntry::make('customer_name')
                                    ->label('Full Name')
                                    ->state(fn ($record) => $record->customer_name ?? $record->customer?->full_name ?? 'N/A')
                                    ->icon('heroicon-o-user'),
                                
                                TextEntry::make('customer_phone')
                                    ->label('Phone')
                                    ->state(fn ($record) => $record->customer_phone ?? $record->customer?->phone ?? 'N/A')
                                    ->icon('heroicon-o-phone'),
                                
                                TextEntry::make('customer_email')
                                    ->label('Email')
                                    ->state(fn ($record) => $record->customer_email ?? $record->customer?->email ?? 'N/A')
                                    ->icon('heroicon-o-envelope'),
                            ])->columnSpan(1),

                        // 2. TOUR DETAILS
                        Section::make('Tour Details')
                            ->icon('heroicon-o-map')
                            ->schema([
                                TextEntry::make('tourDate.tourProgram.name')
                                    ->label('Tour Program')
                                    ->weight('bold')
                                    ->extraAttributes(['class' => 'whitespace-normal']), // Fix lỗi xuống dòng

                                TextEntry::make('tourDate.start_date')
                                    ->label('Departure Date')
                                    ->date('d/m/Y')
                                    ->icon('heroicon-o-calendar'),

                                // 🔥 SỬA: Ép kiểu (int) để luôn hiện số
                                TextEntry::make('pax_size')
                                    ->label('Pax Size')
                                    ->state(function ($record) {
                                        // 🔥 Ép kiểu (int) để NULL biến thành 0
                                        $adults = (int) $record->pax_adult;
                                        $children = (int) $record->pax_child;
                                        $infants = (int) $record->pax_infant;
                                        
                                        $str = "{$adults} Adults";
                                        if ($children > 0) $str .= " + {$children} Children";
                                        if ($infants > 0) $str .= " + {$infants} Infants";
                                        
                                        return $str;
                                    })
                                    ->icon('heroicon-o-users'),
                            ])->columnSpan(1),

                        // 3. STATUS
                        Section::make('Status & Notes')
                            ->icon('heroicon-o-clipboard-document-check')
                            ->schema([
                                TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'confirmed', 'completed' => 'success',
                                        'pending' => 'warning',
                                        'cancelled' => 'danger',
                                        default => 'gray',
                                    }),

                                TextEntry::make('payment_status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'paid' => 'success',
                                        'partial' => 'info',
                                        'unpaid', 'refunded' => 'danger',
                                        default => 'gray',
                                    }),

                                TextEntry::make('customer_notes')
                                    ->label('Notes')
                                    ->placeholder('No notes'),
                            ])->columnSpan(1),
                    ]),

                // === FOOTER ===
                Section::make()
                    ->schema([
                        Grid::make(12)
                            ->schema([
                                Fieldset::make('Empty')->hiddenLabel()->columnSpan(8),

                                Section::make()
                                    ->schema([
                                        // 🔥 QUAN TRỌNG: Sửa total_price thành total_amount
                                        TextEntry::make('total_amount')
                                            ->label('TOTAL AMOUNT DUE')
                                            ->money(config('app.currency', 'USD'))
                                            ->size(TextEntrySize::Large)
                                            ->weight('bold')
                                            ->color('primary')
                                            ->alignRight()
                                            // Fallback nếu null thì hiện 0
                                            ->default(0), 
                                    ])
                                    ->columnSpan(4)
                                    ->extraAttributes(['class' => 'bg-gray-50 rounded-lg p-4']),
                            ]),
                    ]),
            ]);
    }
}