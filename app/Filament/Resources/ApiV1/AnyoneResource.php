<?php

namespace App\Filament\Resources\ApiV1;

use App\Filament\Resources\ApiV1\AnyoneResource\Pages;
use App\Filament\Resources\ApiV1\AnyoneResource\RelationManagers;
use App\Models\Anyone;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AnyoneResource extends Resource
{
    protected static ?string $model = Anyone::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Pengguna Elite/Premium';

    protected static ?string $modelLabel = 'Pengguna';

    protected static ?string $pluralModelLabel = 'Pengguna Elite/Premium';

    // protected static ?string $navigationGroup = 'API V1';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Forms\Components\TextInput::make('phone')
                    ->label('Nomor Telepon')
                    ->tel()
                    ->maxLength(20)
                    ->nullable(),

                Forms\Components\TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->required(fn(string $context): bool => $context === 'create')
                    ->dehydrated(fn($state) => filled($state))
                    ->minLength(8),

                Forms\Components\Select::make('role')
                    ->label('Role')
                    ->options([
                        'elite' => 'Elite',
                        'premium' => 'Premium',
                        'none' => 'Tidak ada',
                    ])
                    ->required()
                    ->default('elite'),

                Forms\Components\Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),

                Forms\Components\Select::make('subscription_plan')
                    ->label('Paket Langganan')
                    ->options(function () {
                        return \App\Models\SubscriptionPlan::where('is_active', true)
                            ->pluck('name', 'name')
                            ->toArray();
                    })
                    ->nullable()
                    ->placeholder('Pilih paket langganan'),

                Forms\Components\Select::make('subscription_status')
                    ->label('Status Langganan')
                    ->options([
                        'active' => 'Aktif',
                        'pending' => 'Menunggu',
                        'expired' => 'Berakhir',
                        'cancelled' => 'Dibatalkan',
                        'suspended' => 'Ditangguhkan',
                    ])
                    ->default('pending')
                    ->required(),

                Forms\Components\DateTimePicker::make('subscription_expires_at')
                    ->label('Masa Berakhir Langganan')
                    ->nullable()
                    ->helperText('Kosongkan untuk langganan unlimited'),

                Forms\Components\DateTimePicker::make('subscription_activated_at')
                    ->label('Tanggal Aktivasi Langganan')
                    ->nullable(),

                Forms\Components\Select::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options([
                        'pending' => 'Menunggu',
                        'paid' => 'Lunas',
                        'failed' => 'Gagal',
                        'cancelled' => 'Dibatalkan',
                        'refunded' => 'Dikembalikan',
                    ])
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Telepon')
                    ->searchable() // Izinkan pencarian berdasarkan nomor telepon
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('role')
                    ->label('Role')
                    ->badge() // Tampilkan sebagai badge
                    ->color(fn(string $state): string => match ($state) {
                        'admin' => 'success',
                        'elite' => 'warning',
                        'premium' => 'info',
                        'none' => 'danger',
                        default => 'secondary',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('subscription_plan')
                    ->label('Paket Langganan')
                    // Menangani berbagai kemungkinan data null/empty
                    ->formatStateUsing(
                        fn($record): string =>
                        filled($record->subscriptionPlan->name ?? null)
                            ? $record->subscriptionPlan->name
                            : (filled($record->subscription_plan ?? null)
                                ? $record->subscription_plan
                                : 'Tidak Ada')
                    )
                    ->badge() // Tampilkan sebagai badge
                    ->color(fn(string $state): string => match ($state) {
                        'elite', 'Elite' => 'warning',
                        'premium', 'Premium' => 'info',
                        // Tambahkan warna untuk paket lain jika ada
                        'Tidak Ada' => 'gray', // Warna khusus untuk 'Tidak Ada'
                        default => 'gray', // Warna default untuk paket lain yang tidak dikenali
                    })
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false), // Pastikan terlihat secara default
                // --- AKHIR PERUBAHAN 4 ---

                // --- PERUBAHAN 5: Kolom Subscription Expires At dengan Badge dan Hitungan Mundur ---
                Tables\Columns\TextColumn::make('subscription_expires_at')
                    ->label('Masa Berakhir')
                    // Menangani jika subscription_expires_at null
                    ->formatStateUsing(
                        fn($record): string =>
                        $record->subscription_expires_at
                            ? $record->subscription_expires_at->format('d M Y')
                            : 'Tidak Ada'
                    )
                    // Hanya tampilkan deskripsi hitungan mundur jika ada tanggal
                    ->description(
                        fn($record) =>
                        $record->subscription_expires_at
                            ? static::getDaysUntilExpiryDescription($record)
                            : null
                    )
                    ->badge() // Tampilkan seluruh kolom sebagai badge
                    // Tentukan warna badge
                    ->color(
                        fn($record, $state): string =>
                        $state === 'Tidak Ada'
                            ? 'gray' // Warna abu-abu jika tidak ada tanggal
                            : static::getExpiryBadgeColor($record) // Warna berdasarkan kedaluwarsa jika ada tanggal
                    )
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false), // Pastikan terlihat secara default
                // --- AKHIR PERUBAHAN 5 ---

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
                // ... kolom-kolom lainnya ...
            ])
            ->filters([])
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

    // --- TAMBAHKAN method ini untuk membantu perhitungan dan styling ---
    /**
     * Mendapatkan warna badge berdasarkan tanggal kedaluwarsa.
     *
     * @param \App\Models\Anyone $record
     * @return string
     */
    public static function getExpiryBadgeColor($record): string
    {
        $expiresAt = $record->subscription_expires_at;

        if (!$expiresAt) {
            return 'gray'; // Tidak ada tanggal kadaluarsa
        }

        $expiresAt = Carbon::instance($expiresAt); // Pastikan Carbon instance
        $now = Carbon::now();
        $daysLeft = $expiresAt->startOfDay()->diffInDays($now->startOfDay(), false); // false = bisa negatif

        if ($daysLeft < 0) {
            return 'danger'; // Sudah kedaluwarsa
        } elseif ($daysLeft == 0) {
            return 'warning'; // Berakhir hari ini
        } elseif ($daysLeft <= 7) {
            return 'warning'; // Hampir kedaluwarsa (<= 7 hari)
        } else {
            return 'success'; // Masih lama
        }
    }

    /**
     * Mendapatkan deskripsi teks hitungan mundur.
     *
     * @param \App\Models\Anyone $record
     * @return string|null
     */
    public static function getDaysUntilExpiryDescription($record): ?string
    {
        $expiresAt = $record->subscription_expires_at;

        if (!$expiresAt) {
            return 'Tidak ada tanggal kadaluarsa'; // Atau kembalikan null untuk tidak menampilkan deskripsi
        }

        $expiresAt = Carbon::instance($expiresAt);
        $now = Carbon::now();
        $daysLeft = $expiresAt->startOfDay()->diffInDays($now->startOfDay(), false); // false = bisa negatif

        if ($daysLeft < 0) {
            // Hitung berapa hari yang lalu
            $daysAgo = abs($daysLeft);
            return $daysAgo . ' hari yang lalu';
        } elseif ($daysLeft == 0) {
            return 'Berakhir hari ini';
        } else {
            // Format jam jika hari ini, atau hari jika besok/selanjutnya
            if ($daysLeft == 1) {
                // Opsional: Tampilkan "Besok" atau jam kadaluarsa
                // return 'Besok';
                // Atau tampilkan jam kadaluarsa
                // return 'Pukul ' . $expiresAt->format('H:i');
            }
            return $daysLeft . ' hari lagi';
        }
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
            'index' => Pages\ListAnyones::route('/'),
            'create' => Pages\CreateAnyone::route('/create'),
            'edit' => Pages\EditAnyone::route('/{record}/edit'),
        ];
    }
}
