<?php

namespace App\Filament\Resources\SocialLinks;

use App\Filament\Resources\SocialLinks\Pages\ManageSocialLinks;
use App\Models\SocialLink;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class SocialLinkResource extends Resource
{
    protected static ?string $model = SocialLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    protected static ?string $navigationLabel = 'Social Links';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('platform')
                    ->label('Platform')
                    ->options([
                        'GitHub' => 'GitHub',
                        'LinkedIn' => 'LinkedIn',
                        'Instagram' => 'Instagram',
                        'X (Twitter)' => 'X (Twitter)',
                        'YouTube' => 'YouTube',
                        'Discord' => 'Discord',
                        'Telegram' => 'Telegram',
                        'TikTok' => 'TikTok',
                        'Website' => 'Personal Website / Blog',
                        'Email' => 'Email',
                        'Other' => 'Other',
                    ])
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $iconMap = [
                            'GitHub' => 'github',
                            'LinkedIn' => 'linkedin',
                            'Instagram' => 'instagram',
                            'X (Twitter)' => 'twitter',
                            'YouTube' => 'youtube',
                            'Discord' => 'message-square',
                            'Telegram' => 'send',
                            'Website' => 'globe',
                            'Email' => 'mail',
                        ];
                        if (isset($iconMap[$state])) {
                            $set('icon', $iconMap[$state]);
                        }
                    })
                    ->required(),
                TextInput::make('url')
                    ->label('Profile URL')
                    ->url()
                    ->required()
                    ->placeholder('https://...'),
                TextInput::make('icon')
                    ->label('Lucide Icon Name')
                    ->required()
                    ->default('globe')
                    ->helperText('Name of the Lucide icon, e.g. github, linkedin, instagram, twitter, youtube, send, globe, mail'),
                Toggle::make('is_active')
                    ->label('Active / Visible')
                    ->default(true),
                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('icon')
                    ->label('Icon')
                    ->formatStateUsing(fn ($record) => new HtmlString(
                        '<div style="display: inline-flex; align-items: center; gap: 8px;">' .
                        '<span style="display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 6px; background-color: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.25); color: #10b981; flex-shrink: 0; overflow: hidden;">' .
                        $record->getIconHtml('text-emerald-400', ['style' => 'width: 16px; height: 16px; max-width: 16px; max-height: 16px; display: block;', 'width' => 16, 'height' => 16]) .
                        '</span>' .
                        '<span style="font-family: monospace; font-size: 12px; color: #a1a1aa;">' . e($record->icon) . '</span>' .
                        '</div>'
                    )),
                TextColumn::make('platform')
                    ->label('Platform')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('url')
                    ->label('URL')
                    ->searchable()
                    ->limit(40)
                    ->copyable(),
                ToggleColumn::make('is_active')
                    ->label('Active'),
                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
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
            'index' => ManageSocialLinks::route('/'),
        ];
    }
}
