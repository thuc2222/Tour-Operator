<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Models\Customer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Sales & Operations';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // CỘT TRÁI: THÔNG TIN CÁ NHÂN & LIÊN HỆ
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Personal Information')
                            ->schema([
                                Forms\Components\FileUpload::make('avatar')
                                    ->avatar()
                                    ->imageEditor()
                                    ->circleCropper()
                                    ->directory('avatars')
                                    ->columnSpanFull()
                                    ->alignCenter(),

                                Forms\Components\TextInput::make('full_name')
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\DatePicker::make('dob')
                                            ->label('Date of Birth')
                                            ->native(false)
                                            ->displayFormat('d/m/Y'),
                                            
                                        Forms\Components\Select::make('gender')
                                            ->options([
                                                'male' => 'Male',
                                                'female' => 'Female',
                                                'other' => 'Other',
                                            ]),
                                    ]),
                                
                                Forms\Components\TextInput::make('nationality')
                                    ->default('Vietnam'),
                            ]),

                        Forms\Components\Section::make('Contact Details')
                            ->schema([
                                Forms\Components\TextInput::make('phone')
                                    ->tel()
                                    ->required(),
                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->unique(ignoreRecord: true),
                                Forms\Components\Textarea::make('address')
                                    ->rows(2),
                            ]),
                    ])->columnSpan(1),

                // CỘT PHẢI: GIẤY TỜ & CRM
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Identity Documents')
                            ->description('Passport or ID Card details for travel insurance & visa.')
                            ->schema([
                                Forms\Components\Select::make('identity_type')
                                    ->options([
                                        'passport' => 'Passport',
                                        'id_card' => 'ID Card (CCCD)',
                                        'driving_license' => 'Driving License',
                                    ])
                                    ->default('passport')
                                    ->required(),

                                Forms\Components\TextInput::make('identity_number')
                                    ->label('Document Number'),

                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\DatePicker::make('identity_issue_date')
                                            ->label('Issue Date')
                                            ->native(false),
                                        Forms\Components\DatePicker::make('identity_expiry_date')
                                            ->label('Expiry Date')
                                            ->native(false),
                                    ]),

                                Forms\Components\FileUpload::make('identity_image')
                                    ->label('Scan/Photo')
                                    ->image()
                                    ->directory('customer-docs'),
                            ]),

                        Forms\Components\Section::make('CRM & Classification')
                            ->schema([
                                Forms\Components\Select::make('source')
                                    ->label('Lead Source')
                                    ->options([
                                        'direct' => 'Direct/Walk-in',
                                        'facebook' => 'Facebook Ads',
                                        'website' => 'Website',
                                        'referral' => 'Referral',
                                        'agent' => 'Travel Agent',
                                    ])
                                    ->required(),

                                Forms\Components\Select::make('type')
                                    ->label('Customer Class')
                                    ->options([
                                        'standard' => 'Standard',
                                        'potential' => 'Potential',
                                        'vip' => 'VIP',
                                        'blacklist' => 'Blacklist',
                                    ])
                                    ->default('standard')
                                    ->selectablePlaceholder(false),

                                Forms\Components\Textarea::make('internal_notes')
                                    ->label('Staff Notes')
                                    ->placeholder('Special requests, habits, warnings...')
                                    ->rows(3),
                            ]),
                    ])->columnSpan(2),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->circular(),
                
                Tables\Columns\TextColumn::make('full_name')
                    ->searchable()
                    ->weight('bold')
                    ->sortable(),

                Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->icon('heroicon-m-phone'),
                
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->icon('heroicon-m-envelope')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'vip' => 'warning', // Vàng
                        'potential' => 'info', // Xanh dương
                        'blacklist' => 'danger', // Đỏ
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('source')
                    ->badge()
                    ->color('success'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Joined')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('source'),
                Tables\Filters\SelectFilter::make('type')->label('Class'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
    
    // Đăng ký Relation Manager (Xem bước 4)
    public static function getRelations(): array
    {
        return [
            // Chúng ta sẽ thêm BookingHistory vào đây
            CustomerResource\RelationManagers\BookingsRelationManager::class, 
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
            'view' => Pages\ViewCustomer::route('/{record}'), // Thêm trang xem chi tiết
        ];
    }
}