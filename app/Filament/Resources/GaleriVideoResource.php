<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GaleriVideoResource\Pages;
use App\Models\GaleriVideo;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;

class GaleriVideoResource extends Resource
{
    protected static ?string $model = GaleriVideo::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'galeri-video';

    protected static ?string $navigationLabel = 'Galeri Video';

    protected static ?string $navigationGroup = 'Album Galeri';

    protected static ?string $pluralLabel = 'Galeri Video';

    protected static ?string $label = 'Video';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationIcon = 'heroicon-o-video-camera';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\Select::make('album_id')
                            ->label('Album')
                            ->relationship('album', 'title', fn ($query) => $query
                                ->whereHas('photos')
                                ->orderBy('title'))
                            ->searchable()
                            ->preload()
                            ->helperText('Daftar album diambil dari album yang sudah dipakai di Galeri Foto.')
                            ->required(),
                        Forms\Components\TextInput::make('sort_order')
                            ->label('Urutan Tampil (Opsional)')
                            ->numeric()
                            ->minValue(0)
                            ->helperText('Dipakai untuk menentukan urutan tampil video. Nilai kecil muncul lebih dulu.')
                            ->default(0),
                        Forms\Components\TextInput::make('video_url')
                            ->label('URL Video')
                            ->required()
                            ->url()
                            ->maxLength(500)
                            ->placeholder('https://www.youtube.com/watch?v=...')
                            ->columnSpan('full'),
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Video')
                            ->maxLength(255)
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
                Tables\Columns\TextColumn::make('album.title')
                    ->label('Album')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->default('-')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('platform')
                    ->label('Platform')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->colors([
                        'danger' => 'youtube',
                        'info' => 'vimeo',
                        'warning' => 'tiktok',
                        'secondary' => 'lainnya',
                    ]),
                Tables\Columns\TextColumn::make('video_url')
                    ->label('URL')
                    ->limit(45)
                    ->url(fn (GaleriVideo $record): string => $record->video_url)
                    ->openUrlInNewTab(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('album_id')
                    ->label('Album')
                    ->relationship('album', 'title'),
                Tables\Filters\SelectFilter::make('is_active')
                    ->label('Status')
                    ->options([
                        1 => 'Aktif',
                        0 => 'Nonaktif',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('open_url')
                    ->label('Buka')
                    ->icon('heroicon-o-external-link')
                    ->url(fn (GaleriVideo $record): string => $record->video_url)
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListGaleriVideos::route('/'),
            'create' => Pages\CreateGaleriVideo::route('/create'),
            'edit' => Pages\EditGaleriVideo::route('/{record}/edit'),
        ];
    }
}
