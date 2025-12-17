<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\CustomerResource\RelationManagers\BookingsRelationManager;

class BookingsRelationManager extends RelationManager
{
    protected static string $relationship = 'bookings';

    protected static ?string $recordTitleAttribute = 'booking_code';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('booking_code')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('booking_code')
            ->columns([
                Tables\Columns\TextColumn::make('booking_code')
                    ->weight('bold')
                    ->color('primary')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('tourDate.tourProgram.name')
                    ->label('Tour')
                    ->limit(40),

                Tables\Columns\TextColumn::make('tourDate.start_date')
                    ->label('Departure')
                    ->date('d/m/Y'),

                Tables\Columns\TextColumn::make('total_price')
                    ->money('VND'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'confirmed' => 'success',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Không cần nút tạo mới ở đây vì thường tạo booking từ quy trình sales
            ])
            ->actions([
                // Nút xem chi tiết Booking
                Tables\Actions\Action::make('View Booking')
                    ->icon('heroicon-m-eye')
                    ->url(fn ($record) => route('filament.admin.resources.bookings.edit', $record)),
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
            BookingsRelationManager::class,
        ];
    }
}