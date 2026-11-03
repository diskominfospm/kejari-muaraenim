<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NavigationResource\Pages;
use App\Models\Navigation;
use Filament\Forms\Get;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Mohamedsabil83\FilamentFormsTinyeditor\Components\TinyEditor;

class NavigationResource extends Resource
{
    protected static ?string $model = Navigation::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationGroup = 'Navigasi';

    protected static ?string $navigationLabel = 'Menu';

    public static function getEloquentQuery(): Builder
    {
        return static::getModel()::query()->whereNull('parent_id');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Card::make()->schema([
                Select::make('status_menu')
                    ->options([
                        'Tidak Ada' => 'Tidak Ada Sub Menu',
                        'Ada' => 'Ada Sub Menu',
                    ])
                    ->default('Tidak Ada')
                    ->disablePlaceholderSelection()
                    ->reactive(),

                Select::make('parent_id')
                    ->relationship('parent', 'nama_menu')
                    ->label('Sub Menu')
                    ->hidden(fn(Get $get) => $get('status_menu') === 'Tidak Ada'),

                TextInput::make('nama_menu')
                    ->placeholder('Contoh : Profil')
                    ->reactive()
                    ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug($state)))
                    ->required()
                    ->maxLength(100),

                TextInput::make('slug')->disabled(),

                TinyEditor::make('description')
                    ->label('Isi Konten')
                    ->placeholder('Kosongkan Jika Menu Memiliki Sub Menu')
                    ->extraAttributes(['style' => 'min-height: 400px;'])
                    ->live()
                    ->afterStateUpdated(function ($state, $component) {
                        // Tambahkan gaya inline untuk gambar
                        $new_state = preg_replace('/<img(.*?)src="(.*?)"(.*?)>/i', '<img$1src="$2" style="max-width:100%; height:auto;"$3>', $state);
                        $component->state($new_state);
                    })
                    ->dehydrateStateUsing(function ($state) {
                        // Hapus APP_URL dari src gambar hanya jika dimulai dengan APP_URL
                        $state = preg_replace_callback('/src="(.*?)"/', function ($matches) {
                            if (strpos($matches[1], env('APP_URL') . '/storage/') === 0) {
                                return 'src="' . str_replace(env('APP_URL') . '/storage/', '/storage/', $matches[1]) . '"';
                            }
                            return 'src="' . $matches[1] . '"';
                        }, $state);

                        // Simpan lebih banyak tag HTML
                        return strip_tags($state, '<p><br><b><strong><i><u><em><a><ul><ol><li><h1><h2><h3><h4><h5><h6><img><div><span><table><tr><td><th><thead><tbody><tfoot>');
                    })
                    ->afterStateHydrated(function ($state, $component) {
                        // Tambahkan APP_URL ke src gambar hanya jika dimulai dengan "/storage/"
                        $new_state = preg_replace_callback('/src="(\/storage\/.*?)"/', function ($matches) {
                            return 'src="' . env('APP_URL') . $matches[1] . '"';
                        }, $state);
                        $component->state($new_state);
                    })

            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_menu')->searchable(),
                TextColumn::make('submenu.nama_menu')->label('Submenu'),
            ])
            ->filters([
                Filter::make('status_menu')
                    ->query(fn(Builder $query) => $query->whereNotNull('status_menu')),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNavigations::route('/'),
            'create' => Pages\CreateNavigation::route('/create'),
            'edit' => Pages\EditNavigation::route('/{record}/edit'),
        ];
    }
}
