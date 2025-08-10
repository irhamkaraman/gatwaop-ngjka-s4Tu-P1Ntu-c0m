<?php

namespace App\Filament\Resources\CommunitySettingResource\Pages;

use App\Filament\Resources\CommunitySettingResource;
use App\Models\CommunitySetting;
use Filament\Actions;
use Filament\Resources\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\InteractsWithFormActions;

class EditCommunitySetting extends Page
{
    use InteractsWithForms;
    use InteractsWithFormActions;
    protected static string $resource = CommunitySettingResource::class;

    protected static string $view = 'filament.resources.community-setting-resource.pages.edit-community-setting';

    public ?array $data = [];

    public function mount(): void
    {
        $setting = CommunitySetting::first() ?? CommunitySetting::create(CommunitySetting::getDefaultAttributes());
        $this->form->fill($setting->attributesToArray());
    }

    public function form(Form $form): Form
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
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        
        CommunitySetting::updateOrCreate([], $data);

        Notification::make()
            ->title('Pengaturan berhasil disimpan')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Actions\Action::make('save')
                ->label('Simpan')
                ->action('save')
                ->color('primary'),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            
        ];
    }
}
