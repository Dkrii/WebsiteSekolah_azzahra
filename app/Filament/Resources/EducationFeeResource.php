<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EducationFeeResource\Pages;
use App\Models\EducationFee;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;

class EducationFeeResource extends Resource
{
    protected static ?string $model = EducationFee::class;

    protected static ?string $slug = 'biaya-pendidikan';

    protected static ?string $navigationLabel = 'Biaya & Gelombang SPMB';

    protected static ?string $navigationGroup = 'CMS Website';

    protected static ?string $pluralLabel = 'Biaya & Gelombang SPMB';

    protected static ?string $label = 'Biaya & Gelombang SPMB';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\TextInput::make('academic_year')
                            ->label('Tahun Ajaran')
                            ->placeholder('Contoh: YYYY/YYYY')
                            ->required()
                            ->maxLength(30),

                        Forms\Components\TextInput::make('sort_order')
                            ->label('Gelombang Ke')
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->helperText('Contoh: isi 1 untuk Gelombang 1, isi 2 untuk Gelombang 2.')
                            ->required(),

                        Forms\Components\Select::make('start_month')
                            ->label('Bulan Mulai')
                            ->options(static::monthOptions())
                            ->required(),

                        Forms\Components\TextInput::make('start_year')
                            ->label('Tahun Mulai')
                            ->numeric()
                            ->minValue(2000)
                            ->maxValue(2100)
                            ->required(),

                        Forms\Components\Select::make('end_month')
                            ->label('Bulan Selesai')
                            ->options(static::monthOptions())
                            ->required(),

                        Forms\Components\TextInput::make('end_year')
                            ->label('Tahun Selesai')
                            ->numeric()
                            ->minValue(2000)
                            ->maxValue(2100)
                            ->required(),

                        Forms\Components\Placeholder::make('range_preview')
                            ->label('Preview Periode (Publik)')
                            ->content(fn (callable $get): string => static::formatPeriodPreview($get))
                            ->columnSpan('full'),

                        Forms\Components\TextInput::make('registration_fee')
                            ->label('Uang Pendaftaran')
                            ->numeric()
                            ->minValue(0)
                            ->required()
                            ->default(0)
                            ->prefix('Rp'),

                        Forms\Components\TextInput::make('entrance_fee')
                            ->label('Uang Pangkal')
                            ->numeric()
                            ->minValue(0)
                            ->required()
                            ->default(0)
                            ->prefix('Rp'),

                        Forms\Components\TextInput::make('monthly_fee')
                            ->label('SPP Bulanan')
                            ->numeric()
                            ->minValue(0)
                            ->required()
                            ->default(0)
                            ->prefix('Rp'),

                        Forms\Components\TextInput::make('discount_note')
                            ->label('Catatan Gelombang')
                            ->placeholder('Contoh: Diskon 10% untuk pendaftaran Gelombang 1')
                            ->maxLength(255)
                            ->columnSpan('full'),

                        Forms\Components\TextInput::make('installment_note')
                            ->label('Catatan Tambahan')
                            ->default('*Biaya dapat dicicil sesuai ketentuan sekolah')
                            ->maxLength(255)
                            ->columnSpan('full'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Tampilkan Gelombang Ini')
                            ->default(true)
                            ->helperText('Anda bisa mengaktifkan lebih dari satu gelombang sekaligus.')
                            ->columnSpan('full'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Gelombang')
                    ->formatStateUsing(fn ($state): string => 'Gelombang ' . ((int) $state > 0 ? (int) $state : 1))
                    ->sortable(),

                Tables\Columns\TextColumn::make('academic_year')
                    ->label('Tahun Ajaran')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('period_label')
                    ->label('Periode')
                    ->getStateUsing(fn (EducationFee $record): string => static::formatPeriodLabel(
                        $record->start_month,
                        $record->start_year,
                        $record->end_month,
                        $record->end_year
                    )),

                Tables\Columns\TextColumn::make('registration_fee')
                    ->label('Uang Pendaftaran')
                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format((int) $state, 0, ',', '.'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('entrance_fee')
                    ->label('Uang Pangkal')
                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format((int) $state, 0, ',', '.'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('monthly_fee')
                    ->label('SPP Bulanan')
                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format((int) $state, 0, ',', '.'))
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Ubah'),
                Tables\Actions\DeleteAction::make()->label('Hapus'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('Hapus Terpilih'),
            ]);
    }

    private static function monthOptions(): array
    {
        return [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];
    }

    private static function formatPeriodLabel(?int $startMonth, ?int $startYear, ?int $endMonth, ?int $endYear): string
    {
        $months = static::monthOptions();
        $startLabel = isset($months[(int) $startMonth]) ? $months[(int) $startMonth] : null;
        $endLabel = isset($months[(int) $endMonth]) ? $months[(int) $endMonth] : null;

        if ($startLabel && $endLabel && $startYear && $endYear) {
            if ((int) $startYear === (int) $endYear) {
                return "{$startLabel} - {$endLabel} {$endYear}";
            }

            return "{$startLabel} {$startYear} - {$endLabel} {$endYear}";
        }

        if ($startLabel && $startYear) {
            return "Mulai {$startLabel} {$startYear}";
        }

        if ($endLabel && $endYear) {
            return "Sampai {$endLabel} {$endYear}";
        }

        return '-';
    }

    private static function formatPeriodPreview(callable $get): string
    {
        return static::formatPeriodLabel(
            $get('start_month'),
            $get('start_year'),
            $get('end_month'),
            $get('end_year')
        );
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
            'index' => Pages\ListEducationFees::route('/'),
            'create' => Pages\CreateEducationFee::route('/create'),
            'edit' => Pages\EditEducationFee::route('/{record}/edit'),
        ];
    }
}
