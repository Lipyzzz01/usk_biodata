<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Filament\Resources\StudentResource\RelationManagers;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
return $form
        ->schema([
            TextInput::make('nama_lengkap')->required(),
            TextInput::make('nis')->unique(ignoreRecord: true)->required(),
            TextInput::make('nisn')->unique(ignoreRecord: true)->required(),
            TextInput::make('tempat_lahir')->required(),
            DatePicker::make('tanggal_lahir')->required(),
            TextInput::make('no_telp')->tel()->required(),
            Textarea::make('alamat')->columnSpanFull()->required(),
            FileUpload::make('foto')
                ->image()
                ->directory('siswa-photos')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                ->circular() // Membuat foto jadi bulat
                ->disk('public'), // Mengambil dari disk public
            TextColumn::make('nama_lengkap')->searchable()->sortable(),
            TextColumn::make('nis')->searchable(),
            TextColumn::make('no_telp'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                // TAMBAHKAN ACTION CETAK PDF DI SINI
            Action::make('pdf')
                ->label('Cetak PDF')
                ->color('success')
                ->icon('heroicon-o-printer')
                ->action(function ($record) {
                    $pdf = Pdf::loadView('siswa.pdf', ['student' => $record]);

                    // Kita gunakan stream agar PDF langsung terbuka di tab baru
                    return response()->streamDownload(function () use ($pdf) {
                        echo $pdf->stream();
                    }, "Biodata_{$record->nis}.pdf");
                }),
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
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
        ];
    }
}
