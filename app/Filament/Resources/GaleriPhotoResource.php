<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GaleriPhotoResource\Pages;
use App\Models\GaleriPhoto;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;

class GaleriPhotoResource extends Resource
{
    protected static ?string $model = GaleriPhoto::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'galeri-foto';

    protected static ?string $navigationLabel = 'Galeri Foto';

    protected static ?string $navigationGroup = 'Album Galeri';

    protected static ?string $pluralLabel = 'Galeri Foto';

    protected static ?string $label = 'Foto';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationIcon = 'heroicon-o-photograph';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\TextInput::make('album_title')
                            ->label('Nama Album')
                            ->placeholder('Contoh: Pentas Seni 2026')
                            ->helperText('Isi nama album. Jika album belum ada, akan dibuat otomatis.')
                            ->maxLength(255)
                            ->required(),
                        Forms\Components\TextInput::make('sort_order')
                            ->label('Urutan Tampil (Opsional)')
                            ->numeric()
                            ->minValue(0)
                            ->helperText('Dipakai untuk menentukan urutan tampil foto. Nilai kecil muncul lebih dulu.')
                            ->default(0),
                        Forms\Components\FileUpload::make('photo_url')
                            ->label('Foto')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048)
                            ->disk('public')
                            ->directory('galeri-photos')
                            ->required()
                            ->columnSpan('full'),
                        Forms\Components\TextInput::make('caption')
                            ->label('Caption')
                            ->maxLength(255)
                            ->columnSpan('full'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo_url')
                    ->label('Foto')
                    ->rounded()
                    ->getStateUsing(fn (GaleriPhoto $record): ?string => \App\Support\MediaUrl::resolve($record->photo_url)),
                Tables\Columns\TextColumn::make('album.title')
                    ->label('Album')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('caption')
                    ->label('Caption')
                    ->limit(45)
                    ->default('-'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('album_id')
                    ->label('Album')
                    ->relationship('album', 'title'),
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
            'index' => Pages\ListGaleriPhotos::route('/'),
            'create' => Pages\CreateGaleriPhoto::route('/create'),
            'edit' => Pages\EditGaleriPhoto::route('/{record}/edit'),
        ];
    }
}
