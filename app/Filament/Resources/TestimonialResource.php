<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Filament\Resources\TestimonialResource\RelationManagers;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right'; // Ikon komentar

    protected static ?string $navigationLabel = 'Testimoni';

    protected static ?string $modelLabel = 'Testimonial';

    protected static ?string $pluralModelLabel = 'Testimonials';

    protected static ?string $navigationGroup = 'Content Management';

    // protected static ?string $navigationGroup = 'Konten'; // Opsional: jika ingin dikelompokkan

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Bagian Teks Testimoni
                Forms\Components\Section::make('Konten Testimoni')
                    ->description('Bagi teks testimoni menjadi tiga bagian untuk highlighting.')
                    ->schema([
                        Forms\Components\Grid::make()
                            ->schema([
                                Forms\Components\Textarea::make('text_start')
                                    ->label('Teks Awal')
                                    ->placeholder('Bagian awal dari testimoni...')
                                    ->rows(3)
                                    ->columnSpan(1),

                                Forms\Components\Textarea::make('text_highlight')
                                    ->label('Teks Sorotan')
                                    ->placeholder('Bagian yang ingin disorot...')
                                    ->rows(3)
                                    ->columnSpan(1),

                                Forms\Components\Textarea::make('text_end')
                                    ->label('Teks Akhir')
                                    ->placeholder('Bagian akhir dari testimoni...')
                                    ->rows(3)
                                    ->columnSpan(1),
                            ])
                            ->columns(3),
                    ]),

                // Bagian Informasi Penulis
                Forms\Components\Section::make('Informasi Penulis')
                    ->description('Detail tentang penulis testimoni.')
                    ->schema([
                        Forms\Components\Grid::make()
                            ->schema([
                                Forms\Components\TextInput::make('author_name')
                                    ->label('Nama Penulis')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('author_title')
                                    ->label('Gelar/Jabatan')
                                    ->placeholder('Contoh: CEO Perusahaan ABC')
                                    ->maxLength(255)
                                    ->columnSpan(1),
                            ])
                            ->columns(2),
                    ]),

                // Bagian Pengaturan
                Forms\Components\Section::make('Pengaturan')
                    ->description('Konfigurasi tambahan untuk testimoni.')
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
                Tables\Columns\TextColumn::make('full_text') // Gunakan accessor full_text
                    ->label('Testimoni')
                    ->searchable(['text_start', 'text_highlight', 'text_end']) // Cari di semua bagian teks
                    ->sortable(false) // Tidak bisa diurutkan berdasarkan full_text
                    ->wrap()
                    ->limit(100) // Batasi panjang teks yang ditampilkan
                    ->html() // Izinkan HTML untuk highlighting jika diperlukan (opsional)
                    ->formatStateUsing(function ($record) {
                        // Format tampilan teks dengan highlight
                        $start = e($record->text_start ?? '');
                        $highlight = e($record->text_highlight ?? '');
                        $end = e($record->text_end ?? '');

                        if ($highlight) {
                            // Jika ada teks sorotan, tandai dengan tag <mark>
                            return sprintf('%s <mark>%s</mark> %s', $start, $highlight, $end);
                        }
                        // Jika tidak ada sorotan, tampilkan semua teks
                        return $start . $highlight . $end;
                    }),

                Tables\Columns\TextColumn::make('author_name')
                    ->label('Penulis')
                    ->searchable()
                    ->sortable()
                    ->description(fn(Testimonial $record): string => $record->author_title ?? ''), // Tampilkan jabatan sebagai deskripsi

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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
