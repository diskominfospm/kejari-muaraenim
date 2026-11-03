<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BeritaResource\Pages;
use App\Filament\Resources\BeritaResource\RelationManagers;
use App\Models\Berita;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Mohamedsabil83\FilamentFormsTinyeditor\Components\TinyEditor;

class BeritaResource extends Resource
{
    protected static ?string $model = Berita::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Master Data';

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                //card
                Forms\Components\Card::make()
                    ->schema([

                        //image
                        Forms\Components\FileUpload::make('image')
                            ->label('Berita Image')
                            ->placeholder('Berita Image')
                            ->required(),

                        //title
                        Forms\Components\TextInput::make('title')
                            ->label('Berita Title')
                            ->placeholder('Berita Title')
                            ->required(),

                        DateTimePicker::make('tanggal')->default(now())->required(),


                        Forms\Components\Grid::make(3)->schema([

                            //category
                            Forms\Components\Select::make('category_id')
                                ->label('Category')
                                ->relationship('category', 'name')
                                ->required(),
                        ]),

                        //description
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

                    ])

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->circular(),
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('category.name')->searchable(),
                Tables\Columns\TextColumn::make('description')->html()->limit(50),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBeritas::route('/'),
            'create' => Pages\CreateBerita::route('/create'),
            'edit' => Pages\EditBerita::route('/{record}/edit'),
        ];
    }
}
