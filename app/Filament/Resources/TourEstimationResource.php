<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TourEstimationResource\Pages;
use App\Models\Supplier;
use App\Models\SupplierService;
use App\Models\TourEstimation;
use App\Models\TourProgram;
use Filament\Forms;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Actions\Action as FormAction;
use Filament\Notifications\Notification;

class TourEstimationResource extends Resource
{
    protected static ?string $model = TourEstimation::class;

    protected static ?string $navigationGroup = 'Tours Management';
    protected static ?string $navigationIcon = 'heroicon-o-calculator';
    protected static ?int $navigationSort = 2;

    /**
     * HÀM PARSE MONEY THÔNG MINH
     * - Nếu là VND: Cắt bỏ phần thập phân, lấy số nguyên.
     * - Nếu là USD/EUR: Giữ lại phần thập phân để tính toán chính xác (cents).
     */
    private static function parseMoney($value): float
    {
        if (empty($value)) return 0;
        
        // Lấy loại tiền hiện tại
        $currency = config('app.currency', 'VND');
        
        // Chuyển về chuỗi để xử lý
        $value = (string) $value;

        // Nếu là VND: Xử lý kiểu cũ (bỏ sau dấu phẩy)
        if ($currency === 'VND') {
            if (str_contains($value, ',')) {
                $parts = explode(',', $value);
                $value = $parts[0];
            }
            return (float) preg_replace('/[^0-9]/', '', $value);
        }

        // Nếu là USD/EUR: Xử lý chuẩn quốc tế (chấp nhận 1,000.50 hoặc 1000.50)
        // Bước 1: Xóa dấu phẩy ngăn cách hàng nghìn (nếu có)
        // Lưu ý: Filament numeric input thường trả về raw number, nhưng phòng hờ
        $cleanValue = str_replace(',', '', $value); 
        
        return (float) $cleanValue;
    }

    private static function parseQuantity($value): float
    {
        if (empty($value)) return 0;
        $value = (string) $value;
        $value = str_replace(',', '.', $value);
        return (float) preg_replace('/[^0-9.]/', '', $value);
    }

