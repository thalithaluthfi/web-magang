<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages;
use App\Mail\ContactReplyMail;
use App\Models\Contact;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Pesan Masuk';
    protected static ?string $pluralLabel = 'Pesan Masuk';
    protected static ?string $slug = 'contacts';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama')
                    ->disabled(),

                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->disabled(),

                Forms\Components\Textarea::make('message')
                    ->label('Pesan')
                    ->disabled(),

                Forms\Components\Textarea::make('reply')
                    ->label('Balasan Admin')
                    ->rows(5)
                    ->helperText('Tulis balasan dan klik Simpan untuk mengirim ke email user.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),

                // 📧 Kolom Email bisa diklik (buka aplikasi email)
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->formatStateUsing(fn (string $state): string =>
                        "<a href='mailto:{$state}?subject=Balasan%20Pendaftaran&body=Halo%2C%0ASaya%20ingin%20mengirim%20balasan%20terkait%20pendaftaran.'>{$state}</a>"
                    )
                    ->html()
                    ->searchable(),

                Tables\Columns\TextColumn::make('message')
                    ->label('Pesan')
                    ->limit(50),

                Tables\Columns\TextColumn::make('reply')
                    ->label('Balasan')
                    ->limit(50),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dikirim')
                    ->dateTime('d M Y H:i'),
                     Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make(),
             Action::make('Email')
                ->label('Email')
                ->icon('heroicon-o-envelope')
                ->url(fn ($record) => "mailto:{$record->email}?subject=Balasan%20dari%20Admin&body=Halo%20{$record->name},%0A%0ATerima%20kasih%20sudah%20menghubungi%20kami.%0A%0A--%0AAdmin%20PLN")
                ->openUrlInNewTab(),
            ])
            ->actions([
                // 🧾 Edit untuk menulis balasan dan kirim otomatis via Laravel Mail
                Tables\Actions\EditAction::make()
                    ->label('Edit Balasan')
                    ->after(function ($record) {
                        if (!empty($record->reply)) {
                            Mail::to($record->email)->send(new ContactReplyMail($record->reply));
                        }
                    }),

                // 🚀 Tombol kirim balasan langsung dari tabel (tanpa masuk edit)
                Tables\Actions\Action::make('Kirim Balasan')
                    ->button()
                    ->color('warning')
                    ->icon('heroicon-o-paper-airplane')
                    ->form([
                        Forms\Components\Textarea::make('message')
                            ->label('Pesan Balasan')
                            ->required(),
                    ])
                    ->action(function (array $data, $record) {
                        // Kirim email ke user
                        Mail::to($record->email)
                            ->send(new ContactReplyMail($data['message']));

                        // Simpan ke database
                        $record->update([
                            'reply' => $data['message'],
                            'status' => 'Diterima', // opsional
                        ]);

                        // Notifikasi sukses
                        \Filament\Notifications\Notification::make()
                            ->title('Email berhasil dikirim!')
                            ->success()
                            ->send();
                    }),

                // ✉️ Tambahan tombol "Kirim Email Manual" (buka aplikasi email default)
                Tables\Actions\Action::make('Kirim Email Manual')
                    ->icon('heroicon-o-envelope')
                    ->color('success')
                    ->url(fn ($record) =>
                        "mailto:{$record->email}?subject=Balasan%20Pendaftaran&body=Halo%20{$record->name},%0ASilakan%20balas%20email%20ini%20untuk%20melanjutkan%20proses%20pendaftaran."
                    )
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContacts::route('/'),
            'create' => Pages\CreateContact::route('/create'),
            'edit' => Pages\EditContact::route('/{record}/edit'),
        ];
    }
}
