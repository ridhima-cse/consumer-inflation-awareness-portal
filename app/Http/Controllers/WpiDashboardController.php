<?php

namespace App\Http\Controllers;

use App\Models\WpiCommodity;
use App\Models\WpiMonthlyIndex;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class WpiDashboardController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
    'start_month' => 'nullable|date_format:Y-m',
    'end_month' => 'nullable|date_format:Y-m|after_or_equal:start_month',
]);

$startMonth = $validated['start_month'] ?? null;
$endMonth = $validated['end_month'] ?? null;
        $commodities = WpiCommodity::whereIn('level', [
            'ALL',
            'Major Group'
        ])->orderBy('id')->get();

      $allRecords = WpiMonthlyIndex::whereHas(
    'commodity',
    function ($query) {
        $query->whereIn('level', [
            'ALL',
            'Major Group'
        ]);
    }
)->orderBy('record_month')->get();

$records = $allRecords->filter(function ($record) use ($startMonth, $endMonth) {

    $month = Carbon::parse($record->record_month)->format('Y-m');

    return (!$startMonth || $month >= $startMonth)
        && (!$endMonth || $month <= $endMonth);

})->values();

        $chartLabels = $records
            ->pluck('record_month')
            ->map(fn ($date) => Carbon::parse($date)->format('M Y'))
            ->unique()
            ->values();

        $chartDatasets = $commodities->map(function ($commodity) use ($records, $chartLabels) {
            $commodityRecords = $records
                ->where('wpi_commodity_id', $commodity->id)
                ->keyBy(fn ($record) =>
                    Carbon::parse($record->record_month)->format('M Y')
                );

            return [
                'label' => $commodity->commodity_name,
                'data' => $chartLabels->map(function ($month) use ($commodityRecords) {
                    $record = $commodityRecords->get($month);

                    return $record ? (float) $record->index_value : null;
                })->values()->all(),
            ];
        });
        // Load all commodities for the search box.
$allCommodities = WpiCommodity::orderBy('commodity_name')
    ->get(['id', 'commodity_name']);

// Read the selected commodity.
$commoditySearch = trim($request->input('commodity_search', ''));

$commoditySearchDataset = null;

if ($commoditySearch !== '') {

    $searchedCommodity = WpiCommodity::where(
        'commodity_name',
        $commoditySearch
    )->first();

    if ($searchedCommodity) {

        $searchedRecords = WpiMonthlyIndex::where(
            'wpi_commodity_id',
            $searchedCommodity->id
        )
        ->when($startMonth, function ($query) use ($startMonth) {
            $query->whereDate('record_month', '>=', $startMonth . '-01');
        })
        ->when($endMonth, function ($query) use ($endMonth) {
            $query->whereDate('record_month', '<=', $endMonth . '-01');
        })
        ->get()
        ->keyBy(function ($record) {
            return Carbon::parse($record->record_month)->format('M Y');
        });

        $commoditySearchDataset = [
            'label' => $searchedCommodity->commodity_name,
            'data' => $chartLabels->map(function ($month) use ($searchedRecords) {
                $record = $searchedRecords->get($month);

                return $record ? (float) $record->index_value : null;
            })->values()->all(),
        ];
    }
}

        // Calculate latest index, MoM and YoY changes.
        $summaryCards = $commodities->map(function ($commodity) use ($allRecords) {

          $commodityRecords = $allRecords
             ->where('wpi_commodity_id', $commodity->id)
             ->sortBy('record_month')
            ->values();

            $latest = $commodityRecords->last();

            if (!$latest) {
                return [
                    'name' => $commodity->commodity_name,
                    'latest' => null,
                    'mom' => null,
                    'yoy' => null,
                ];
            }

            $currentValue = (float) $latest->index_value;
            $currentDate = Carbon::parse($latest->record_month);

            
$recordsByDate = $commodityRecords->keyBy(function ($record) {
    return Carbon::parse($record->record_month)->format('Y-m-d');
});

$previousMonth = $recordsByDate->get(
    $currentDate->copy()->subMonth()->format('Y-m-d')
);

$previousYear = $recordsByDate->get(
    $currentDate->copy()->subYear()->format('Y-m-d')
);

            $calculateChange = function ($previous) use ($currentValue) {
                if (!$previous || (float) $previous->index_value == 0) {
                    return null;
                }

                return round(
                    (($currentValue - (float) $previous->index_value)
                    / (float) $previous->index_value) * 100,
                    2
                );
            };

            return [
                'name' => $commodity->commodity_name,
                'latest' => $currentValue,
                'mom' => $calculateChange($previousMonth),
                'yoy' => $calculateChange($previousYear),
            ];
        });
