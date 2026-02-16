<?php

namespace App\Filament\Resources\GaleriAlbumResource\RelationManagers;

use App\Models\GaleriVideo;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Resources\Table;
use Filament\Tables;

class VideosRelationManager extends RelationManager
{
    protected static string $relationship = 'videos';

    protected static ?string $label = 'Video';

    protected static ?string $pluralLabel = 'Video';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('video_url')
                    ->label('URL Video')
                    ->required()
                    ->url()
                    ->maxLength(500)
                    ->placeholder('https://www.youtube.com/watch?v=... atau https://vimeo.com/...'),
                Forms\Components\TextInput::make('title')
                    ->label('Judul Video')
                    ->maxLength(255)
                    ->placeholder('Opsional: judul/label video'),
                Forms\Components\TextInput::make('sort_order')
                    ->label('Urutan Tampil (Opsional)')
                    ->numeric()
                    ->minValue(0)
                    ->helperText('Dipakai untuk menentukan urutan tampil video. Nilai kecil muncul lebih dulu.')
                    ->default(0),
                Forms\Components\Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->default('-'),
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
                    ->tooltip(fn (GaleriVideo $record): string => $record->video_url),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Tambah Video'),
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
}
