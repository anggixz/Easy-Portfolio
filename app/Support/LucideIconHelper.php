<?php

namespace App\Support;

use Filament\Forms\Components\Select;

class LucideIconHelper
{
    /** @var list<string>|null */
    protected static ?array $cachedIcons = null;

    /**
     * Safely render a Lucide SVG icon by name with a fallback icon.
     */
    public static function renderSvg(?string $name, string $class = 'w-4 h-4', array $attributes = [], string $fallback = 'terminal'): string
    {
        $attrs = array_merge(['class' => $class], $attributes);
        $cleanName = strtolower(trim((string) $name));

        if ($cleanName !== '') {
            try {
                return svg('lucide-' . $cleanName, $attrs)->toHtml();
            } catch (\Throwable $e) {
                // Fall through to fallback icon
            }
        }

        return svg('lucide-' . $fallback, $attrs)->toHtml();
    }

    /**
     * Return all available Lucide icon names from the installed blade-lucide-icons package.
     *
     * @return list<string>
     */
    public static function listIcons(): array
    {
        if (static::$cachedIcons !== null) {
            return static::$cachedIcons;
        }

        $svgDir = base_path('vendor/mallardduck/blade-lucide-icons/resources/svg/icons');
        if (! is_dir($svgDir)) {
            return static::$cachedIcons = [];
        }

        $files = glob($svgDir . '/*.svg') ?: [];
        $names = array_map(static fn (string $path): string => basename($path, '.svg'), $files);
        sort($names);

        return static::$cachedIcons = array_values($names);
    }

    /**
     * Format a single icon option with inline SVG preview for Filament Select.
     */
    public static function formatOptionHtml(string $name): string
    {
        $svg = static::renderSvg($name, 'w-4 h-4', [
            'style' => 'width: 16px; height: 16px; min-width: 16px; color: #10b981; flex-shrink: 0;',
            'width' => 16,
            'height' => 16,
        ], 'circle');

        return '<div style="display: inline-flex; align-items: center; gap: 8px;">'
            . $svg
            . '<span style="font-family: monospace; font-size: 13px;">' . e($name) . '</span>'
            . '</div>';
    }

    /**
     * Build searchable [icon_name => html_label] options.
     *
     * @return array<string, string>
     */
    public static function searchOptions(string $search = '', int $limit = 40): array
    {
        $icons = static::listIcons();
        $query = strtolower(trim($search));

        if ($query !== '') {
            $icons = array_values(array_filter(
                $icons,
                static fn (string $name): bool => str_contains($name, $query)
            ));
        }

        $results = [];
        foreach (array_slice($icons, 0, $limit) as $name) {
            $results[$name] = static::formatOptionHtml($name);
        }

        return $results;
    }

    /**
     * Create a searchable Filament Select component with live Lucide SVG previews.
     */
    public static function makeSelect(string $fieldName = 'icon_name', string $label = 'Lucide Icon', string $default = 'code'): Select
    {
        return Select::make($fieldName)
            ->label($label)
            ->searchable()
            ->allowHtml()
            ->default($default)
            ->options(fn (): array => static::searchOptions('', 30))
            ->getSearchResultsUsing(fn (string $search): array => static::searchOptions($search, 40))
            ->getOptionLabelUsing(fn ($value): ?string => filled($value) ? static::formatOptionHtml((string) $value) : null);
    }
}
