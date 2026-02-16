<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GaleriAlbumResource\Pages;
use App\Models\GaleriAlbum;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;

class GaleriAlbumResource extends Resource
{
    protected static ?string $model = GaleriAlbum::class;

    protected static ?string $slug = 'album-galeri';

    protected static ?string $navigationLabel = 'Album Galeri';

    protected static ?string $navigationGroup = 'Album Galeri';

    protected static ?string $pluralLabel = 'Album Galeri';

    protected static ?string $label = 'Album Galeri';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationIcon = 'heroicon-o-photograph';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Album')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->reactive()
                            ->afterStateUpdated(fn($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
                        Forms\Components\TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'Pentas Seni' => 'Pentas Seni',
                                'Kegiatan Kelas' => 'Kegiatan Kelas',
                                'Outing' => 'Outing',
                                'Lomba' => 'Lomba',
                                'Wisuda' => 'Wisuda',
                                'Lainnya' => 'Lainnya',
                            ]),
                        Forms\Components\DatePicker::make('event_date')
                            ->label('Tanggal Kegiatan'),
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->columnSpan('full'),
                        Forms\Components\FileUpload::make('cover_url')
                            ->label('Sampul Album')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048)
                            ->disk('public')
                            ->directory('galeri-covers')
                            ->helperText('Gambar utama album yang tampil di halaman publik.')
                            ->columnSpan('full'),
                        Forms\Components\FileUpload::make('photo_files')
                            ->label('Foto Album (Bisa Banyak Sekaligus)')
                            ->image()
                            ->multiple()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048)
                            ->disk('public')
                            ->directory('galeri-photos')
                            ->helperText('Pilih beberapa foto sekaligus untuk langsung masuk ke album ini.')
                            ->columnSpan('full'),
                        Forms\Components\Repeater::make('photo_entries')
                            ->label('Kelola Foto Album')
                            ->schema([
                                Forms\Components\Hidden::make('id'),
                                Forms\Components\FileUpload::make('photo_url')
                                    ->label('Foto')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(2048)
                                    ->disk('public')
                                    ->directory('galeri-photos')
                                    ->required(),
                                Forms\Components\TextInput::make('caption')
                                    ->label('Caption')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('sort_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0),
                            ])
                            ->defaultItems(0)
                            ->createItemButtonLabel('Tambah Baris Foto')
                            ->columns(2)
                            ->columnSpan('full'),
                        Forms\Components\Repeater::make('video_entries')
                            ->label('Video Album (Opsional)')
                            ->schema([
                                Forms\Components\Hidden::make('id'),
                                Forms\Components\TextInput::make('video_url')
                                    ->label('URL Video')
                                    ->url()
                                    ->required()
                                    ->maxLength(500)
                                    ->placeholder('https://www.youtube.com/watch?v=...'),
                                Forms\Components\TextInput::make('title')
                                    ->label('Judul Video')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('sort_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0),
                                Forms\Components\Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->default(true),
                            ])
                            ->defaultItems(0)
                            ->createItemButtonLabel('Tambah Video')
                            ->columns(2)
                            ->columnSpan('full'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_url')
                    ->label('Sampul')
                    ->getStateUsing(fn(GaleriAlbum $record): ?string => \App\Support\MediaUrl::resolve($record->cover_url)),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Album')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('category')
                    ->label('Kategori'),
                Tables\Columns\TextColumn::make('event_date')
                    ->label('Tanggal Kegiatan')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('photos_count')
                    ->counts('photos')
                    ->label('Jumlah Foto'),
                Tables\Columns\TextColumn::make('videos_count')
                    ->counts('videos')
                    ->label('Jumlah Video'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'Pentas Seni' => 'Pentas Seni',
                        'Kegiatan Kelas' => 'Kegiatan Kelas',
                        'Outing' => 'Outing',
                        'Lomba' => 'Lomba',
                        'Wisuda' => 'Wisuda',
                        'Lainnya' => 'Lainnya',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Ubah'),
                Tables\Actions\DeleteAction::make()->label('Hapus'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('Hapus Terpilih'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGaleriAlbums::route('/'),
            'create' => Pages\CreateGaleriAlbum::route('/create'),
            'edit' => Pages\EditGaleriAlbum::route('/{record}/edit'),
        ];
    }
}
