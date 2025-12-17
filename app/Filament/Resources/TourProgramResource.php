<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TourProgramResource\Pages;
use App\Models\TourProgram;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Route;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Group;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Split;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextDesign;

// 🔥 Import cần thiết cho Repeater và Form Logic
use Filament\Forms\Components\Select;
use Filament\Forms\Get;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
// Đã sử dụng Forms\Components\Section thay vì riêng Section

class TourProgramResource extends Resource
{
    protected static ?string $model = TourProgram::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';
    protected static ?string $navigationGroup = 'Tours Management';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // === CỘT TRÁI: THÔNG TIN CHÍNH (Chiếm 2/3) ===
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('General Information')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Tour Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('code')
                                    ->label('Tour Code')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(50),

                                Select::make('tour_type')
                                    ->label('Tour type')
                                    ->options([
                                        'inbound' => 'Inbound',
                                        'outbound' => 'Outbound',
                                        'domestic' => 'Domestic',
                                    ])
                                    ->required()
                                    ->native(false),
                                
                                // 🔥 ĐIỂM KHỞI HÀNH (THÊM LẠI)
                                Forms\Components\TextInput::make('departure_point')
                                    ->label('Departure Point (City/Airport)')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(1),

                                // 🔥 ĐIỂM ĐẾN (REPEATER ĐA ĐIỂM)
                                Repeater::make('destination')
                                    ->label('Destinations (Cities/Locations)')
                                    ->schema([
                                        TextInput::make('name') 
                                            ->label('Location Name')
                                            ->required()
                                            ->placeholder('e.g., Ha Long Bay, Hoi An, Saigon')
                                    ])
                                    ->minItems(1)
                                    ->defaultItems(1)
                                    ->reorderable()
                                    ->collapsible()
                                    ->columns(2) // Sắp xếp nội dung Repeater trong 2 cột
                                    ->columnSpanFull(),

