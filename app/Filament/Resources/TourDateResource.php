<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TourDateResource\Pages;
use App\Models\TourDate;
use App\Models\TourProgram; // Import Model TourProgram
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Get; // 🔥 Import mới
use Filament\Forms\Set; // 🔥 Import mới

class TourDateResource extends Resource
{
    protected static ?string $model = TourDate::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $navigationGroup = 'Tours Management';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Departure Dates';

    public static function form(Form $form): Form
    {
        // Lấy ký hiệu tiền tệ từ hệ thống (đã setup ở Middleware)
        $currencySymbol = config('app.currency_symbol', '₫');

        return $form
            ->schema([
                // === CỘT TRÁI: THÔNG TIN TOUR & THỜI GIAN (2/3) ===
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Tour Details')
                            ->schema([
                                Forms\Components\Select::make('tour_program_id')
                                    ->relationship('tourProgram', 'name')
                                    ->label('Tour Program')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->columnSpanFull()
                                    // 🔥 1. Kích hoạt Live để lắng nghe thay đổi
                                    ->live()
                                    // 🔥 2. Logic: Khi chọn Tour -> Tự lấy giá điền vào ô Price
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        if ($state) {
                                            $tour = TourProgram::find($state);
                                            if ($tour) {
                                                // Cập nhật giá bán từ giá gốc của Tour
                                                $set('price', $tour->price);
                                            }
                                        }
                                    }),
                                
                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\DatePicker::make('start_date')
                                            ->label('Departure Date')
                                            ->required()
                                            ->native(false)
                                            ->displayFormat('d/m/Y')
                                            ->closeOnDateSelection(),

                                        Forms\Components\DatePicker::make('end_date')
                                            ->label('Return Date')
                                            ->native(false)
                                            ->displayFormat('d/m/Y')
                                            ->closeOnDateSelection(),
                                    ]),
                            ]),
                    ])->columnSpan(['lg' => 2]),

                // === CỘT PHẢI: GIÁ & CHỖ (1/3) ===
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Pricing & Inventory')
                            ->schema([
                                Forms\Components\TextInput::make('price')
                                    ->label('Selling Price')
                                    ->numeric()
                                    ->prefix($currencySymbol) // 🔥 Dynamic Symbol ($ hoặc ₫)
                                    ->required(),

                                Forms\Components\TextInput::make('capacity')
                                    ->label('Total Seats (Pax)')
                                    ->numeric()
                                    ->default(20)
                                    ->required()
                                    ->helperText('Maximum number of guests.'),

                                Forms\Components\Select::make('status')
                                    ->options([
                                        'open' => 'Open',
                                        'closed' => 'Closed',
                                        'sold_out' => 'Sold Out',
                                        'cancelled' => 'Cancelled',
                                    ])
                                    ->default('open')
                                    ->required()
                                    ->native(false),
                            ]),
                    ])->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        $currencyCode = config('app.currency', 'USD');

        return $table
            ->defaultSort('start_date', 'asc')
            ->columns([
                // 1. TÊN TOUR & THỜI LƯỢNG
                Tables\Columns\TextColumn::make('tourProgram.name')
                    ->label('Tour Program')
                    ->weight('bold')
                    ->description(fn (TourDate $record) => 
                        ($record->tourProgram->days ?? 1) . ' Days / ' . 
                        ($record->tourProgram->nights ?? 0) . ' Nights'
                    )
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                // 2. NGÀY KHỞI HÀNH
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Departure')
                    ->date('d/m/Y')
                    ->sortable(),

                // 3. THÔNG TIN CHỖ
                Tables\Columns\TextColumn::make('inventory_stats')
                    ->label('Seats Info')
                    ->state(fn (TourDate $record) => [
                        'Max: ' . $record->capacity,
                        'Sold: ' . $record->sold_seats,
                        'Hold: ' . $record->pending_seats,
                    ])
                    ->listWithLineBreaks()
                    ->color('gray')
                    ->size('xs')
                    ->fontFamily('mono'),

                // 4. CHỖ CÒN LẠI
                Tables\Columns\TextColumn::make('remaining_seats')
                    ->label('Avail.')
                    ->state(fn (TourDate $record) => $record->remaining_seats)
                    ->badge()
                    ->alignCenter()
                    ->color(fn (int $state): string => match (true) {
                        $state <= 0 => 'danger',
                        $state <= 5 => 'warning',
                        default => 'success',
                    }),

                // 5. GIÁ (Cập nhật dynamic currency)
                Tables\Columns\TextColumn::make('price')
                    ->money($currencyCode) // 🔥 Tự động theo setting (USD/VND)
                    ->sortable(),

                // 6. TRẠNG THÁI
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'success',
                        'closed' => 'gray',
                        'sold_out' => 'danger',
                        'cancelled' => 'danger',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tour_program_id')
                    ->relationship('tourProgram', 'name')
                    ->label('Filter by Tour')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'open' => 'Open',
                        'closed' => 'Closed',
                        'sold_out' => 'Sold Out',
                        'cancelled' => 'Cancelled',
                    ]),
                
                Tables\Filters\Filter::make('start_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('From Date'),
                        Forms\Components\DatePicker::make('until')->label('To Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date) => $query->whereDate('start_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date) => $query->whereDate('start_date', '<=', $date),
                            );
                    })
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    
                    Tables\Actions\Action::make('namelist')
                        ->label('Passenger Namelist')
                        ->icon('heroicon-o-users')
                        ->color('info')
                        ->slideOver()
                        ->modalContent(fn (TourDate $record) => view('filament.bookings.namelist-pdf', [
                            'record' => $record,
                            'title' => 'PASSENGER NAMELIST',
                            'type' => 'namelist'
                        ]))
                        ->modalWidth('screen')
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Close'),

                    Tables\Actions\Action::make('rooming_list')
                        ->label('Rooming List')
                        ->icon('heroicon-o-building-office-2')
                        ->color('warning')
                        ->slideOver()
                        ->modalContent(fn (TourDate $record) => view('filament.bookings.namelist-pdf', [
                            'record' => $record,
                            'title' => 'ROOMING LIST',
                            'type' => 'rooming'
                        ]))
                        ->modalWidth('screen')
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Close'),
                ])
                ->link()
                ->label('Actions')
                ->icon('heroicon-m-ellipsis-vertical'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTourDates::route('/'),
            'create' => Pages\CreateTourDate::route('/create'),
            'edit' => Pages\EditTourDate::route('/{record}/edit'),
        ];
    }
}