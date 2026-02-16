<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PendaftaranResource\Pages;
use App\Filament\Resources\PendaftaranResource\RelationManagers;
use App\Models\Pendaftaran;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Gate;

class PendaftaranResource extends Resource
{
    protected static ?string $model = Pendaftaran::class;

    protected static ?string $slug = 'pendaftaran';

    protected static ?string $navigationLabel = 'Pendaftaran';

    protected static ?string $navigationGroup = 'CMS Website';

    protected static ?string $pluralLabel = 'Pendaftaran';

    protected static ?string $label = 'Pendaftaran';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-check';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\Section::make('Data Anak')
                            ->schema([
                                Forms\Components\TextInput::make('child_name')
                                    ->label('Nama Anak')
                                    ->disabled()
                                    ->dehydrated(false),
                                Forms\Components\TextInput::make('birth_place')
                                    ->label('Tempat Lahir')
                                    ->disabled()
                                    ->dehydrated(false),
                                Forms\Components\DatePicker::make('birth_date')
                                    ->label('Tanggal Lahir')
                                    ->disabled()
                                    ->dehydrated(false),
                                Forms\Components\TextInput::make('gender')
                                    ->label('Jenis Kelamin')
                                    ->formatStateUsing(fn($state) => $state === 'L' ? 'Laki-laki' : ($state === 'P' ? 'Perempuan' : '-'))
                                    ->disabled()
                                    ->dehydrated(false),
                                Forms\Components\Textarea::make('address')
                                    ->label('Alamat')
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->columnSpan('full'),
                            ])
                            ->columns(2),

                        Forms\Components\Section::make('Data Orang Tua')
                            ->schema([
                                Forms\Components\TextInput::make('orangTua.father_name')
                                    ->label('Nama Ayah')
                                    ->disabled()
                                    ->dehydrated(false),
                                Forms\Components\TextInput::make('orangTua.mother_name')
                                    ->label('Nama Ibu')
                                    ->disabled()
                                    ->dehydrated(false),
                                Forms\Components\TextInput::make('orangTua.phone')
                                    ->label('No. Telepon / WA')
                                    ->disabled()
                                    ->dehydrated(false),
                                Forms\Components\TextInput::make('orangTua.email')
                                    ->label('Email')
                                    ->disabled()
                                    ->dehydrated(false),
                                Forms\Components\Textarea::make('orangTua.address')
                                    ->label('Alamat Orang Tua')
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->columnSpan('full'),
                            ])
                            ->columns(2),

                        Forms\Components\Section::make('Status Pendaftaran')
                            ->schema([
                                Forms\Components\Select::make('status')
                                    ->options([
                                        'pending' => 'Menunggu',
                                        'reviewed' => 'Ditinjau',
                                        'accepted' => 'Diterima',
                                        'rejected' => 'Ditolak',
                                    ])
                                    ->default('pending')
                                    ->required(),
                            ])
                            ->columns(1),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('child_name')
                    ->label('Nama Anak')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('orangTua.father_name')
                    ->label('Nama Ayah')
                    ->searchable(),
                Tables\Columns\TextColumn::make('academic_year')
                    ->label('Tahun Ajaran'),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'primary' => 'reviewed',
                        'success' => 'accepted',
                        'danger' => 'rejected',
                    ])
                    ->formatStateUsing(
                        fn(string $state): string => match ($state) {
                            'pending' => 'Menunggu',
                            'reviewed' => 'Ditinjau',
                            'accepted' => 'Diterima',
                            'rejected' => 'Ditolak',
                            default => ucfirst($state),
                        }
                    ),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Pendaftaran')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Menunggu',
                        'reviewed' => 'Ditinjau',
                        'accepted' => 'Diterima',
                        'rejected' => 'Ditolak',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Ubah Status'),
            ])
            ->bulkActions([
                //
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
            'index' => Pages\ListPendaftarans::route('/'),
            'edit' => Pages\EditPendaftaran::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canViewAny(): bool
    {
        return Gate::allows('ppdb.view');
    }

    public static function canEdit(Model $record): bool
    {
        return Gate::allows('ppdb.update-status');
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }
}
