<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TourGuideResource\Pages;
use App\Models\TourGuide;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TourGuideResource extends Resource
{
    protected static ?string $model = TourGuide::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Tours Management'; // Nhóm Tours
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Profile Info')
                    ->schema([
                        Forms\Components\FileUpload::make('avatar')
                            ->avatar()
                            ->imageEditor()
                            ->circleCropper()
                            ->directory('guides-avatars')
                            ->columnSpanFull()
                            ->alignCenter(),

                        Forms\Components\TextInput::make('name')
                            ->required(),
                        
                        Forms\Components\TextInput::make('code')
                            ->label('License Number')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Forms\Components\DatePicker::make('license_expiry_date')
                            ->label('License Expiry')
                            ->native(false),

                        Forms\Components\Toggle::make('is_active')
                            ->default(true)
                            ->inline(false),
                    ])->columns(2),

                Forms\Components\Section::make('Skills & Contact')
                    ->schema([
                        // TagsInput giúp nhập ngôn ngữ dạng thẻ (nhấn Enter để thêm)
                        Forms\Components\TagsInput::make('languages')
                            ->suggestions(['Vietnamese', 'English', 'French', 'Chinese', 'Korean', 'Japanese', 'Spanish'])
                            ->placeholder('Type language and hit Enter')
                            ->columnSpanFull(),

                        Forms\Components\TagsInput::make('skills')
                            ->suggestions(['First Aid', 'Photography', 'History Expert', 'Team Building'])
                            ->columnSpanFull(),
                            
                        Forms\Components\TextInput::make('phone')->tel()->required(),
                        Forms\Components\TextInput::make('email')->email(),
                        
                        Forms\Components\TextInput::make('daily_rate')
                            ->numeric()
                            ->prefix('VND')
                            ->label('Daily Rate'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->circular(),
                
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('languages')
                    ->badge() // Hiển thị dạng thẻ màu rất đẹp
                    ->color('info')
                    ->separator(','),

                Tables\Columns\TextColumn::make('phone')
                    ->icon('heroicon-m-phone'),
                
                Tables\Columns\TextColumn::make('daily_rate')
                    ->money('VND')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                // Lọc theo ngôn ngữ (Rất hữu ích khi xếp tour)
                Tables\Filters\SelectFilter::make('languages')
                    ->options([
                        'English' => 'English',
                        'French' => 'French',
                        'Chinese' => 'Chinese',
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['value']) {
                            // Tìm trong JSON array
                            $query->whereJsonContains('languages', $data['value']);
                        }
                    }),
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
            // Sẽ làm: TourDatesRelationManager (Lịch sử đi tour)
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTourGuides::route('/'),
            'create' => Pages\CreateTourGuide::route('/create'),
            'edit' => Pages\EditTourGuide::route('/{record}/edit'),
        ];
    }
}