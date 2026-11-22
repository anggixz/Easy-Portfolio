<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $operation, $state, callable $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('summary')
                    ->required()
                    ->columnSpanFull(),
                MarkdownEditor::make('case_study')
                    ->columnSpanFull()
                    ->helperText('Write the detailed architecture, challenges, and impact of this project.'),
                FileUpload::make('thumbnail')
                    ->image()
                    ->disk('public')
                    ->directory('projects')
                    ->imagePreviewHeight('200')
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
                TextInput::make('live_url')
                    ->url()
                    ->placeholder('https://example.com'),
                TextInput::make('repository_url')
                    ->url()
                    ->placeholder('https://github.com/...'),
                Select::make('skills')
                    ->relationship('skills', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->columnSpanFull(),
                Toggle::make('is_featured')
                    ->label('Featured on Portfolio Homepage')
                    ->default(false),
                Toggle::make('is_published')
                    ->label('Visible to Public')
                    ->default(true),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
                DatePicker::make('published_at')
                    ->default(now()),
            ]);
    }
}
