<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MagangResource\Pages;
use App\Filament\Resources\MagangResource\RelationManagers;
use App\Models\Magang;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Mail;
use Filament\Notifications\Notification;

class MagangResource extends Resource
{
    protected static ?string $model = Magang::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    
    protected static ?string $navigationLabel = 'Pendaftaran Magang';
    
    protected static ?string $modelLabel = 'Pendaftaran Magang';
    
    protected static ?string $pluralModelLabel = 'Pendaftaran Magang';
    
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Pribadi')
                    ->schema([
                        Forms\Components\TextInput::make('nama')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama Lengkap'),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->label('Email'),
                        Forms\Components\TextInput::make('telepon')
                            ->maxLength(20)
                            ->label('Nomor Telepon')
                            ->placeholder('08xxxxxxxxxx'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Data Akademik')
                    ->schema([
                        Forms\Components\TextInput::make('kampus')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama Kampus'),
                        Forms\Components\TextInput::make('jurusan')
                            ->required()
                            ->maxLength(255)
                            ->label('Jurusan/Program Studi'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Dokumen & Status')
                    ->schema([
                        Forms\Components\FileUpload::make('surat_path')
                            ->label('Surat Pengantar')
                            ->directory('surat')
                            ->disk('public')
                            ->required(false)
                            ->preserveFilenames()
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(2048)
                            ->helperText('Upload file PDF maksimal 2MB')
                            ->downloadable()
                            ->openable(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'diterima' => 'Diterima',
                                'ditolak' => 'Ditolak',
                            ])
                            ->default('pending')
                            ->required()
                            ->label('Status Pendaftaran'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Lengkap'),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->label('Email')
                    ->formatStateUsing(function (string $state, $record): string {
                        $nama = $record->nama ?? 'Pendaftar';
                        $subject = 'Balasan Pendaftaran Magang';
                        $body = "Halo {$nama},\n\nTerima kasih atas pendaftaran magang Anda. Kami akan menghubungi Anda untuk informasi selanjutnya.\n\nHormat kami,\nPegawai Kominfo";
                        
                        // Buat mailto link dengan encoding yang benar
                        $mailtoLink = "mailto:{$state}?subject=" . urlencode($subject) . "&body=" . urlencode($body);
                        
                        return "<a href='{$mailtoLink}' style='color: #3b82f6; text-decoration: underline; font-weight: 500;' onclick='window.location.href=\"{$mailtoLink}\"; return false;'>{$state}</a>";
                    })
                    ->html()
                    ->tooltip('Klik untuk buka aplikasi email'),
                Tables\Columns\TextColumn::make('telepon')
                    ->label('Telepon')
                    ->placeholder('Tidak ada')
                    ->formatStateUsing(function (?string $state): string {
                        if (!$state) {
                            return 'Tidak ada';
                        }
                        
                        // Format nomor telepon untuk WhatsApp
                        $cleanNumber = preg_replace('/[^0-9]/', '', $state);
                        if (strpos($cleanNumber, '0') === 0) {
                            $cleanNumber = '62' . substr($cleanNumber, 1);
                        }
                        
                        return "<a href='https://wa.me/{$cleanNumber}?text=Halo%2C%20saya%20Pegawai%20Kominfo.%20Terima%20kasih%20atas%20pendaftaran%20magang%20Anda.' style='color: #25D366; text-decoration: underline; font-weight: 500;' target='_blank'>{$state}</a>";
                    })
                    ->html()
                    ->copyable()
                    ->tooltip('Klik untuk buka WhatsApp'),
                Tables\Columns\TextColumn::make('kampus')
                    ->searchable()
                    ->sortable()
                    ->label('Kampus'),
                Tables\Columns\TextColumn::make('jurusan')
                    ->searchable()
                    ->sortable()
                    ->label('Jurusan'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'diterima' => 'success',
                        'ditolak' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'diterima' => 'Diterima',
                        'ditolak' => 'Ditolak',
                    })
                    ->label('Status'),
                Tables\Columns\TextColumn::make('surat_path')
                    ->label('Surat')
                    ->formatStateUsing(function (?string $state): string {
                        if (!$state) {
                            return '❌ Tidak ada';
                        }
                        return '✅ Ada';
                    })
                    ->url(fn ($record): ?string => $record->surat_path ? asset('storage/' . $record->surat_path) : null)
                    ->openUrlInNewTab()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->label('Tanggal Daftar'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'diterima' => 'Diterima',
                        'ditolak' => 'Ditolak',
                    ])
                    ->label('Status'),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->label('Tanggal Pendaftaran'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('whatsapp')
                    ->label('💬 WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->button()
                    ->action(function ($record) {
                        if (!$record->telepon) {
                            \Filament\Notifications\Notification::make()
                                ->title('Nomor telepon tidak tersedia')
                                ->body('Pendaftar ini tidak memiliki nomor telepon')
                                ->warning()
                                ->send();
                            return;
                        }
                        
                        $nama = $record->nama;
                        $telepon = $record->telepon;
                        
                        // Format nomor telepon untuk WhatsApp
                        $cleanNumber = preg_replace('/[^0-9]/', '', $telepon);
                        if (strpos($cleanNumber, '0') === 0) {
                            $cleanNumber = '62' . substr($cleanNumber, 1);
                        }
                        
                        // Template pesan WhatsApp
                        $message = "Halo {$nama}, saya Pegawai Kominfo. Terima kasih atas pendaftaran magang Anda. Kami akan menghubungi Anda untuk informasi selanjutnya.";
                        $whatsappUrl = "https://wa.me/{$cleanNumber}?text=" . urlencode($message);
                        
                        // Redirect ke WhatsApp
                        return redirect($whatsappUrl);
                    })
                    ->tooltip('Kirim pesan WhatsApp')
                    ->visible(fn ($record) => !empty($record->telepon)),
                Tables\Actions\Action::make('kirimEmail')
                    ->label('Kirim Balasan')
                    ->form([
                        Forms\Components\Select::make('status')
                            ->options([
                                'diterima' => 'Diterima',
                                'ditolak' => 'Ditolak',
                            ])
                            ->required()
                            ->label('Status Balasan'),
                        Forms\Components\TextInput::make('admin_name')
                            ->label('Nama Admin')
                            ->default('Pegawai Kominfo')
                            ->required()
                            ->helperText('Nama yang akan muncul di email'),
                        Forms\Components\Textarea::make('pesan')
                            ->label('Pesan Tambahan (Opsional)')
                            ->rows(4)
                            ->placeholder('Tulis pesan khusus untuk pendaftar...')
                            ->helperText('Pesan ini akan ditambahkan ke email balasan'),
                        Forms\Components\Toggle::make('use_queue')
                            ->label('Kirim via Queue (Rekomendasi)')
                            ->default(true)
                            ->helperText('Menggunakan queue untuk performa yang lebih baik'),
                    ])
                    ->action(function ($record, $data) {
                        try {
                            // Validasi email
                            if (!filter_var($record->email, FILTER_VALIDATE_EMAIL)) {
                                throw new \Exception('Email tidak valid: ' . $record->email);
                            }
                            
                            // Update status terlebih dahulu
                            $record->update(['status' => $data['status']]);
                            
                            if ($data['use_queue'] ?? true) {
                                // Kirim via queue (asynchronous)
                                \App\Jobs\SendBalasanEmailJob::dispatch(
                                    $record, 
                                    $data['status'], 
                                    $data['pesan'] ?? '', 
                                    $data['admin_name'] ?? 'Pegawai Kominfo'
                                );
                                
                                Notification::make()
                                    ->title('Email balasan sedang diproses!')
                                    ->body("Email akan dikirim ke {$record->email} dalam beberapa detik. Pastikan queue worker berjalan.")
                                    ->success()
                                    ->send();
                            } else {
                                // Kirim langsung (synchronous)
                                Mail::to($record->email)->send(
                                    new \App\Mail\BalasanMagangMail(
                                        $record, 
                                        $data['status'], 
                                        $data['pesan'] ?? '', 
                                        $data['admin_name'] ?? 'Pegawai Kominfo'
                                    )
                                );
                                
                                Notification::make()
                                    ->title('Email balasan berhasil dikirim!')
                                    ->body("Email telah dikirim ke {$record->email}")
                                    ->success()
                                    ->send();
                            }
                                
                        } catch (\Exception $e) {
                            // Log error untuk debugging
                            \Log::error('Email sending failed: ' . $e->getMessage());
                            
                            // Cek jenis error untuk notifikasi yang lebih spesifik
                            $errorMessage = $e->getMessage();
                            $isSmtpError = str_contains($errorMessage, 'SMTP') || str_contains($errorMessage, 'smtp');
                            $isAuthError = str_contains($errorMessage, 'authentication') || str_contains($errorMessage, 'password');
                            $isConnectionError = str_contains($errorMessage, 'connection') || str_contains($errorMessage, 'timeout');
                            
                            if ($isAuthError) {
                                Notification::make()
                                    ->title('Error Konfigurasi Email!')
                                    ->body('Gagal autentikasi email. Periksa username dan password SMTP di file .env')
                                    ->danger()
                                    ->send();
                            } elseif ($isConnectionError) {
                                Notification::make()
                                    ->title('Error Koneksi Email!')
                                    ->body('Tidak dapat terhubung ke server email. Periksa koneksi internet dan konfigurasi SMTP')
                                    ->danger()
                                    ->send();
                            } elseif ($isSmtpError) {
                                Notification::make()
                                    ->title('Error Server Email!')
                                    ->body('Server email menolak koneksi. Periksa konfigurasi SMTP dan pastikan menggunakan App Password untuk Gmail')
                                    ->danger()
                                    ->send();
                            } else {
                                Notification::make()
                                    ->title('Status berhasil diupdate!')
                                    ->body('Status telah diperbarui, namun email tidak dapat dikirim. Error: ' . substr($errorMessage, 0, 100))
                                    ->warning()
                                    ->send();
                            }
                        }
                    })
                    ->icon('heroicon-o-paper-airplane')
                    ->color('primary')
                    ->visible(fn ($record) => $record->status === 'pending'),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('mark_accepted')
                        ->label('Tandai Diterima')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['status' => 'diterima']);
                            });
                        })
                        ->requiresConfirmation(),
                    Tables\Actions\BulkAction::make('mark_rejected')
                        ->label('Tandai Ditolak')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['status' => 'ditolak']);
                            });
                        })
                        ->requiresConfirmation(),
                    Tables\Actions\BulkAction::make('send_bulk_response')
                        ->label('Kirim Balasan Massal')
                        ->icon('heroicon-o-paper-airplane')
                        ->color('info')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->options([
                                    'diterima' => 'Diterima',
                                    'ditolak' => 'Ditolak',
                                ])
                                ->required()
                                ->label('Status Balasan'),
                            Forms\Components\TextInput::make('admin_name')
                                ->label('Nama Admin')
                                ->default('Pegawai Kominfo')
                                ->required()
                                ->helperText('Nama yang akan muncul di email'),
                            Forms\Components\Textarea::make('pesan')
                                ->label('Pesan Tambahan (Opsional)')
                                ->rows(4)
                                ->placeholder('Tulis pesan khusus untuk semua pendaftar...')
                                ->helperText('Pesan ini akan ditambahkan ke semua email balasan'),
                            Forms\Components\Toggle::make('use_queue')
                                ->label('Kirim via Queue (Rekomendasi)')
                                ->default(true)
                                ->helperText('Menggunakan queue untuk performa yang lebih baik'),
                        ])
                        ->action(function ($records, $data) {
                            $count = 0;
                            $errors = [];
                            $queueCount = 0;
                            
                            $records->each(function ($record) use ($data, &$count, &$errors, &$queueCount) {
                                if ($record->status === 'pending') {
                                    try {
                                        // Validasi email
                                        if (!filter_var($record->email, FILTER_VALIDATE_EMAIL)) {
                                            throw new \Exception('Email tidak valid: ' . $record->email);
                                        }
                                        
                                        // Update status
                                        $record->update(['status' => $data['status']]);
                                        
                                        if ($data['use_queue'] ?? true) {
                                            // Kirim via queue
                                            \App\Jobs\SendBalasanEmailJob::dispatch(
                                                $record, 
                                                $data['status'], 
                                                $data['pesan'] ?? '', 
                                                $data['admin_name'] ?? 'Pegawai Kominfo'
                                            );
                                            $queueCount++;
                                        } else {
                                            // Kirim langsung
                                            Mail::to($record->email)->send(
                                                new \App\Mail\BalasanMagangMail(
                                                    $record, 
                                                    $data['status'], 
                                                    $data['pesan'] ?? '', 
                                                $data['admin_name'] ?? 'Pegawai Kominfo'
                                                )
                                            );
                                        }
                                        
                                        $count++;
                                    } catch (\Exception $e) {
                                        // Log error
                                        \Log::error("Email sending failed for {$record->email}: " . $e->getMessage());
                                        
                                        $errors[] = "Status {$record->nama} diupdate, email gagal dikirim";
                                    }
                                }
                            });
                            
                            if ($count > 0) {
                                if ($data['use_queue'] ?? true) {
                                    Notification::make()
                                        ->title("Status {$count} pendaftar diupdate!")
                                        ->body("Email balasan sedang diproses untuk {$queueCount} pendaftar. Pastikan queue worker berjalan.")
                                        ->success()
                                        ->send();
                                } else {
                                    Notification::make()
                                        ->title("Email balasan berhasil dikirim ke {$count} pendaftar!")
                                        ->success()
                                        ->send();
                                }
                            }
                            
                            if (!empty($errors)) {
                                Notification::make()
                                    ->title('Beberapa email gagal dikirim')
                                    ->body(implode("\n", array_slice($errors, 0, 3)) . (count($errors) > 3 ? "\n...dan " . (count($errors) - 3) . " lainnya" : ""))
                                    ->warning()
                                    ->send();
                            }
                        })
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count();
    }
    
    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMagangs::route('/'),
            'create' => Pages\CreateMagang::route('/create'),
            'view' => Pages\ViewMagang::route('/{record}'),
            'edit' => Pages\EditMagang::route('/{record}/edit'),
        ];
    }
}
