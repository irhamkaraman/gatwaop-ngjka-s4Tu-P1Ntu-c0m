<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogPostResource\Pages;
use App\Filament\Resources\BlogPostResource\RelationManagers;
use App\Models\BlogPost;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BlogPostResource extends Resource
{
    protected static ?string $model = BlogPost::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text'; // Ikon dokumen untuk post

    protected static ?string $navigationLabel = 'Postingan Blog';

    protected static ?string $modelLabel = 'Postingan';

    protected static ?string $pluralModelLabel = 'Postingan Blog';

    protected static ?string $navigationGroup = 'Blog'; // Opsional: jika ingin dikelompokkan

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Konten Postingan')
                    ->description('Detail utama postingan blog.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true) // Update slug saat judul berubah
                            ->afterStateUpdated(fn(Forms\Set $set, ?string $state) => $set('slug', str()->slug($state ?? '')))
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true) // Pastikan slug unik
                            // ->readOnly() // Bisa dibuat editable jika admin ingin kustomisasi
                            ->dehydrated() // Tetap disimpan
                            ->columnSpanFull(),

                        Forms\Components\Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name') // Gunakan relasi
                            ->searchable()
                            ->preload() // Muat semua kategori untuk searchable yang lebih baik
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('thumbnail_path')
                            ->label('Thumbnail')
                            ->image() // Hanya file gambar
                            ->imageEditor() // Editor gambar bawaan Filament
                            ->directory('blog-thumbnails') // Direktori penyimpanan
                            ->visibility('public') // Visibilitas file
                            ->maxSize(5120) // Max 5MB
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml']) // Tipe file diterima
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('16:9') // Rasio potong 16:9
                            ->imageResizeTargetWidth('1280')
                            ->imageResizeTargetHeight('720')
                            ->columnSpanFull()
                            ->helperText('Unggah gambar thumbnail untuk postingan ini. Disarankan rasio 16:9.'),

                        Forms\Components\Textarea::make('excerpt')
                            ->label('Ringkasan (Excerpt)')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull()
                            ->helperText('Deskripsi singkat dari postingan, ditampilkan di daftar postingan.'),

                        // --- Rich Editor untuk Konten ---
                        Forms\Components\RichEditor::make('content')
                            ->label('Konten')
                            ->required()
                            ->toolbarButtons([
                                'attachFiles', // Lampirkan file/gambar
                                'blockquote',
                                'bold',
                                'bulletList',
                                'codeBlock',
                                'h2',
                                'h3', // Heading
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'underline',
                                'undo',
                                // Tambahkan lainnya sesuai kebutuhan: 'alignLeft', 'alignCenter', 'alignRight'
                            ])
                            ->columnSpanFull()
                            ->extraInputAttributes(['style' => 'min-height: 300px;']), // Tinggi minimum editor
                        // --- Akhir Rich Editor ---
                    ])
                    ->columns(2), // Gunakan 2 kolom untuk field-field pendek

                Forms\Components\Section::make('SEO (Search Engine Optimization)')
                    ->description('Optimasi metadata untuk mesin pencari.')
                    ->schema([
                        Forms\Components\TextInput::make('meta_title')
                            ->label('Meta Title')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->helperText('Judul yang muncul di hasil pencarian. Jika kosong, akan menggunakan judul postingan.'),

                        Forms\Components\Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull()
                            ->helperText('Deskripsi singkat untuk hasil pencarian. Jika kosong, akan menggunakan excerpt.'),

                        Forms\Components\TagsInput::make('meta_keywords')
                            ->label('Meta Keywords')
                            ->separator(',') // Pisahkan dengan koma
                            ->columnSpanFull()
                            ->helperText('Kata kunci yang relevan dengan postingan, dipisahkan dengan koma.'),
                    ])
                    ->collapsible() // Bisa dilipat
                    ->collapsed() // Awalnya dilipat
                    ->columns(2),

                Forms\Components\Section::make('Pengaturan Publikasi')
                    ->description('Kontrol kapan dan bagaimana postingan dipublikasikan.')
                    ->schema([
                        Forms\Components\Toggle::make('is_published')
                            ->label('Publikasikan')
                            ->default(false)
                            ->live() // Update field lain saat toggle berubah
                            ->columnSpanFull(),

                        Forms\Components\DateTimePicker::make('published_at')
                            ->label('Tanggal Publikasi')
                            ->native(false) // Gunakan datepicker kustom Filament
                            ->seconds(false) // Hilangkan detik
                            ->displayFormat('d/m/Y H:i') // Format tampilan
                            ->time(false) // Sementara sembunyikan waktu jika tidak perlu
                            // ->visible(fn (Forms\Get $get): bool => $get('is_published')) // Tampilkan hanya jika dipublikasikan
                            ->columnSpanFull()
                            ->helperText('Tanggal dan waktu postingan akan muncul secara publik. Biarkan kosong untuk segera dipublikasikan.'),
                        // Jika menggunakan author:
                        // Forms\Components\Select::make('author_id')
                        //     ->label('Penulis')
                        //     ->relationship('author', 'name')
                        //     ->searchable()
                        //     ->preload()
                        //     ->required()
                        //     ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail_path') // Gunakan accessor
                    ->label('Thumbnail')
                    ->circular()
                    ->size(40) // Ukuran gambar kecil
                    ->toggleable(isToggledHiddenByDefault: false), // Tampilkan secara default

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('category.name') // Tampilkan nama kategori
                    ->label('Kategori')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false), // Tampilkan secara default

                Tables\Columns\TextColumn::make('excerpt')
                    ->label('Ringkasan')
                    ->searchable()
                    ->sortable(false)
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('is_published')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('warning')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('Dipublikasikan')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false), // Tampilkan secara default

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
                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->label('Kategori')
                    ->searchable()
                    ->preload(),
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Status Publikasi'),
                // Filter berdasarkan rentang tanggal publikasi
                Tables\Filters\Filter::make('published_at')
                    ->form([
                        Forms\Components\DatePicker::make('published_from')
                            ->label('Dipublikasikan Mulai')
                            ->native(false)
                            ->displayFormat('d/m/Y'),
                        Forms\Components\DatePicker::make('published_until')
                            ->label('Dipublikasikan Sampai')
                            ->native(false)
                            ->displayFormat('d/m/Y'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['published_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('published_at', '>=', $date),
                            )
                            ->when(
                                $data['published_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('published_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(), // Tambahkan ViewAction
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('publish')
                        ->label('Publikasikan')
                        ->action(fn(\Illuminate\Database\Eloquent\Collection $records) => $records->each->update(['is_published' => true, 'published_at' => now()]))
                        ->requiresConfirmation(),
                    Tables\Actions\BulkAction::make('unpublish')
                        ->label('Batalkan Publikasi')
                        ->action(fn(\Illuminate\Database\Eloquent\Collection $records) => $records->each->update(['is_published' => false, 'published_at' => null]))
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('published_at', 'desc'); // Urutkan berdasarkan tanggal publikasi, terbaru dulu
    }

    public static function getRelations(): array
    {
        return [
            // Tambahkan relation manager jika diperlukan, misal komentar
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlogPosts::route('/'),
            'create' => Pages\CreateBlogPost::route('/create'),
            // 'view' => Pages\ViewBlogPost::route('/{record}'),
            'edit' => Pages\EditBlogPost::route('/{record}/edit'),
        ];
    }
}
