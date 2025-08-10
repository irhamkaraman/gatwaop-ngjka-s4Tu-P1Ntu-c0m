<?php

namespace App\Filament\Resources\ApiV2;

use App\Filament\Resources\ApiV2\SiteResource\Pages;
use App\Filament\Resources\ApiV2\SiteResource\RelationManagers;
use App\Models\Site;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class SiteResource extends Resource
{
    protected static ?string $model = Site::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationLabel = 'Situs Web V2';

    protected static ?string $modelLabel = 'Situs Web V2';

    protected static ?string $pluralModelLabel = 'Situs Web V2';

    protected static ?string $navigationGroup = 'API V2';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dasar')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Situs')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('url')
                            ->label('URL Situs')
                            ->url()
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('domain')
                            ->label('Domain')
                            ->helperText('Domain situs (opsional, akan digunakan untuk filtering)')
                            ->maxLength(255),
                        Forms\Components\Select::make('category')
                            ->label('Kategori')
                            ->options(function () {
                                return \App\Models\Category::active()->ordered()->pluck('name', 'slug')->toArray();
                            })
                            ->searchable()
                            ->required()
                            ->default('general')
                            ->helperText('Pilih kategori fungsional untuk situs ini'),

                        Forms\Components\FileUpload::make('logo_path')
                            ->label('Logo Situs')
                            ->image()
                            ->imageEditor()
                            ->directory('site-logos')
                            ->disk('public') // ✅ Wajib: simpan di disk public
                            ->visibility('public') // ✅ Wajib: agar bisa diakses web
                            ->getUploadedFileNameForStorageUsing(function ($file): string {
                                // Has nama file + timestamp agar unik
                                $extension = $file->getClientOriginalExtension();
                                $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                                return now()->timestamp . '_' . Str::slug($name, '_') . '.' . $extension;
                            })
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml'])
                            ->maxSize(2048)
                            ->helperText('Upload logo situs (maksimal 2MB)'),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->maxLength(500),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),

                        Forms\Components\Select::make('visibility')
                            ->label('Visibilitas Role')
                            ->options([
                                'both' => 'Semua Role',
                                'elite' => 'Elite Saja',
                                'premium' => 'Premium Saja',
                            ])
                            ->default('both')
                            ->required()
                            ->helperText('Tentukan role mana yang dapat mengakses situs ini'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('File JSON Cookies')
                    ->description('Upload file JSON yang berisi data cookies untuk situs ini')
                    ->schema([
                        Forms\Components\FileUpload::make('json_files')
                            ->label('File JSON Cookies')
                            ->acceptedFileTypes(['application/json', '.json'])
                            // --- PERUBAHAN DI SINI ---
                            ->directory('json-files') // Tentukan direktori
                            ->visibility('public') // Tentukan visibilitas
                            ->preserveFilenames() // <-- AKTIFKAN. Ini memungkinkan getUploadedFileNameForStorageUsing bekerja atau menyimpan nama asli/hash.
                            // KITA TIDAK GUNAKAN getUploadedFileNameForStorageUsing yang kompleks di sini
                            // Kita akan rename file di mutateFormData...
                            // Jika Anda ingin prefix sederhana, bisa gunakan:
                            /*
                            ->getUploadedFileNameForStorageUsing(function ($file): string {
                                // Prefix sederhana, urutan ditangani di mutateFormData...
                                $extension = $file->getClientOriginalExtension() ?: 'json';
                                $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                                // Gunakan uniqid atau timestamp untuk membedakan file dengan nama sama
                                return 'temp_' . uniqid() . '_' . Str::slug($name, '_') . '.' . $extension;
                            })
                            */
                            // Tapi untuk sekarang, biarkan default (hash nama)
                            ->maxSize(5120)
                            ->multiple()
                            ->reorderable() // Tetap bisa diurutkan
                            ->downloadable()
                            ->deletable()
                            // ->previewable(false) // Opsional
                            ->helperText('Upload multiple file JSON berisi data cookies (maksimal 5MB per file). Urutan dapat diubah dengan drag & drop.')
                            ->hint('Nama file akan diganti otomatis sesuai format setelah disimpan.')
                            ->live(),
                    ]),

                Forms\Components\Section::make('Akun Alternatif')
                    ->description('Kelola akun alternatif untuk situs ini')
                    ->schema([
                        Forms\Components\Repeater::make('alternative_accounts')
                            ->label('Akun Alternatif')
                            ->schema([
                                Forms\Components\TextInput::make('account_name')
                                    ->label('Nama Akun')
                                    ->required(),

                                Forms\Components\TextInput::make('username')
                                    ->label('Username/Email')
                                    ->required(),

                                Forms\Components\TextInput::make('password')
                                    ->label('Password')
                                    ->required(),

                                Forms\Components\Toggle::make('is_primary')
                                    ->label('Akun Utama')
                                    ->default(false),

                                Forms\Components\Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->default(true),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->addActionLabel('Tambah Akun'),
                    ]),

                Forms\Components\Section::make('Pengalihan Situs Kustom')
                    ->description('Konfigurasi untuk halaman maintenance dan pengalihan')
                    ->schema([
                        Forms\Components\Toggle::make('enable_custom_redirect')
                            ->label('Aktifkan Pengalihan Kustom')
                            ->default(false)
                            ->live(),

                        Forms\Components\TextInput::make('redirect_title')
                            ->label('Judul Halaman Maintenance')
                            ->default('Situs Sedang Maintenance')
                            ->visible(fn(Forms\Get $get) => $get('enable_custom_redirect')),

                        Forms\Components\TextInput::make('redirect_content')
                            ->label('Konten Halaman Maintenance')
                            ->default('<p>Situs sedang dalam tahap pemeliharaan. Silakan coba lagi nanti.</p>')
                            ->visible(fn(Forms\Get $get) => $get('enable_custom_redirect')),

                        Forms\Components\TextInput::make('redirect_url')
                            ->label('URL Pengalihan')
                            ->url()
                            ->helperText('URL tujuan pengalihan (opsional)')
                            ->visible(fn(Forms\Get $get) => $get('enable_custom_redirect')),

                        Forms\Components\Select::make('redirect_delay')
                            ->label('Delay Pengalihan (detik)')
                            ->options([
                                0 => 'Langsung',
                                3 => '3 detik',
                                5 => '5 detik',
                                10 => '10 detik',
                                30 => '30 detik',
                            ])
                            ->default(5)
                            ->visible(fn(Forms\Get $get) => $get('enable_custom_redirect')),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo_path')
                    ->label('Logo')
                    ->circular()
                    ->size(40)
                    ->defaultImageUrl('/images/default-site-logo.png'),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Situs')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('url')
                    ->label('URL')
                    ->searchable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('domain')
                    ->label('Domain')
                    ->searchable()
                    ->placeholder('Tidak ada domain'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                Tables\Columns\TextColumn::make('visibility')
                    ->label('Visibilitas')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'both' => 'Semua Role',
                        'elite' => 'Elite Saja',
                        'premium' => 'Premium Saja',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'both' => 'success',
                        'elite' => 'warning',
                        'premium' => 'info',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('json_files_count')
                    ->label('File JSON')
                    ->getStateUsing(fn($record) => $record->jsonFiles()->count())
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('accounts_count')
                    ->label('Akun')
                    ->getStateUsing(fn($record) => count($record->alternative_accounts ?? []))
                    ->badge()
                    ->color('success'),

                Tables\Columns\IconColumn::make('enable_custom_redirect')
                    ->label('Redirect')
                    ->boolean(),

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

                Tables\Filters\TernaryFilter::make('enable_custom_redirect')
                    ->label('Pengalihan Aktif'),

                Tables\Filters\SelectFilter::make('visibility')
                    ->label('Visibilitas Role')
                    ->options([
                        'both' => 'Semua Role',
                        'elite' => 'Elite Saja',
                        'premium' => 'Premium Saja',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    // --- FUNGSI UNTUK MENANGANI PENYIMPANAN DAN RENAME FILE ---
    /**
     * Rename file JSON yang sudah diunggah sesuai format yang diinginkan.
     *
     * @param array $filePaths Array path file yang disimpan oleh Filament (bisa hash, bisa nama asli)
     * @param array $siteData Data situs dari form
     * @return array Array path file yang baru (sudah direname)
     */
    protected static function renameJsonFiles(array $filePaths, array $siteData): array
    {
        $renamedFilePaths = [];
        $siteName = Arr::get($siteData, 'name', 'site');
        $siteDomain = Arr::get($siteData, 'domain', 'domain');
        $siteVisibility = Arr::get($siteData, 'visibility', 'both');

        $sanitizedName = Str::slug($siteName, '_');
        $sanitizedDomain = Str::slug($siteDomain, '_');
        $sanitizedRole = match ($siteVisibility) {
            'elite' => 'elite',
            'premium' => 'premium',
            default => 'all',
        };

        $directory = 'json-files';
        $disk = 'public';

        // Pastikan direktori ada
        if (!Storage::disk($disk)->exists($directory)) {
            Storage::disk($disk)->makeDirectory($directory);
        }

        // Karena ini adalah array path file yang sudah disimpan oleh Filament,
        // urutannya sudah sesuai dengan yang diatur oleh reorderable() di UI.
        // Kita tinggal rename berdasarkan index-nya.
        foreach ($filePaths as $index => $filePath) {
            // Pastikan file ada
            if (is_string($filePath) && Storage::disk($disk)->exists($filePath)) {
                $sequenceNumber = $index + 1; // Urutan dimulai dari 1

                // Dapatkan informasi file
                $currentFilename = basename($filePath);
                $originalExtension = pathinfo($currentFilename, PATHINFO_EXTENSION) ?: 'json';

                // Buat nama file baru
                $newFilename = "{$sanitizedName}_{$sanitizedDomain}_{$sanitizedRole}_{$sequenceNumber}.{$originalExtension}";
                $newPath = $directory . '/' . $newFilename;

                // Rename file
                // Periksa apakah nama sudah benar (mencegah rename ganda jika sudah sesuai)
                if ($currentFilename === $newFilename) {
                    // Nama sudah sesuai, gunakan kembali
                    $renamedFilePaths[] = $filePath;
                } else {
                    // Rename file
                    if (Storage::disk($disk)->move($filePath, $newPath)) {
                        $renamedFilePaths[] = $newPath;
                    } else {
                        Log::warning("Failed to rename JSON file: {$filePath} to {$newPath}");
                        // Jika gagal, tetap gunakan path lama
                        $renamedFilePaths[] = $filePath;
                    }
                }
            } else {
                // Jika path tidak valid atau file tidak ada, abaikan
                // Ini bisa terjadi jika ada error sebelumnya atau file dihapus
                Log::warning("Invalid or non-existent file path encountered during rename: " . print_r($filePath, true));
            }
        }

        return $renamedFilePaths;
    }
    // --- AKHIR FUNGSI ---

    // --- PERBAIKI method ini untuk Create ---
    public static function mutateFormDataBeforeCreate(array $data): array
    {
        // Saat membuat, semua file adalah yang baru diunggah
        // $data['json_files'] akan berisi array path file yang disimpan oleh Filament
        if (isset($data['json_files']) && is_array($data['json_files']) && !empty($data['json_files'])) {
            // Rename file sesuai format
            $data['json_files'] = static::renameJsonFiles($data['json_files'], $data);
        } else {
            $data['json_files'] = []; // Pastikan array kosong jika tidak ada file
        }

        return $data;
    }

    // --- PERBAIKI method ini untuk Edit/Update ---
    public static function mutateFormDataBeforeSave(array $data): array
    {
        // Saat menyimpan/edit, $data['json_files'] akan berisi array path file
        // (baik yang baru diunggah maupun yang sudah ada dari database)
        // Kita rename semua file yang ada di array ini.
        if (isset($data['json_files']) && is_array($data['json_files'])) {
            // Rename file sesuai format dan urutan baru
            $data['json_files'] = static::renameJsonFiles($data['json_files'], $data);
        } else {
            // Jika key tidak ada atau null, set ke array kosong
            // Ini penting saat semua file dihapus dari form.
            if (array_key_exists('json_files', $data)) {
                $data['json_files'] = [];
            }
            // Jika key tidak ada sama sekali, kita tidak ubah apa-apa
            // karena mungkin field ini tidak disentuh dalam form submission ini.
        }

        return $data;
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\JsonFilesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSites::route('/'),
            'create' => Pages\CreateSite::route('/create'),
            'view' => Pages\ViewSite::route('/{record}'),
            'edit' => Pages\EditSite::route('/{record}/edit'),
        ];
    }
}
