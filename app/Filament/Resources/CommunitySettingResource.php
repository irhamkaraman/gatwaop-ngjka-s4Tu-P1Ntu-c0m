<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommunitySettingResource\Pages;
use App\Filament\Resources\CommunitySettingResource\RelationManagers;
use App\Models\CommunitySetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CommunitySettingResource extends Resource
{
    protected static ?string $model = CommunitySetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group'; // Ikon komunitas

    protected static ?string $navigationLabel = 'Pengaturan Komunitas';

    protected static ?string $modelLabel = 'Pengaturan';

    protected static ?string $pluralModelLabel = 'Pengaturan Komunitas';

    // protected static ?string $navigationGroup = 'Pengaturan'; // Opsional

    // Sembunyikan dari sidebar navigation karena kita akan gunakan custom page
    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Settings')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Banner Navbar')
                            ->icon('heroicon-o-bell-alert')
                            ->schema([
                                Forms\Components\Toggle::make('navbar_banner_enabled')
                                    ->label('Aktifkan Banner')
                                    ->helperText('Nyalakan untuk menampilkan banner di bagian atas situs.')
                                    ->columnSpanFull(),

                                Forms\Components\RichEditor::make('navbar_banner_text')
                                    ->label('Teks Banner')
                                    ->helperText('Gunakan editor untuk format teks dan tambahkan link. Contoh: Bergabung dengan channel WhatsApp untuk update layanan dan diskon terbaru: <a href="https://wa.me/...">Bergabung Sekarang</a>')
                                    ->required()
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'underline',
                                        'strike',
                                        'link',
                                    ])
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('navbar_banner_link_url')
                                    ->label('URL Link Alternatif (Opsional)')
                                    ->url()
                                    ->helperText('Jika diisi, ini akan menjadi tujuan utama banner. Jika kosong, akan mengikuti link dalam teks.')
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make('Section Halaman About')
                            ->icon('heroicon-o-chat-bubble-bottom-center-text')
                            ->schema([
                                Forms\Components\Toggle::make('about_section_enabled')
                                    ->label('Aktifkan Section')
                                    ->helperText('Nyalakan untuk menampilkan section komunitas di halaman About.')
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('about_section_pretitle')
                                    ->label('Pre-title')
                                    ->maxLength(255)
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('about_section_title')
                                    ->label('Judul Section')
                                    ->maxLength(255)
                                    ->required()
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('about_section_description')
                                    ->label('Deskripsi')
                                    ->rows(4)
                                    ->maxLength(1000)
                                    ->required()
                                    ->columnSpanFull(),

                                Forms\Components\Grid::make()
                                    ->schema([
                                        Forms\Components\TextInput::make('about_section_button_text')
                                            ->label('Teks Tombol')
                                            ->maxLength(255)
                                            ->required()
                                            ->columnSpan(1),

                                        Forms\Components\TextInput::make('about_section_button_url')
                                            ->label('URL Tombol')
                                            ->url()
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpan(1),
                                    ])
                                    ->columns(2),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    // Karena hanya satu data, kita tidak butuh table/list view
    // public static function table(Table $table): Table { ... }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    // Di dalam class CommunitySettingResource
    public static function getNavigationUrl(): string
    {
        // Arahkan langsung ke halaman edit tanpa parameter record
        return static::getUrl('index');
        // Atau, jika ingin eksplisit:
        // return '/admin/community-settings'; // Sesuaikan dengan prefix admin Anda
    }

    public static function getPages(): array
    {
        return [
            // Gunakan custom page untuk edit langsung tanpa parameter record
            'index' => Pages\EditCommunitySetting::route('/'),
            // 'create' => Pages\CreateCommunitySetting::route('/create'),
            // 'edit' => Pages\EditCommunitySetting::route('/{record}/edit'),
        ];
    }
}