    public static function form(Form $form): Form
    {
        // Lấy ký hiệu tiền tệ từ config (đã set bởi Middleware)
        $currencySymbol = config('app.currency_symbol', '₫');
        $currencyCode = config('app.currency', 'USD');

        return $form
            ->schema([
                // --- SECTION 1: CẤU HÌNH ---
                Forms\Components\Section::make(__('Quotation Settings'))
                    ->columns(4)
                    ->schema([
                        Forms\Components\Select::make('tour_program_id')
                            ->label(__('Tour Program'))
                            ->relationship('tourProgram', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->columnSpan(2),
                        
                        Forms\Components\TextInput::make('name')
                            ->label(__('Plan Name'))
                            ->default('Option 1')
                            ->required()
                            ->columnSpan(2),

                        Forms\Components\TextInput::make('pax_count')
                            ->label(__('No. of Pax'))
                            ->numeric()
                            ->default(10)
                            ->minValue(1)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, Get $get) => self::calculateTotals($set, $get))
                            ->columnSpan(4),
                    ]),

                // --- SECTION 2: BẢNG TÍNH CHI TIẾT ---
                Forms\Components\Section::make(__('Cost Breakdown'))
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->label(__('Services List'))
                            ->columns(12)
                            ->deleteAction(
                                fn (Action $action) => $action->after(fn (Set $set, Get $get) => self::calculateTotals($set, $get))
                            )
                            ->cloneAction(
                                fn (Action $action) => $action->after(fn (Set $set, Get $get) => self::calculateTotals($set, $get))
                            )
                            ->schema([
                                // 1. Nhà cung cấp
                                Forms\Components\Select::make('supplier_id')
                                    ->label(__('Supplier'))
                                    ->options(Supplier::pluck('name', 'id'))
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(fn (Set $set) => $set('supplier_service_id', null))
                                    ->columnSpan(3),

                                // 2. Dịch vụ
                                Forms\Components\Select::make('supplier_service_id')
                                    ->label(__('Service'))
                                    ->options(fn (Get $get) => SupplierService::where('supplier_id', $get('supplier_id'))->pluck('name', 'id'))
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                                        $service = SupplierService::find($state);
                                        if ($service) {
                                            $set('service_name', $service->name);
                                            // Ép kiểu float để nhận cả số lẻ (cents)
                                            $set('unit_price', (float)$service->cost);
                                            
                                            if (in_array($service->unit, ['vehicle', 'group', 'trip'])) {
                                                $set('cost_type', 'fixed');
                                                $set('occupancy', 1);
                                            } else {
                                                $set('cost_type', 'variable');
                                                $set('occupancy', 1);
                                            }
                                        }
                                        self::calculateTotals($set, $get);
                                    })
                                    ->columnSpan(3),

                                // 3. Tên hiển thị
                                Forms\Components\TextInput::make('service_name')
                                    ->label(__('Service Name'))
                                    ->required()
                                    ->columnSpan(3),

                                // 4. Loại chi phí
                                Forms\Components\Select::make('cost_type')
                                    ->label(__('Type'))
                                    ->options([
                                        'variable' => __('Variable (Per Pax)'),
                                        'fixed' => __('Fixed (Group)'),
                                    ])
                                    ->default('variable')
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn (Set $set, Get $get) => self::calculateTotals($set, $get))
                                    ->columnSpan(3),

                                // 5. Số lượng
                                Forms\Components\TextInput::make('quantity')
                                    ->label(__('Qty/Nights'))
                                    ->numeric()
                                    ->default(1)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, Get $get) => self::calculateTotals($set, $get))
                                    ->columnSpan(2),

                                // 6. Đơn giá
                                Forms\Components\TextInput::make('unit_price')
                                    ->label(__('Unit Price'))
                                    ->numeric() 
                                    ->default(0)
                                    ->live(onBlur: true)
                                    ->prefix($currencySymbol) // 🔥 Dynamic Symbol
                                    ->afterStateUpdated(fn (Set $set, Get $get) => self::calculateTotals($set, $get))
                                    ->columnSpan(3),

                                // 7. Hệ số chia
                                Forms\Components\Select::make('occupancy')
                                    ->label(__('Sharing/Divisor'))
                                    ->options([
                                        1 => '1 (SGL / Ticket)',
                                        2 => '2 (Twin / Double)',
                                        3 => '3 (Triple)',
                                        4 => '4 (Quad)',
                                    ])
                                    ->default(1)
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn (Set $set, Get $get) => self::calculateTotals($set, $get))
                                    ->columnSpan(3),

                                // 8. Placeholder hiển thị
                                Forms\Components\Placeholder::make('line_total')
                                    ->label(__('Net Cost / Pax'))
                                    ->content(function (Get $get) use ($currencyCode) {
                                        $qty = self::parseQuantity($get('quantity'));
                                        $price = self::parseMoney($get('unit_price'));
                                        
                                        $occ = (int) $get('occupancy') ?: 1;
                                        try { $paxCount = (int) self::parseQuantity($get('../../pax_count')); } 
                                        catch (\Exception $e) { $paxCount = 1; }
                                        
                                        if ($paxCount <= 0) $paxCount = 1;

                                        $type = $get('cost_type');
                                        $totalLine = $price * $qty;
                                        
                                        if ($type === 'fixed') {
                                            $perPax = $totalLine / $paxCount;
                                            $note = ' (÷' . $paxCount . ' pax)';
                                        } else {
                                            $perPax = $totalLine / $occ;
                                            $note = ' (÷' . $occ . ')';
                                        }

                                        // Format hiển thị đẹp tùy loại tiền
                                        $decimals = ($currencyCode === 'VND') ? 0 : 2;
                                        return number_format($perPax, $decimals) . $note;
                                    })
                                    ->columnSpan(4)
                                    ->extraAttributes(['class' => 'text-right font-mono text-primary-600 font-bold']),
                            ]),
                    ]),

                // --- SECTION 3: TỔNG KẾT ---
                Forms\Components\Section::make(__('Final Calculation'))
                    ->columns(3)
                    ->schema([
                        // Markup (%)
                        Forms\Components\TextInput::make('markup_percent')
                            ->label(__('Markup (%)'))
                            ->numeric()
                            ->step(1)
                            ->default(15)
                            ->suffix('%')
                            ->formatStateUsing(fn ($state) => (float) $state)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, Get $get) => self::calculateTotals($set, $get)),

                        // Tổng Net
                        Forms\Components\TextInput::make('total_net_cost')
                            ->label(__('Total Net Cost (Group)'))
                            ->readOnly()
                            ->prefix($currencyCode), // 🔥 Dynamic Code

                        // Giá Bán (Selling Price)
                        Forms\Components\TextInput::make('price_per_pax')
                            ->label(__('Price per Pax'))
                            ->numeric()
                            ->prefix($currencySymbol) // 🔥 Dynamic Symbol
                            ->required()
                            ->extraInputAttributes(['class' => 'font-bold text-lg text-primary-600'])
                            ->suffixAction(
                                FormAction::make('sync_to_tour')
                                    ->icon('heroicon-o-arrow-path')
                                    ->color('success')
                                    ->tooltip(__('Apply Price to Tour'))
                                    ->requiresConfirmation()
                                    ->action(function (Get $get, $record) use ($currencySymbol) {
                                        $currentPrice = self::parseMoney($get('price_per_pax'));

                                        if (!$currentPrice) {
                                            Notification::make()->title(__('Price is invalid'))->warning()->send();
                                            return;
                                        }
                                        $tourId = $get('tour_program_id') ?? optional($record)->tour_program_id;
                                        if (!$tourId) {
                                            Notification::make()->title(__('Please select a Tour Program'))->danger()->send();
                                            return;
                                        }
                                        TourProgram::where('id', $tourId)->update(['price' => $currentPrice]);
                                        Notification::make()
                                            ->title(__('Price Updated Successfully'))
                                            ->body(__('New base price: :price', ['price' => number_format($currentPrice) . ' ' . $currencySymbol]))
                                            ->success()->send();
                                    })
                            ),
                    ]),
            ]);
    }

    // --- LOGIC TÍNH TOÁN CORE ---
    public static function calculateTotals(Set $set, Get $get): void
    {
        $items = $get('items') ?? []; 
        $currency = config('app.currency', 'VND'); // Lấy loại tiền hiện tại

        $paxCount = (int) self::parseQuantity($get('pax_count'));
        $markup = (float) $get('markup_percent'); 

        if ($paxCount <= 0) $paxCount = 1;

        $totalNetPerPax = 0; 

        foreach ($items as $item) {
            $qty = self::parseQuantity($item['quantity'] ?? 0);
            $price = self::parseMoney($item['unit_price'] ?? 0);
            
            $occupancy = (int) ($item['occupancy'] ?? 1);
            if ($occupancy < 1) $occupancy = 1;

            $type = $item['cost_type'] ?? 'variable';
            $totalLineCost = $price * $qty;

            if ($type === 'fixed') {
                $costPerPax = $totalLineCost / $paxCount;
            } else {
                $costPerPax = $totalLineCost / $occupancy;
            }

            $totalNetPerPax += $costPerPax;
        }

        $totalGroupNet = $totalNetPerPax * $paxCount;
        
        // Tính giá bán chưa làm tròn
        $sellingPriceRaw = $totalNetPerPax * (1 + ($markup / 100));

        // 🔥 LOGIC LÀM TRÒN THEO TIỀN TỆ
        $sellingPrice = 0;
        
        if ($currency === 'VND') {
            // VND: Làm tròn lên hàng nghìn (VD: 14500 -> 15000)
            if ($sellingPriceRaw > 0) {
                $sellingPrice = ceil($sellingPriceRaw / 1000) * 1000;
            }
            // Tổng Net VND làm tròn về số nguyên
            $totalGroupNet = round($totalGroupNet);
        } else {
            // USD/EUR: Làm tròn lên số nguyên hoặc giữ 2 số lẻ tùy bạn
            // Ở đây tôi chọn làm tròn lên số nguyên dương gần nhất (CEIL) cho an toàn lợi nhuận
            // VD: 65.1 -> 66
            $sellingPrice = ceil($sellingPriceRaw); 
            
            // Hoặc nếu muốn lấy lẻ: $sellingPrice = round($sellingPriceRaw, 2);
            
            // Tổng Net ngoại tệ giữ 2 số lẻ
            $totalGroupNet = round($totalGroupNet, 2);
        }

        $set('total_net_cost', $totalGroupNet); 
        $set('price_per_pax', $sellingPrice);   
    }

    public static function table(Table $table): Table
    {
        // Lấy loại tiền để hiển thị trong bảng
        $currencyCode = config('app.currency', 'USD');

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tourProgram.name')->label(__('Tour Program'))->searchable(),
                Tables\Columns\TextColumn::make('name')->label(__('Plan Name'))->searchable(),
                Tables\Columns\TextColumn::make('pax_count')->label(__('Pax'))->sortable(),
                
                // Hiển thị tiền tệ đúng loại
                Tables\Columns\TextColumn::make('total_net_cost')
                    ->label(__('Total Net'))
                    ->money($currencyCode) 
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('price_per_pax')
                    ->label(__('Selling Price'))
                    ->money($currencyCode) // 🔥 Tự động dùng USD/VND/...
                    ->weight('bold')
                    ->color('success')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')->label(__('Created At'))->date('d/m/Y'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ReplicateAction::make()
                    ->beforeReplicaSaved(function (TourEstimation $replica) { 
                        $replica->name = $replica->name . ' (Copy)'; 
                    }),
            ])
            ->bulkActions([ Tables\Actions\DeleteBulkAction::make() ]);
    }
    
    public static function getRelations(): array { return []; }
    public static function getPages(): array {
        return [
            'index' => Pages\ListTourEstimations::route('/'),
            'create' => Pages\CreateTourEstimation::route('/create'),
            'edit' => Pages\EditTourEstimation::route('/{record}/edit'),
        ];
    }
}