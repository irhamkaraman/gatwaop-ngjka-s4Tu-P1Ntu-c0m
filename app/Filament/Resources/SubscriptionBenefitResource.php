<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubscriptionBenefitResource\Pages;
use App\Filament\Resources\SubscriptionBenefitResource\RelationManagers;
use App\Models\SubscriptionBenefit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SubscriptionBenefitResource extends Resource
{
    protected static ?string $model = SubscriptionBenefit::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart'; // Ikon benefit/heart

    protected static ?string $navigationLabel = 'Benefit Berlangganan';

    protected static ?string $modelLabel = 'Benefit';

    protected static ?string $pluralModelLabel = 'Benefit Berlangganan';

    protected static ?string $navigationGroup = 'Content Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Konten Benefit')
                    ->description('Detail dari benefit berlangganan.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Benefit')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi Benefit')
                            ->required()
                            ->rows(3)
                            ->maxLength(1000) // Batasi panjang deskripsi
                            ->columnSpanFull()
                            ->helperText('Jelaskan benefit secara singkat dan menarik.'),

                        Forms\Components\TextInput::make('icon_class')
                            ->label('Class CSS Ikon (Opsional)')
                            ->maxLength(255)
                            ->helperText('Contoh: heroicon-o-lock-closed, fas fa-shield-alt. Kosongkan jika tidak perlu.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Pengaturan')
                    ->description('Konfigurasi tambahan untuk benefit.')
                    ->schema([
                        Forms\Components\Grid::make()
                            ->schema([
                                Forms\Components\Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->default(true)
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('sort_order')
                                    ->label('Urutan')
                                    ->integer()
                                    ->default(0)
                                    ->minValue(0)
                                    ->helperText('Angka yang lebih kecil akan muncul lebih awal.')
                                    ->columnSpan(1),
                            ])
                            ->columns(2),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->limit(50), // Batasi panjang judul di tabel

                Tables\Columns\TextColumn::make('description')
                    ->label('Deskripsi')
                    ->searchable()
                    ->sortable(false) // Tidak bisa diurutkan berdasarkan deskripsi
                    ->wrap()
                    ->limit(100), // Batasi panjang deskripsi di tabel

                // Kolom Ikon (Opsional)
                Tables\Columns\TextColumn::make('icon_class')
                    ->label('Ikon')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // Sembunyikan secara default

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('activate')
                        ->label('Aktifkan')
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records) {
                            $records->each->update(['is_active' => true]);
                        })
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion(),

                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Nonaktifkan')
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records) {
                            $records->each->update(['is_active' => false]);
                        })
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->defaultSort('sort_order'); // Urutkan berdasarkan sort_order secara default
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
            'index' => Pages\ListSubscriptionBenefits::route('/'),
            'create' => Pages\CreateSubscriptionBenefit::route('/create'),
            'edit' => Pages\EditSubscriptionBenefit::route('/{record}/edit'),
        ];
    }
}