$monthlyAnalysis = \App\Models\WpiMonthlyIndex::with('commodity')
    ->whereHas('commodity', function ($query) {
        $query->where('commodity_code', '1000000000');
    })
    ->orderBy('record_month', 'desc')
    ->take(24)
    ->get()
    ->sortBy('record_month')
    ->values();

$monthlyAnalysis = $monthlyAnalysis->map(function ($record, $index) use ($monthlyAnalysis) {
    $previousMonth = $monthlyAnalysis->get($index - 1);

    $mom = null;

    if ($previousMonth && (float) $previousMonth->index_value != 0) {
        $mom = round(
            (($record->index_value - $previousMonth->index_value)
            / $previousMonth->index_value) * 100,
            2
        );
    }

    return [
        'month' => $record->record_month->format('M Y'),
        'index' => (float) $record->index_value,
        'mom' => $mom,
    ];
});
   $latestAnalysis = $monthlyAnalysis->last();

$previousAnalysis = $monthlyAnalysis->count() > 1
    ? $monthlyAnalysis->get($monthlyAnalysis->count() - 2)
    : null;

$wpiInsight = null;

if ($latestAnalysis) {
    $wpiInsight = 'The latest All Commodities WPI index is '
        . number_format($latestAnalysis['index'], 2)
        . ' for ' . $latestAnalysis['month'] . '.';

    if ($latestAnalysis['mom'] !== null) {
        $direction = $latestAnalysis['mom'] > 0
            ? 'increased'
            : ($latestAnalysis['mom'] < 0 ? 'decreased' : 'remained unchanged');

        $wpiInsight .= ' It ' . $direction . ' by '
            . abs($latestAnalysis['mom']) . '% compared with the previous month.';
    }
}   
      return view('home', compact(
    'commodities',
    'allCommodities',
    'commoditySearch',
    'commoditySearchDataset',
    'chartLabels',
    'chartDatasets',
    'summaryCards',
    'wpiInsight',
    'monthlyAnalysis'
));
    }
    public function exportCsv(Request $request)
{
    $validated = $request->validate([
        'start_month' => 'nullable|date_format:Y-m',
        'end_month' => 'nullable|date_format:Y-m|after_or_equal:start_month',
    ]);

    $startMonth = $validated['start_month'] ?? null;
    $endMonth = $validated['end_month'] ?? null;

    $commoditySearch = trim($request->input('commodity_search', ''));

    $query = WpiMonthlyIndex::with('commodity')
        ->whereHas('commodity', function ($query) use ($commoditySearch) {

            if ($commoditySearch !== '') {
                $query->where('commodity_name', $commoditySearch);
            }

        })
        ->when($startMonth, function ($query) use ($startMonth) {
            $query->whereDate('record_month', '>=', $startMonth . '-01');
        })
        ->when($endMonth, function ($query) use ($endMonth) {
            $query->whereDate('record_month', '<=', $endMonth . '-01');
        })
        ->orderBy('record_month');

    return response()->streamDownload(function () use ($query) {

        $file = fopen('php://output', 'w');

        fputcsv($file, [
            'Commodity Name',
            'Commodity Code',
            'Month',
            'WPI Index Value'
        ]);

        foreach ($query->cursor() as $record) {
            fputcsv($file, [
                $record->commodity->commodity_name,
                $record->commodity->commodity_code,
                Carbon::parse($record->record_month)->format('Y-m'),
                $record->index_value
            ]);
        }

        fclose($file);

    }, 'wpi_data_export.csv', [
        'Content-Type' => 'text/csv',
    ]);
}
}
