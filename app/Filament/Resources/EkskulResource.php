<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EkskulResource\Pages;
use App\Models\Ekskul;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;

class EkskulResource extends Resource
{
    protected static ?string $model = Ekskul::class;

    protected static ?string $slug = 'ekskul';

    protected static ?string $navigationLabel = 'Ekskul';

    protected static ?string $navigationGroup = 'CMS Website';

    protected static ?string $pluralLabel = 'Ekskul';

    protected static ?string $label = 'Ekskul';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\FileUpload::make('photo_url')
                            ->label('Foto')
                            ->image()
                            ->disk('public')
                            ->directory('ekskul-photos')
                            ->columnSpan('full'),
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Ekskul')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('schedule')
                            ->label('Jadwal')
                            ->maxLength(255),
                        Forms\Components\RichEditor::make('description')
                            ->label('Deskripsi')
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
                Tables\Columns\ImageColumn::make('photo_url')
                    ->label('Foto')
                    ->rounded()
                    ->getStateUsing(fn(Ekskul $record): ?string => \App\Support\MediaUrl::resolve($record->photo_url)),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('schedule')
                    ->label('Jadwal')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktif'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEkskuls::route('/'),
            'create' => Pages\CreateEkskul::route('/create'),
            'edit' => Pages\EditEkskul::route('/{record}/edit'),
        ];
    }
}
