<?php

namespace App\Filament\Resources\SupplierResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ServicesRelationManager extends RelationManager
{
    protected static string $relationship = 'services';
    protected static ?string $title = 'Price List / Services';
    protected static ?string $icon = 'heroicon-o-currency-dollar';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Service Name')
                            ->placeholder('e.g. Standard Room / Buffet Lunch')
                            ->required()
                            ->columnSpan(1),
                            
                        Forms\Components\Select::make('unit')
                            ->options([
                                'pax' => 'Per Pax (Person)',
                                'room_night' => 'Per Room/Night',
                                'ticket' => 'Per Ticket',
                                'vehicle' => 'Per Vehicle',
                                'group' => 'Per Group',
                            ])
                            ->default('pax')
                            ->required(),
                    ]),

                Forms\Components\Section::make('Pricing')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('cost')
                            ->label('Net Cost (Vốn)')
                            ->numeric()
                            ->prefix('VND')
                            ->required(),

                        Forms\Components\TextInput::make('price')
                            ->label('Selling Price (Bán)')
                            ->numeric()
                            ->prefix('VND')
                            ->required(),
                    ]),

                Forms\Components\Section::make('Validity Period')
                    ->description('Leave empty if valid forever')
                    ->columns(2)
                    ->schema([
                        Forms\Components\DatePicker::make('valid_from')->native(false),
                        Forms\Components\DatePicker::make('valid_to')->native(false),
                    ]),
                    
                Forms\Components\Textarea::make('note')
                    ->columnSpanFull(),
                    
                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->weight('bold')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('unit')
                    ->badge(),

                Tables\Columns\TextColumn::make('cost')
                    ->label('Net Cost')
                    ->money('VND')
                    ->color('danger'), // Màu đỏ để chú ý chi phí

                Tables\Columns\TextColumn::make('price')
                    ->label('Selling Price')
                    ->money('VND')
                    ->color('success'), // Màu xanh là doanh thu

                Tables\Columns\TextColumn::make('valid_from')
                    ->label('Valid From')
                    ->date('d/m/Y')
                    ->placeholder('Any'),
                    
                Tables\Columns\TextColumn::make('valid_to')
                    ->label('Valid To')
                    ->date('d/m/Y')
                    ->placeholder('Any'),
                    
                Tables\Columns\ToggleColumn::make('is_active'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Add Service/Price'),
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