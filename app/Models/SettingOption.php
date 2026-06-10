<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingOption extends Model
{
    protected $fillable = ['category', 'value', 'label', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /** Categories managed by this module, with display info. */
    public static function categories(): array
    {
        return [
            'ports' => [
                'label' => 'Ports (Loading / Discharge / Entry)',
                'icon' => 'fa-anchor',
                'has_label' => false,
                'description' => 'US ports used for Port of Loading, Port of Discharge, and Port of Entry dropdowns.',
            ],
            'steamship_lines' => [
                'label' => 'Steamship Lines',
                'icon' => 'fa-ship',
                'has_label' => false,
                'description' => 'Ocean carriers available when assigning export/import jobs.',
            ],
            'hazmat_classes' => [
                'label' => 'Hazmat Classes',
                'icon' => 'fa-biohazard',
                'has_label' => true,
                'description' => 'DOT hazmat classes (value = class code, label = description).',
            ],
            'container_sizes' => [
                'label' => 'Container Sizes',
                'icon' => 'fa-box',
                'has_label' => true,
                'description' => 'Container size options (value = stored size, label = display text).',
            ],
            'vehicle_types' => [
                'label' => 'Fleet Vehicle Types',
                'icon' => 'fa-truck-moving',
                'has_label' => false,
                'description' => 'Vehicle type options for fleet vehicles.',
            ],
        ];
    }

    /** Get active values for a category, ordered. Falls back to USData defaults if table is empty. */
    public static function valuesFor(string $category): array
    {
        $rows = static::where('category', $category)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($rows->isEmpty()) {
            return static::fallback($category);
        }

        $info = static::categories()[$category] ?? ['has_label' => false];

        if ($info['has_label']) {
            return $rows->pluck('label', 'value')->toArray();
        }

        return $rows->pluck('value')->toArray();
    }

    protected static function fallback(string $category): array
    {
        return match ($category) {
            'ports' => \App\Helpers\USData::ports(),
            'steamship_lines' => \App\Helpers\USData::steamshipLines(),
            'hazmat_classes' => \App\Helpers\USData::hazmatClasses(),
            'vehicle_types' => \App\Helpers\USData::vehicleTypes(),
            'container_sizes' => [
                '20ft' => '20ft (TEU)',
                '40ft' => '40ft (FEU)',
                '40ft HC' => '40ft HC (High Cube)',
                '45ft' => '45ft',
            ],
            default => [],
        };
    }
}
