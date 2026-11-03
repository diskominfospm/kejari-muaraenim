<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Category;

class CategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Jumlah Berita per Kategori';
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        // Ambil jumlah berita per kategori
        $categories = Category::withCount('beritas')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Berita',
                    'data' => $categories->pluck('beritas_count')->toArray(),
                    'backgroundColor' => '#3b82f6', // Warna biru untuk batang chart
                    'borderColor' => '#1e40af',
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $categories->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
