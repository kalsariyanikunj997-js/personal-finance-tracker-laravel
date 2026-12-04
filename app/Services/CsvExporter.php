<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvExporter
{
    /**
     * Stream the given transaction query as a CSV download.
     */
    public function transactions(Builder|Relation $query, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM so Excel reads the file correctly
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Date', 'Type', 'Category', 'Amount', 'Payment method', 'Description']);

            $query->with('category')
                ->orderBy('transaction_date')
                ->orderBy('id')
                ->chunk(500, function ($rows) use ($out) {
                    foreach ($rows as $row) {
                        fputcsv($out, [
                            $row->transaction_date->format('Y-m-d'),
                            $row->type,
                            self::safe($row->category->name),
                            number_format((float) $row->amount, 2, '.', ''),
                            self::safe($row->payment_method),
                            self::safe($row->description),
                        ]);
                    }
                });

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Neutralise spreadsheet formulas (CSV injection).
     */
    public static function safe(?string $value): string
    {
        $value = (string) $value;

        if ($value !== '' && preg_match('/^[\s]*[=+\-@\t\r]/', $value)) {
            return "'" . $value;
        }

        return $value;
    }
}