                                Forms\Components\Section::make('Departure Configuration')
                                    ->icon('heroicon-o-calendar-days')
                                    ->schema([
                                        // 1. Chọn chế độ
                                        Forms\Components\Select::make('departure_mode')
                                            ->label('Departure Mode')
                                            ->options([
                                                'fixed' => 'Fixed Departure (Series - Admin creates dates)',
                                                'daily' => 'Daily / On Request (Auto-generate dates)',
                                            ])
                                            ->default('fixed')
                                            ->required()
                                            ->live() 
                                            ->columnSpanFull(),

                                        // 2. Cấu hình cho Daily Tour (Chỉ hiện khi chọn Daily)
                                        Forms\Components\Group::make()
                                            ->visible(fn (Get $get) => $get('departure_mode') === 'daily')
                                            ->schema([
                                                Forms\Components\CheckboxList::make('operating_days')
                                                    ->label('Operating Days (Weekly)')
                                                    ->options([
                                                        'Mon' => 'Monday', 'Tue' => 'Tuesday', 'Wed' => 'Wednesday',
                                                        'Thu' => 'Thursday', 'Fri' => 'Friday', 'Sat' => 'Saturday', 'Sun' => 'Sunday',
                                                    ])
                                                    ->columns(4)
                                                    ->default(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'])
                                                    ->required(),

                                                Forms\Components\TextInput::make('min_advance_booking_days')
                                                    ->label('Min Advance Booking (Days)')
                                                    ->numeric()
                                                    ->default(1)
                                                    ->helperText('How many days in advance must the guest book?')
                                                    ->required(),
                                            ])
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\FileUpload::make('image')
                                    ->image()
                                    ->directory('tour-images')
                                    ->columnSpanFull(),
                                
                                Forms\Components\RichEditor::make('description')
                                    ->columnSpanFull(),
                            ])->columns(2),

                        // Lịch trình chi tiết (Repeater)
                        Forms\Components\Section::make('Detailed Itinerary')
                            ->schema([
                                Forms\Components\Repeater::make('itineraries') 
                                    ->relationship()
                                    ->schema([
                                        Forms\Components\TextInput::make('day_number')
                                            ->numeric()
                                            ->default(1)
                                            ->required()
                                            ->columnSpan(1),
                                        Forms\Components\TextInput::make('title')
                                            ->required()
                                            ->columnSpan(3),
                                        Forms\Components\Textarea::make('description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('meals')
                                            ->placeholder('e.g. B/L/D')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(4)
                                    ->itemLabel(fn (array $state): ?string => 'Day ' . ($state['day_number'] ?? '?') . ': ' . ($state['title'] ?? '')),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),

                // === CỘT PHẢI: CẤU HÌNH & GIÁ (Chiếm 1/3) ===
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Settings & Pricing')
                            ->schema([
                                Forms\Components\TextInput::make('price')
                                    ->label('Base Price (Marketing)')
                                    ->helperText('Displayed as "Price from..." on the website')
                                    ->numeric()
                                    ->prefix('₫')
                                    ->required(),

                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('days')->numeric()->default(1)->required(),
                                        Forms\Components\TextInput::make('nights')->numeric()->default(0)->required(),
                                    ]),

                                Forms\Components\Select::make('transport')
                                    ->options([
                                        'Car' => 'Car/Van',
                                        'Bus' => 'Bus',
                                        'Flight' => 'Flight',
                                        'Cruise' => 'Cruise',
                                    ])
                                    ->multiple(),
                            ]),
                            
                        Forms\Components\Section::make('Inclusions')
                            ->schema([
                                Forms\Components\RichEditor::make('included')
                                    ->label('Included')
                                    ->toolbarButtons(['bulletList', 'bold']),
                                    
                                Forms\Components\RichEditor::make('excluded')
                                    ->label('Excluded')
                                    ->toolbarButtons(['bulletList', 'bold']),
                            ]),
                            
                        Forms\Components\Section::make('Pricing Policy (Child & Infant)')
                            ->schema([
                                Forms\Components\Grid::make(2)->schema([
                                    // === CHILD CONFIGURATION ===
                                    Forms\Components\Fieldset::make('Child Policy')
                                        ->schema([
                                            Forms\Components\Select::make('child_price_type')
                                                ->label('Type')
                                                ->options([
                                                    'percent' => 'Percentage (%)',
                                                    'fixed' => 'Fixed Amount',
                                                ])
                                                ->default('percent')
                                                ->selectablePlaceholder(false)
                                                ->live(), 

                                            Forms\Components\TextInput::make('child_price_value')
                                                ->label('Value')
                                                ->numeric()
                                                ->default(75)
                                                ->required()
                                                ->suffix(fn (Get $get) => $get('child_price_type') === 'percent' ? '%' : config('app.currency_symbol', '₫')),
                                        ]),

                                    // === INFANT CONFIGURATION ===
                                    Forms\Components\Fieldset::make('Infant Policy')
                                        ->schema([
                                            Forms\Components\Select::make('infant_price_type')
                                                ->label('Type')
                                                ->options([
                                                    'percent' => 'Percentage (%)',
                                                    'fixed' => 'Fixed Amount',
                                                ])
                                                ->default('percent')
                                                ->selectablePlaceholder(false)
                                                ->live(),

                                            Forms\Components\TextInput::make('infant_price_value')
                                                ->label('Value')
                                                ->numeric()
                                                ->default(0)
                                                ->required()
                                                ->suffix(fn (Get $get) => $get('infant_price_type') === 'percent' ? '%' : config('app.currency_symbol', '₫')),
                                        ]),
                                ]),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    // === INFOLIST (Chi tiết Tour) ===
    public static function infolist(Infolist $infolist): Infolist
    {
    return $infolist
        ->schema([
            // --- HEADER: ẢNH VÀ THÔNG TIN CƠ BẢN ---
            Section::make()
                ->schema([
                    Split::make([
                        // Cột trái: Ảnh đại diện lớn
                        ImageEntry::make('image')
                            ->hiddenLabel()
                            ->grow(false)
                            ->width(300)
                            ->height(200)
                            ->extraImgAttributes(['class' => 'object-cover rounded-lg shadow-md']),

                        // Cột phải: Tên tour và Mã
                        Group::make([
                            TextEntry::make('name')
                                ->label('TOUR NAME')
                                ->size(TextEntry\TextEntrySize::Large)
                                ->weight(FontWeight::Bold)
                                ->color('primary'),
                            
                            TextEntry::make('code')
                                ->label('CODE')
                                ->badge()
                                ->color('gray'),

                            // 🔥 HIỂN THỊ ĐIỂM KHỞI HÀNH VÀ ĐIỂM ĐẾN
                            Grid::make(2)->schema([
                                TextEntry::make('departure_point')
                                    ->label('DEPARTURE')
                                    ->icon('heroicon-m-paper-airplane')
                                    ->weight(FontWeight::Bold)
                                    ->color('info'),
                                
                                TextEntry::make('destination') // Destination là mảng JSON
                                    ->label('DESTINATIONS')
                                    ->icon('heroicon-m-map-pin')
                                    ->weight(FontWeight::Bold)
                                    // Chuyển đổi mảng JSON thành chuỗi liệt kê
                                    ->listWithLineBreaks()
                                    ->formatStateUsing(function ($state) {
                                        if (is_array($state)) {
                                            // Giả định Repeater lưu dưới dạng: [{"name": "Ha Noi"}, {"name": "HCMC"}]
                                            return collect($state)->pluck('name')->implode(', ');
                                        }
                                        return $state;
                                    })
                                    ->color('info'),

                            ]),
                            
                            TextEntry::make('duration')
                                ->label('DURATION')
                                ->state(fn ($record) => "{$record->days} Days / {$record->nights} Nights")
                                ->icon('heroicon-m-clock'),
                                
                            TextEntry::make('price')
                                ->label('STARTING PRICE')
                                ->money('VND')
                                ->size(TextEntry\TextEntrySize::Large)
                                ->weight(FontWeight::Bold)
                                ->color('success'),
                        ])->grow(true),
                    ])->from('md'),
                ]),

            // --- NỘI DUNG CHÍNH (GRID 3 CỘT) ---
            Grid::make(3)->schema([
        
                // === CỘT TRÁI (2/3) ===
                Group::make()->columnSpan(2)->schema([
                    
                    // 1. DỊCH VỤ BAO GỒM & KHÔNG BAO GỒM
                    Section::make('Inclusions & Exclusions')
                        ->schema([
                            Grid::make(2)->schema([
                                // Cột Bao gồm (Màu xanh)
                                TextEntry::make('included')
                                    ->label('✅ SERVICES INCLUDED')
                                    ->html() // Render HTML từ RichEditor
                                    ->prose()
                                    ->columnSpan(1)
                                    ->extraAttributes(['class' => 'p-4 bg-green-50 rounded-lg border border-green-100']),

                                // Cột Không bao gồm (Màu đỏ)
                                TextEntry::make('excluded')
                                    ->label('❌ SERVICES EXCLUDED')
                                    ->html()
                                    ->prose()
                                    ->columnSpan(1)
                                    ->extraAttributes(['class' => 'p-4 bg-red-50 rounded-lg border border-red-100']),
                            ]),
                        ]),

                    // 2. MÔ TẢ & LỊCH TRÌNH
                    Section::make('Itinerary Details')
                        ->schema([
                            TextEntry::make('description')
                                ->label('Overview')
                                ->prose()
                                ->markdown(),
                            
                            RepeatableEntry::make('itineraries')
                                ->label('Daily Schedule')
                                ->schema([
                                    Grid::make(12)->schema([
                                        TextEntry::make('day_number')
                                            ->hiddenLabel()
                                            ->formatStateUsing(fn ($state) => "DAY $state")
                                            ->badge()
                                            ->color('info')
                                            ->columnSpan(2),
                                        
                                        Group::make([
                                            TextEntry::make('title')->hiddenLabel()->weight(FontWeight::Bold),
                                            TextEntry::make('meals')->hiddenLabel()->icon('heroicon-m-cake')->color('gray'),
                                            TextEntry::make('description')->hiddenLabel()->html()->prose(),
                                        ])->columnSpan(10),
                                    ])
                                ]),
                        ]),
                ]),

                // === CỘT PHẢI (1/3) ===
                Group::make()->columnSpan(1)->schema([
                    Section::make('Logistics')->schema([
                        TextEntry::make('transport')->badge()->color('warning'),
                        TextEntry::make('days')->inlineLabel(),
                        TextEntry::make('nights')->inlineLabel(),
                        TextEntry::make('tour_type')->badge()->label('Tour Type')->color('success'),
                    ]),
                    
                    // Thêm phần hiển thị cấu hình khởi hành (Daily/Fixed)
                    Section::make('Departure Settings')
                        ->schema([
                            TextEntry::make('departure_mode')
                                ->label('Mode')
                                ->badge()
                                ->formatStateUsing(fn ($state) => match ($state) {
                                    'fixed' => 'Fixed Series',
                                    'daily' => 'Daily / On Request',
                                    default => $state,
                                }),

                            TextEntry::make('operating_days')
                                ->label('Operating Days')
                                ->listWithLineBreaks()
                                ->visible(fn ($record) => $record->departure_mode === 'daily'),
                                
                            TextEntry::make('min_advance_booking_days')
                                ->label('Min Advance Booking')
                                ->suffix('days')
                                ->visible(fn ($record) => $record->departure_mode === 'daily'),
                        ]),
                ]),
            ]),
        ]);
    }
    
    // === TABLE, RELATIONS, PAGES giữ nguyên ===
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image'),
                
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->limit(50)
                    ->wrap(),
                
                // Hiển thị thời lượng
                Tables\Columns\TextColumn::make('duration')
                    ->label('Duration')
                    ->state(fn (TourProgram $record) => "{$record->days}D / {$record->nights}N"),

                // Hiển thị giá
                Tables\Columns\TextColumn::make('price')
                    ->money(config('app.currency'))
                    ->label('Price'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->date()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),

                    Action::make('print')
                        ->label('Print Program')
                        ->icon('heroicon-o-printer')
                        ->url(fn (TourProgram $record) => Route::has('tour_programs.print') 
                            ? route('tour_programs.print', $record) 
                            : '#')
                        ->openUrlInNewTab()
                        ->visible(fn () => Route::has('tour_programs.print')),

                    Tables\Actions\ReplicateAction::make()
                        ->label('Duplicate')
                        ->beforeReplicaSaved(function (TourProgram $replica) {
                            $replica->name = $replica->name . ' (Copy)';
                            $replica->code = $replica->code . '-COPY-' . rand(10, 99); 
                        }),

                    Tables\Actions\DeleteAction::make(),
                ])
                ->link()
                ->label('Actions'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTourPrograms::route('/'),
            'create' => Pages\CreateTourProgram::route('/create'),
            'edit' => Pages\EditTourProgram::route('/{record}/edit'),
            // 'view' => Pages\ViewTourProgram::route('/{record}'), // Cần tạo file này nếu muốn dùng ViewAction
        ];
    }
}