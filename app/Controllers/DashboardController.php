<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Models\DashboardModel;

final class DashboardController
{
    public function index(): void
    {
        $period = DashboardModel::period($_GET);
        $data = DashboardModel::data(Database::connection(), $period);
        $inventory = $data['inventory'];
        $maxValue = max(4, (int) ceil(max(1, ...array_column($data['trend'], 'value')) / 4) * 4);
        // Giãn nhãn trục thời gian để các mốc không chồng lên nhau.
        $lastIndex = count($data['trend']) - 1;
        $labelStep = max(1, (int) ceil($lastIndex / 6));
        $axisLabels = [];
        $chartPoints = [];
        foreach ($data['trend'] as $i => $bucket) {
            if ($i % $labelStep === 0 || $i === $lastIndex) {
                $axisLabels[$i] = $bucket;
            }
            $chartPoints[] = [
                56 + ($i * 760) / max(1, count($data['trend']) - 1),
                230 - ($bucket['value'] / $maxValue) * 180,
            ];
        }
        $line = implode(
            ' ',
            array_map(
                static fn($point) => round($point[0], 2) . ',' . round($point[1], 2),
                $chartPoints,
            ),
        );

        View::render('dashboard', [
            'period' => $period,
            'data' => $data,
            'inventory' => $inventory,
            'maxValue' => $maxValue,
            'chartPoints' => $chartPoints,
            'axisLabels' => $axisLabels,
            'line' => $line,
        ]);
    }
}
