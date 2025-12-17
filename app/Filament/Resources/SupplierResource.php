<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupplierResource\Pages;
use App\Filament\Resources\SupplierResource\RelationManagers;
use App\Models\Supplier;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Get;
use App\Filament\Resources\SupplierResource\RelationManagers\ServicesRelationManager;

class SupplierResource extends Resource
{
    protected static ?string $model = Supplier::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationGroup = 'Tours Management'; // Nhóm mới
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // --- SECTION 1: PHÂN LOẠI & CƠ BẢN ---
                Forms\Components\Section::make('Basic Info')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('type')
                            ->options([
                                'hotel' => 'Hotel/Resort',
                                'restaurant' => 'Restaurant',
                                'transport' => 'Transportation (Bus/Car)',
                                'landtour' => 'Landtour Partner',
                                'ticket' => 'Sightseeing Ticket',
                                'other' => 'Other',
                            ])
                            ->required()
                            ->live(), // Kích hoạt để render lại form bên dưới

                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->columnSpan(2),
                            
                        Forms\Components\TextInput::make('code')
                            ->label('Code')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->placeholder('e.g. HTL001'),

                        Forms\Components\TextInput::make('tax_code')
                            ->label('Tax ID'),
                            
                        Forms\Components\Select::make('city_id')
                            ->relationship('city', 'name')
                            ->searchable()
                            ->preload(),
                    ]),

                // --- SECTION 2: THÔNG TIN ĐẶC THÙ (ĐỘNG) ---
                Forms\Components\Section::make('Specific Details')
                    ->schema([
                        // Chỉ hiện khi Type = Hotel
                        Forms\Components\TextInput::make('metadata.stars')
                            ->label('Star Rating')
                            ->numeric()
                            ->minValue(1)->maxValue(5)
                            ->suffix('Stars')
                            ->visible(fn (Get $get) => $get('type') === 'hotel'),

                        Forms\Components\TimePicker::make('metadata.checkin_time')
                            ->label('Check-in Time')
                            ->visible(fn (Get $get) => $get('type') === 'hotel'),

                        // Chỉ hiện khi Type = Restaurant
                        Forms\Components\TextInput::make('metadata.capacity')
                            ->label('Max Capacity (Pax)')
                            ->numeric()
                            ->visible(fn (Get $get) => $get('type') === 'restaurant'),
                        
                        Forms\Components\TextInput::make('metadata.cuisine')
                            ->label('Cuisine Type')
                            ->placeholder('Vietnamese, Western, Halal...')
                            ->visible(fn (Get $get) => $get('type') === 'restaurant'),

                        // Chỉ hiện khi Type = Transport
                        Forms\Components\TextInput::make('metadata.vehicle_count')
                            ->label('Fleet Size')
                            ->numeric()
                            ->visible(fn (Get $get) => $get('type') === 'transport'),
                    ])
                    ->columns(3)
                    ->hidden(fn (Get $get) => !$get('type')), // Ẩn cả section nếu chưa chọn type

                // --- SECTION 3: LIÊN HỆ & THANH TOÁN ---
                Forms\Components\Tabs::make('Details')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Contact')
                            ->icon('heroicon-o-phone')
                            ->schema([
                                Forms\Components\TextInput::make('contact_person'),
                                Forms\Components\TextInput::make('phone'),
                                Forms\Components\TextInput::make('email')->email(),
                                Forms\Components\Textarea::make('address')->columnSpanFull(),
                            ])->columns(2),

                        Forms\Components\Tabs\Tab::make('Finance (Bank)')
                            ->icon('heroicon-o-banknotes')
                            ->schema([
                                Forms\Components\TextInput::make('bank_name'),
                                Forms\Components\TextInput::make('bank_account_number'),
                                Forms\Components\TextInput::make('bank_account_holder'),
                            ])->columns(3),
                            
                        Forms\Components\Tabs\Tab::make('Internal Note')
                            ->icon('heroicon-o-pencil-square')
                            ->schema([
                                Forms\Components\Select::make('rating')
                                    ->label('Quality Rating')
                                    ->options([
                                        1 => '1 Star',
                                        2 => '2 Stars',
                                        3 => '3 Stars',
                                        4 => '4 Stars',
                                        5 => '5 Stars',
                                    ])
                                    ->default(5)
                                    ->native(false),
                                Forms\Components\Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        'active' => 'Active', 
                                        'inactive' => 'Inactive', 
                                        'blacklist' => 'Blacklist'
                                    ])
                                    ->default('active')
                                    ->required(),
                                Forms\Components\RichEditor::make('note'),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'hotel' => 'primary',
                        'landtour' => 'warning',
                        'transport' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                Tables\Columns\TextColumn::make('name')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('city.name')->label('City')->sortable(),
                Tables\Columns\TextColumn::make('contact_person')->label('Contact'),
                Tables\Columns\TextColumn::make('phone')->icon('heroicon-m-phone'),
                Tables\Columns\TextColumn::make('rating')->label('Rating')->icon('heroicon-s-star')->color('warning'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type'),
                Tables\Filters\SelectFilter::make('city_id')->relationship('city', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
    return [
        ServicesRelationManager::class,
    ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuppliers::route('/'),
            'create' => Pages\CreateSupplier::route('/create'),
            'edit' => Pages\EditSupplier::route('/{record}/edit'),
        ];
    }
    }
