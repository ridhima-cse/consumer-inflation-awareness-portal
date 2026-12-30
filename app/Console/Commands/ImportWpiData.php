<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Models\WpiCommodity;
use App\Models\WpiMonthlyIndex;
use DateTime;

class ImportWpiData extends Command
{
    protected $signature = 'app:import-wpi-data';

    protected $description = 'Import official monthly WPI data from Excel';

    public function handle()
    {
        $filePath = storage_path(
            'app/wpi/wpi_monthly_index_202611.xlsx'
        );

        if (!file_exists($filePath)) {
            $this->error('WPI Excel file not found: ' . $filePath);
            return self::FAILURE;
        }

        $this->info('Reading WPI Excel file...');

        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getSheetByName('Sheet3');

        if (!$sheet) {
            $this->error('Worksheet Sheet3 was not found.');
            return self::FAILURE;
        }

        $headers = $sheet->rangeToArray(
            'A1:AU1',
            null,
            true,
            true,
            false
        )[0];

        $monthColumns = [];

        for ($col = 4; $col < count($headers); $col++) {
            $date = DateTime::createFromFormat(
                '!M-y',
                trim((string) $headers[$col])
            );

            if (!$date) {
                $this->error('Invalid month heading: ' . $headers[$col]);
                return self::FAILURE;
            }

            $monthColumns[$col] = $date->format('Y-m-01');
        }

        $levels = [
            'ALL' => 0,
            'Major Group' => 1,
            'Group' => 2,
            'Sub Group' => 3,
            'S_S_Group' => 4,
            'Item' => 5,
        ];

        $parents = [];
        $commodityCount = 0;
        $indexCount = 0;
        $indexBatch = [];

        DB::beginTransaction();

        try {
            $lastRow = $sheet->getHighestDataRow();

            for ($row = 2; $row <= $lastRow; $row++) {
                $values = $sheet->rangeToArray(
                    "A{$row}:AU{$row}",
                    null,
                    true,
                    true,
                    false
                )[0];

                $level = trim((string) ($values[0] ?? ''));
                $name = trim((string) ($values[1] ?? ''));

                if ($name === '') {
                    continue;
                }

                $code = trim((string) ($values[2] ?? ''));

                $weight = is_numeric($values[3] ?? null)
                    ? $values[3]
                    : null;

                $depth = $levels[$level] ?? null;
                $parentId = null;

                if ($depth !== null && $depth > 0) {
                    $parentId = $parents[$depth - 1] ?? null;
                }

                $commodityData = [
                    'commodity_name' => $name,
                    'level' => $level !== '' ? $level : null,
                    'commodity_weight' => $weight,
                    'parent_id' => $parentId,
                ];

                if ($code !== '') {
                    $commodity = WpiCommodity::updateOrCreate(
                        ['commodity_code' => $code],
                        $commodityData
                    );
                } else {
                    $commodity = WpiCommodity::updateOrCreate(
                        [
                            'commodity_code' => null,
                            'commodity_name' => $name,
                        ],
                        $commodityData
                    );
                }

                if ($depth !== null) {
                    $parents[$depth] = $commodity->id;

                    foreach (array_keys($parents) as $storedDepth) {
                        if ($storedDepth > $depth) {
                            unset($parents[$storedDepth]);
                        }
                    }
                }

                $commodityCount++;

                foreach ($monthColumns as $col => $recordMonth) {
                    $value = $values[$col] ?? null;

                    if ($value === null || $value === '') {
                        continue;
                    }

                    if (!is_numeric($value)) {
                        throw new \RuntimeException(
                            "Invalid index value at Excel row {$row}."
                        );
                    }

                    $indexBatch[] = [
                        'wpi_commodity_id' => $commodity->id,
                        'record_month' => $recordMonth,
                        'index_value' => $value,
                        'publication_status' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    if (count($indexBatch) >= 1000) {
                        WpiMonthlyIndex::upsert(
                            $indexBatch,
                            ['wpi_commodity_id', 'record_month'],
                            ['index_value', 'updated_at']
                        );

                        $indexCount += count($indexBatch);
                        $indexBatch = [];
                    }
                }
            }

            if (!empty($indexBatch)) {
                WpiMonthlyIndex::upsert(
                    $indexBatch,
                    ['wpi_commodity_id', 'record_month'],
                    ['index_value', 'updated_at']
                );

                $indexCount += count($indexBatch);
            }

            DB::commit();

            $this->info('WPI import completed successfully.');
            $this->info("Commodities imported: {$commodityCount}");
            $this->info("Monthly index records processed: {$indexCount}");

            return self::SUCCESS;

        } catch (\Throwable $e) {
            DB::rollBack();

            $this->error('Import failed: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}
