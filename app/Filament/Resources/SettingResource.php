<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Models\Setting;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Get;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Pengaturan Umum';
    protected static ?string $title = 'Pengaturan Umum';
    protected static ?string $slug = 'settings';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Section::make('Informasi Pengaturan')
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Pengaturan')
                        ->required()
                        ->placeholder('Misalnya: footer_settings, site_settings, dll.')
                        ->helperText('Nama unik untuk mengidentifikasi pengaturan ini.')
                        ->disabledOn('edit'),

                    Repeater::make('value')
                        ->label('Pengaturan')
                        ->schema([
                            Select::make('key')
                                ->label('Jenis Informasi')
                                ->options([
                                    'address' => 'Alamat',
                                    'phone' => 'Nomor Telepon',
                                    'email' => 'Email',
                                    'facebook' => 'Facebook',
                                    'instagram' => 'Instagram',
                                    'twitter' => 'Twitter',
                                    'tiktok' => 'Tiktok',
                                ])
                                ->searchable()
                                ->required()
                                ->reactive(),

                            // TextInput untuk informasi umum (Non-Sosmed)
                            TextInput::make('value')
                                ->label('Isi Informasi')
                                ->required()
                                ->placeholder('Masukkan detail sesuai jenis informasi')
                                ->hidden(fn(Get $get) => in_array($get('key'), ['facebook', 'instagram', 'twitter', 'tiktok'])),

                            // TextInput untuk URL (Hanya jika Sosmed)
                            TextInput::make('value')
                                ->label('URL')
                                ->placeholder('Masukkan URL media sosial')
                                ->visible(fn(Get $get) => in_array($get('key'), ['facebook', 'instagram', 'twitter', 'tiktok']))
                            // ->required(fn(Get $get) => in_array($get('key'), ['facebook', 'instagram', 'twitter', 'tiktok'])),
                        ])
                        ->columnSpanFull()
                        ->collapsible()
                        ->grid(2),


                ]),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Pengaturan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('value')
                    ->label('Pengaturan')
                    ->formatStateUsing(
                        function ($state) {
                            $decoded = json_decode($state, true);

                            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                                return $state; // Jika bukan JSON, tampilkan langsung
                            }

                            return collect($decoded)
                                ->map(
                                    fn($item) => isset($item['key'], $item['value'])
                                        ? "<strong>{$item['key']}:</strong> {$item['value']}"
                                        : json_encode($item)
                                )
                                ->implode('<br>');
                        }
                    )
                    ->html()

            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading('Hapus Pengaturan')
                    ->modalDescription('Apakah Anda yakin ingin menghapus pengaturan ini?'),
            ])
            ->defaultSort('name', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
