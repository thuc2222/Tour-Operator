<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookingResource\Pages;
use App\Models\Booking;
use App\Models\TourDate;
use App\Models\TourProgram;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use App\Models\Customer;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    protected static ?string $navigationGroup = 'Sales & Operations';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        $currencyCode = config('app.currency', 'VND');

        return $form
            ->schema([
                // === CỘT TRÁI: THÔNG TIN TOUR & KHÁCH (2/3) ===
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Tour Information')
                            ->columns(2)
                            ->schema([
                                // 1. CHỌN TOUR PROGRAM
                                Forms\Components\Select::make('tour_program_id')
                                    ->label('Tour Program')
                                    ->options(TourProgram::pluck('name', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live() // Kích hoạt Reactive
                                    ->afterStateUpdated(function (Set $set, Get $get) {
                                        // Reset các trường liên quan khi đổi tour
                                        $set('tour_date_id', null);
                                        $set('custom_date', null);
                                        $set('unit_price', 0);
                                        self::calculateTotal($set, $get); 
                                    }),

                                // 2.A: FIXED TOUR -> CHỌN NGÀY CÓ SẴN
                                Forms\Components\Select::make('tour_date_id')
                                    ->label('Select Departure Date')
                                    ->required(fn (Get $get) => !empty($get('tour_program_id')) && TourProgram::find($get('tour_program_id'))?->departure_mode === 'fixed')
                                    ->visible(function (Get $get) {
                                        $tourId = $get('tour_program_id');
                                        if (!$tourId) return false;
                                        $tour = TourProgram::find($tourId);
                                        return $tour && $tour->departure_mode === 'fixed';
                                    })
                                    ->options(function (Get $get) {
                                        $tourId = $get('tour_program_id');
                                        if (!$tourId) return [];
                                        return TourDate::where('tour_program_id', $tourId)
                                            ->where('start_date', '>=', now())
                                            ->where('status', 'open')
                                            ->orderBy('start_date')
                                            ->get()
                                            ->mapWithKeys(fn ($date) => [
                                                $date->id => $date->start_date->format('d/m/Y') . ' (Avail: ' . $date->remaining_seats . ')'
                                            ]);
                                    })
                                    ->live() // Bắt buộc
                                            ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                                $tourDate = \App\Models\TourDate::find($state);
                                                
                                                if ($tourDate) {
                                                    $set('unit_price', $tourDate->price);
                                                    self::calculateTotal($set, $get);
                                                }
                                            }),

                                // 2.B: DAILY TOUR -> CHỌN NGÀY TRÊN LỊCH
                                Forms\Components\DatePicker::make('custom_date')
                                    ->label('Pick a Date (Daily Tour)')
                                    ->required(fn (Get $get) => !empty($get('tour_program_id')) && TourProgram::find($get('tour_program_id'))?->departure_mode === 'daily')
                                    ->visible(function (Get $get) {
                                        $tourId = $get('tour_program_id');
                                        if (!$tourId) return false;
                                        $tour = TourProgram::find($tourId);
                                        return $tour && $tour->departure_mode === 'daily';
                                    })
                                    ->native(false)
                                    ->displayFormat('d/m/Y')
                                    ->minDate(now()) 
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        if ($state && $get('tour_program_id')) {
                                            $tour = TourProgram::find($get('tour_program_id'));
                                            
                                            // Validate Ngày hoạt động
                                            $dayOfWeek = Carbon::parse($state)->format('D'); 
                                            $allowedDays = $tour->operating_days ?? [];
                                            
                                            if (!empty($allowedDays) && !in_array($dayOfWeek, $allowedDays)) {
                                                $set('custom_date', null); 
                                                Notification::make()
                                                    ->title('Invalid Date')
                                                    ->body("This tour only operates on: " . implode(', ', $allowedDays))
                                                    ->danger()
                                                    ->send();
                                                return;
                                            }
                                            // Lấy giá gốc từ Tour Program
                                            $set('unit_price', $tour->price ?? 0);
                                            self::calculateTotal($set, $get);
                                        }
                                    }),
                                
                                // HIDDEN: Lưu đơn giá để tính toán
                                Forms\Components\Hidden::make('unit_price')
                                ->default(0)
                                ->dehydrated(false),
                            ]),

                        Forms\Components\Section::make('Customer Details')
                                    ->icon('heroicon-o-user')
                                    ->columns(2)
                                    ->schema([
                                        // 🔥 1. Ô TÌM KIẾM KHÁCH HÀNG (AUTO-FILL)
                                        Forms\Components\Select::make('customer_id')
                                            ->label('Find Existing Customer')
                                            ->searchable()
                                            ->preload()
                                            ->live() // Kích hoạt để lắng nghe sự kiện chọn
                                            // Tìm kiếm theo Tên hoặc SĐT
                                            ->getSearchResultsUsing(fn (string $search): array => Customer::where('full_name', 'like', "%{$search}%")
                                                ->orWhere('phone', 'like', "%{$search}%")
                                                ->limit(50)
                                                ->pluck('full_name', 'id')
                                                ->toArray())
                                            ->options(fn (): array => Customer::limit(10)->pluck('full_name', 'id')->toArray())
                                            ->getOptionLabelUsing(fn ($value): ?string => \App\Models\Customer::find($value)?->full_name)
                                            ->afterStateUpdated(function (Set $set, $state) {
                                                if ($state) {
                                                    $customer = Customer::find($state);
                                                    if ($customer) {
                                                        $set('customer_name', $customer->full_name);
                                                        $set('customer_phone', $customer->phone);
                                                        $set('customer_email', $customer->email);
                                                        // Nếu có trường ghi chú trong customer
                                                        // $set('customer_notes', $customer->notes); 
                                                    }
                                                }
                                            })
                                            // Ô này chỉ dùng để điền nhanh, không lưu vào DB (trừ khi bạn có cột customer_id)
                                            ->dehydrated(true)
                                            ->columnSpanFull()
                                            ->helperText('Select a customer to auto-fill details below.'),

                                        // -------------------------------------------------------

                                        // 2. CÁC TRƯỜNG TEXT (Được điền tự động hoặc nhập tay)
                                        Forms\Components\TextInput::make('customer_name')
                                            ->label('Full Name')
                                            ->required()
                                            ->prefixIcon('heroicon-o-user'),

                                        // 🔥 3. SỐ ĐIỆN THOẠI CHUẨN QUỐC TẾ
                                        Forms\Components\TextInput::make('customer_phone')
                                            ->label('Phone Number')
                                            ->tel() // Bàn phím số trên mobile
                                            ->required()
                                            ->prefixIcon('heroicon-o-phone')
                                            ->placeholder('+84 912 345 678')
                                            // Regex cho chuẩn quốc tế (chấp nhận dấu + đầu tiên, dài 7-15 số)
                                            ->regex('/^\+?[0-9\s\-\(\)]{7,20}$/') 
                                            ->helperText('Format: +84912345678 or 0912345678'),

                                        Forms\Components\TextInput::make('customer_email')
                                            ->label('Email Address')
                                            ->email()
                                            ->prefixIcon('heroicon-o-envelope')
                                            ->placeholder('customer@example.com'),

                                        Forms\Components\Textarea::make('customer_notes')
                                            ->label('Notes / Requests')
                                            ->rows(3)
                                            ->placeholder('Vegetarian, Wheelchair access, etc.')
                                            ->columnSpanFull(),
                                    ]),
                    ])->columnSpan(['lg' => 2]),

                // === CỘT PHẢI: THANH TOÁN & TRẠNG THÁI (1/3) ===
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Payment & Participants')
                            ->schema([
                                Forms\Components\TextInput::make('booking_code')
                                    ->label('Booking Ref')
                                    ->default('BK-' . strtoupper(uniqid()))
                                    ->disabled()
                                    ->dehydrated()
                                    ->required(),

                                Forms\Components\Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('pax_adult')
                                        ->label('Adults')
                                        ->numeric()
                                        ->default(1)
                                        ->minValue(1)
                                        ->required()
                                        ->live()
                                        ->afterStateUpdated(fn (Set $set, Get $get) => self::calculateTotal($set, $get)),

                                    Forms\Components\TextInput::make('pax_child')
                                        ->label('Children')
                                        ->numeric()
                                        ->default(0)
                                        ->live()
                                        ->afterStateUpdated(fn (Set $set, Get $get) => self::calculateTotal($set, $get)),
                                ]),
                                
                                Forms\Components\TextInput::make('pax_infant')
                                    ->label('Infants')
                                        ->numeric()
                                        ->default(0)
                                        ->minValue(0)
                                        ->live()
                                        ->afterStateUpdated(fn (Set $set, Get $get) => self::calculateTotal($set, $get)), // Gọi hàm tính tiền

                                Forms\Components\TextInput::make('total_amount')
                                    ->label('Total Amount')
                                    ->numeric()
                                    ->readOnly() // Chỉ cho đọc
                                    ->prefix(fn (Forms\Get $get) => match($get('currency_used')) {
                                            'USD' => 'đ',
                                            'EUR' => '€',
                                            default => '$'
                                        })
                                    ->extraInputAttributes(['class' => 'text-xl font-bold text-primary-600'])
                                    ->dehydrated() 
                                    ->columnSpanFull(),
                                
                                Forms\Components\Select::make('status')
                                    ->options([
                                        'pending' => 'Pending', 
                                        'confirmed' => 'Confirmed', 
                                        'cancelled' => 'Cancelled'
                                    ])
                                    ->default('pending')
                                    ->required(),

                                Forms\Components\Select::make('payment_status')
                                    ->options([
                                        'unpaid' => 'Unpaid', 
                                        'partial' => 'Deposit Paid', 
                                        'paid' => 'Fully Paid',
                                        'refunded' => 'Refunded'
                                    ])
                                    ->default('unpaid')
                                    ->required(),
                            ]),
                    ])->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    // --- HÀM TÍNH TOÁN ---
    public static function calculateTotal(Set $set, Get $get): void
{
    $price = (float) $get('unit_price');
    $adults = (int) $get('pax_adult');
    $children = (int) $get('pax_child');
    $infants = (int) $get('pax_infant'); // Lấy số lượng infant

    // --- TÌM GIÁ TRỊ CẤU HÌNH ---
    $childRate = 75; // Mặc định fallback
    $infantRate = 0; // Mặc định 0
    
    // Tìm TourProgram ID từ form
    $tourProgramId = $get('tour_program_id'); 
    
    // Nếu form chưa có (do chọn TourDate), thử tìm từ TourDate
    if (!$tourProgramId && $get('tour_date_id')) {
        $tourDate = \App\Models\TourDate::find($get('tour_date_id'));
        $tourProgramId = $tourDate?->tour_program_id;
    }

    if ($tourProgramId) {
        $tour = \App\Models\TourProgram::find($tourProgramId);
        if ($tour) {
            // === TÍNH TOÁN INFANT ===
            $infantCost = 0;
            if ($tour->infant_price_type === 'fixed') {
                $infantCost = $tour->infant_price_value * $infants;
            } else {
                // Percent
                $infantCost = ($price * ($tour->infant_price_value / 100)) * $infants;
            }

            // === TÍNH TOÁN CHILD ===
            $childCost = 0;
            if ($tour->child_price_type === 'fixed') {
                $childCost = $tour->child_price_value * $children;
            } else {
                $childCost = ($price * ($tour->child_price_value / 100)) * $children;
            }

            // === TỔNG ===
            $total = ($price * $adults) + $childCost + $infantCost;

            // Làm tròn
            $currency = config('app.currency', 'VND');
            if ($currency === 'VND') {
                 $total = ceil($total / 1000) * 1000;
            } else {
                 $total = round($total, 2);
            }

            $set('total_amount', $total);
            return;
        }
    }
}

    public static function table(Table $table): Table
    {
        $currencyCode = config('app.currency', 'USD');

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('booking_code')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('customer_name')
                    ->searchable()
                    ->label('Customer'),

                Tables\Columns\TextColumn::make('tourDate.tourProgram.name')
                    ->label('Tour')
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->tourDate?->tourProgram?->name),

                Tables\Columns\TextColumn::make('tourDate.start_date')
                    ->label('Departure')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total Amount')
                    ->money(config('app.currency', 'USD'))
                    ->alignRight()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'success',
                        'cancelled' => 'danger',
                        'completed' => 'info',
                        default => 'gray',
                    }),
                
                Tables\Columns\TextColumn::make('payment_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'unpaid' => 'danger',
                        'partial' => 'warning',
                        'paid' => 'success',
                        'refunded' => 'gray',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    // Bạn có thể thêm action in Invoice ở đây sau này
                ])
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
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
            'view' => Pages\ViewBooking::route('/{record}'),
        ];
    }
}