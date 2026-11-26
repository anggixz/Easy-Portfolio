<?php

namespace App\Filament\Resources\Settings;

use App\Filament\Resources\Settings\Pages\ManageSettings;
use App\Models\Setting;
use App\Support\LucideIconHelper;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Settings';

    public static function form(Schema $schema): Schema
    {
        $record = $schema->getRecord();
        $recordKey = $record instanceof Setting ? $record->key : null;
        $recordType = $record instanceof Setting ? $record->type : null;

        $valueComponent = match (true) {
            $recordKey === 'profile_photo' || $recordType === 'image' =>
                FileUpload::make('value')
                    ->label('Upload Profile Photo / Image')
                    ->image()
                    ->disk('public')
                    ->directory('settings')
                    ->imagePreviewHeight('140')
                    ->openable()
                    ->downloadable()
                    ->getUploadedFileUsing(function (FileUpload $component, string $file): ?array {
                        if (str_contains($file, '..') || str_starts_with($file, '/') || str_starts_with($file, '\\')) {
                            return null;
                        }

                        $disk = $component->getDisk();
                        if (! $disk->exists($file)) {
                            if (file_exists(public_path($file))) {
                                return [
                                    'name' => basename($file),
                                    'size' => filesize(public_path($file)),
                                    'type' => mime_content_type(public_path($file)) ?: 'image/png',
                                    'url' => asset($file),
                                ];
                            }
                            return null;
                        }

                        return [
                            'name' => basename($file),
                            'size' => $disk->size($file),
                            'type' => $disk->mimeType($file),
                            'url' => $disk->url($file),
                        ];
                    })
                    ->columnSpanFull(),

            $recordKey === 'mail_driver' =>
                Select::make('value')
                    ->label('Email Sending Driver')
                    ->options([
                        'smtp' => 'SMTP (Gmail, Google Workspace, Brevo, Mailgun, cPanel SMTP, dll)',
                        'sendmail' => 'PHP mail() / Sendmail (Bawaan Hosting cPanel tanpa SMTP)',
                        'log' => 'Testing Log Mode (Simulasi - catat ke storage/logs)',
                    ])
                    ->required()
                    ->columnSpanFull(),

            $recordKey === 'mail_encryption' =>
                Select::make('value')
                    ->label('Email Encryption')
                    ->options([
                        'tls' => 'TLS (Rekomendasi Port 587)',
                        'ssl' => 'SSL (Port 465)',
                        'none' => 'None / Tanpa Enkripsi (Port 25)',
                    ])
                    ->required()
                    ->columnSpanFull(),

            $recordKey === 'mail_password' || $recordType === 'password' =>
                TextInput::make('value')
                    ->label('Password / App Password')
                    ->password()
                    ->revealable()
                    ->columnSpanFull(),

            $recordKey === 'accent_color' || $recordType === 'color' =>
                ColorPicker::make('value')
                    ->label('Accent Color')
                    ->required()
                    ->columnSpanFull(),

            $recordKey === 'navbar_icon' || $recordType === 'icon' =>
                LucideIconHelper::makeSelect('value', 'Lucide Icon', 'terminal')
                    ->required()
                    ->columnSpanFull(),

            default =>
                Textarea::make('value')
                    ->label('Setting Value')
                    ->rows(3)
                    ->columnSpanFull(),
        };

        return $schema
            ->components([
                TextInput::make('key')
                    ->label('Setting Key')
                    ->required()
                    ->disabled(fn ($record) => $record !== null),
                Select::make('type')
                    ->label('Field Type')
                    ->options([
                        'text' => 'Text',
                        'textarea' => 'Textarea',
                        'image' => 'Image / File',
                        'select' => 'Dropdown Selection',
                        'password' => 'Password / Secret',
                        'color' => 'Color Picker',
                        'icon' => 'Icon Selector',
                    ])
                    ->required()
                    ->default('text'),
                Select::make('group')
                    ->label('Group')
                    ->options([
                        'general' => 'General Information',
                        'mail' => 'Email & SMTP Configuration',
                    ])
                    ->required()
                    ->default('general'),
                $valueComponent,
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')
                    ->label('Key')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('value')
                    ->label('Value / Preview')
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->key === 'profile_photo' || $record->type === 'image') {
                            $url = Str::startsWith($state, 'http')
                                ? $state
                                : (file_exists(public_path($state)) ? asset($state) : asset('storage/' . $state));
                            return new HtmlString(
                                '<div style="display: flex; align-items: center; gap: 8px;">' .
                                '<img src="' . e($url) . '" width="32" height="32" style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; max-width: 32px; max-height: 32px; object-fit: cover; border-radius: 6px; border: 1px solid rgba(255,255,255,0.15); display: block;" alt="Preview" onerror="this.src=\'/images/contoh.png\'" />' .
                                '<span style="font-family: monospace; font-size: 11px; color: #a1a1aa; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">' . e($state) . '</span>' .
                                '</div>'
                            );
                        }
                        if ($record->key === 'mail_password' || $record->type === 'password') {
                            return '••••••••••••';
                        }
                        if ($record->key === 'accent_color' || $record->type === 'color') {
                            $color = preg_match('/^#[0-9a-fA-F]{6}$/', (string) $state) ? $state : '#10b981';
                            return new HtmlString(
                                '<div style="display: inline-flex; align-items: center; gap: 8px;">' .
                                '<span style="width: 20px; height: 20px; border-radius: 6px; background-color: ' . e($color) . '; border: 1px solid rgba(255,255,255,0.2); display: inline-block;"></span>' .
                                '<span style="font-family: monospace; font-size: 12px; color: #e4e4e7;">' . e($color) . '</span>' .
                                '</div>'
                            );
                        }
                        if ($record->key === 'navbar_icon' || $record->type === 'icon') {
                            return new HtmlString(
                                '<div style="display: inline-flex; align-items: center; gap: 8px;">' .
                                '<span style="display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border-radius: 6px; background-color: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.25); color: #10b981; flex-shrink: 0;">' .
                                LucideIconHelper::renderSvg((string) $state, 'w-4 h-4', ['style' => 'width: 15px; height: 15px; display: block;', 'width' => 15, 'height' => 15]) .
                                '</span>' .
                                '<span style="font-family: monospace; font-size: 12px; color: #e4e4e7;">' . e($state) . '</span>' .
                                '</div>'
                            );
                        }
                        return Str::limit($state, 55);
                    })
                    ->searchable(),
                TextColumn::make('type')
                    ->badge()
                    ->sortable(),
                TextColumn::make('group')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'mail' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('group')
                    ->label('Group Filter')
                    ->options([
                        'general' => 'General Settings',
                        'mail' => 'Email & SMTP',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSettings::route('/'),
        ];
    }
}
