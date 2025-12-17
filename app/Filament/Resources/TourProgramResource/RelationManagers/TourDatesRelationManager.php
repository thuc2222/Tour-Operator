<?php

namespace App\Filament\Resources\TourProgramResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TourDatesRelationManager extends RelationManager
{
    protected static string $relationship = 'tourDates';

    protected static ?string $title = 'Upcoming Departures'; // Đổi tiêu đề cho đẹp
    protected static ?string $icon = 'heroicon-o-calendar';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Schedule & Pricing')
                    ->columns(2)
                    ->schema([
                        // 1. Ngày đi (Tự động tính ngày về)
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Departure Date')
                            ->required()
                            ->native(false) // Dùng widget lịch đẹp hơn
                            ->displayFormat('d/m/Y')
                            ->closeOnDateSelection()
                            ->live() // Kích hoạt sự kiện ngay khi chọn ngày
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state, RelationManager $livewire) {
                                // Logic: Lấy số ngày của Tour cha -> Cộng vào ngày đi -> Ra ngày về
                                if (!$state) return;
                                
                                // Lấy thông tin Tour Program cha
                                $tour = $livewire->getOwnerRecord(); 
                                $days = $tour->duration_days > 0 ? $tour->duration_days - 1 : 0;
                                
                                $startDate = Carbon::parse($state);
                                $endDate = $startDate->addDays($days);
                                
                                $set('end_date', $endDate->format('Y-m-d'));
                            }),

                        // 2. Ngày về
                        Forms\Components\DatePicker::make('end_date')
                            ->label('Return Date')
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->readOnly(), // Chỉ đọc (vì đã tự tính), bỏ dòng này nếu muốn sửa tay

                        // 3. Giá (Nếu để trống sẽ lấy giá mặc định của Tour)
                        Forms\Components\TextInput::make('price')
                            ->label('Special Price (Optional)')
                            ->helperText('Leave empty to use the standard tour price')
                            ->prefix('VND')
                            ->numeric()
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Availability & Status')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('min_guests')
                            ->label('Min Guests')
                            ->default(1)
                            ->required()
                            ->numeric(),
                            
                        Forms\Components\TextInput::make('max_guests')
                            ->label('Total Seats')
                            ->default(20)
                            ->required()
                            ->numeric(),
                            
                        Forms\Components\Select::make('status')
                            ->options([
                                'open' => 'Open for Booking',
                                'closed' => 'Closed',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('open')
                            ->required()
                            ->native(false),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('start_date')
            ->columns([
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Departure')
                    ->date('d/m/Y')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('end_date')
                    ->label('Return')
                    ->date('d/m/Y')
                    ->color('gray'),

                // Hiển thị giá: Nếu có giá riêng thì hiện, không thì hiện "Standard"
                Tables\Columns\TextColumn::make('price')
                    ->label('Price')
                    ->money('VND')
                    ->placeholder('Standard Price'),

                // Hiển thị chỗ: Đã đặt / Tổng số
                Tables\Columns\TextColumn::make('active_bookings')
                    ->label('Booked')
                    ->formatStateUsing(fn (string $state, Model $record) => "{$state} / {$record->max_guests}")
                    ->badge()
                    ->color(fn ($record) => $record->active_bookings >= $record->max_guests ? 'danger' : 'success'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'success',
                        'closed' => 'warning',
                        'cancelled' => 'danger',
                        'completed' => 'gray',
                    }),
            ])
            ->filters([
                // Lọc các ngày đang mở bán
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'open' => 'Open',
                        'closed' => 'Closed',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Add Date'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}