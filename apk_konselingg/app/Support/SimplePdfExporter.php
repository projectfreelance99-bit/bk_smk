<?php

namespace App\Support;

class SimplePdfExporter
{
    private const PAGE_WIDTH = 842;

    private const PAGE_HEIGHT = 595;

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, scalar|null>>  $rows
     */
    public static function create(string $title, string $subtitle, array $headers, array $rows): string
    {
        $widths = [28, 62, 65, 130, 85, 265, 50, 105];
        $pages = [];
        $commands = self::pageHeader($title, $subtitle, $headers, $widths);
        $y = 505;

        foreach ($rows as $index => $row) {
            $wrapped = [];
            $lineCount = 1;

            foreach (array_values($row) as $column => $value) {
                $maxCharacters = max(4, (int) floor(($widths[$column] ?? 80) / 4.5));
                $wrapped[$column] = self::wrap((string) ($value ?? ''), $maxCharacters);
                $lineCount = max($lineCount, count($wrapped[$column]));
            }

            $height = max(20, ($lineCount * 9) + 7);
            if ($y - $height < 35) {
                $pages[] = $commands;
                $commands = self::pageHeader($title, $subtitle, $headers, $widths);
                $y = 505;
            }

            $x = 26;
            if ($index % 2 === 1) {
                $commands .= "0.96 0.98 0.98 rg {$x} ".($y - $height).' 790 '.$height." re f\n";
            }

            foreach ($wrapped as $column => $lines) {
                $width = $widths[$column] ?? 80;
                $commands .= "0.84 0.89 0.90 RG {$x} ".($y - $height).' '.$width.' '.$height." re S\n";
                foreach ($lines as $line => $text) {
                    $commands .= self::text($x + 3, $y - 11 - ($line * 9), $text, 7);
                }
                $x += $width;
            }

            $y -= $height;
        }

        $pages[] = $commands;
        $totalPages = count($pages);
        foreach ($pages as $index => &$page) {
            $page .= self::text(760, 18, 'Halaman '.($index + 1).' / '.$totalPages, 7);
        }

        return self::document($pages);
    }

    /** @param array<int, string> $headers @param array<int, int> $widths */
    private static function pageHeader(string $title, string $subtitle, array $headers, array $widths): string
    {
        $commands = self::text(26, 566, $title, 15);
        $commands .= self::text(26, 548, $subtitle, 8);
        $commands .= self::text(26, 535, 'Dicetak: '.now()->format('d/m/Y H:i'), 8);
        $x = 26;
        foreach ($headers as $index => $header) {
            $width = $widths[$index] ?? 80;
            $commands .= "0.05 0.36 0.39 rg {$x} 505 {$width} 22 re f\n";
            $commands .= self::text($x + 3, 513, $header, 7, true);
            $x += $width;
        }

        return $commands;
    }

    /** @return array<int, string> */
    private static function wrap(string $text, int $limit): array
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
        if ($text === '') {
            return ['-'];
        }

        $words = preg_split('/\s+/u', $text) ?: [$text];
        $lines = [];
        $line = '';

        foreach ($words as $word) {
            while (mb_strlen($word) > $limit) {
                if ($line !== '') {
                    $lines[] = $line;
                    $line = '';
                }
                $lines[] = mb_substr($word, 0, $limit);
                $word = mb_substr($word, $limit);
            }

            $candidate = $line === '' ? $word : $line.' '.$word;
            if (mb_strlen($candidate) > $limit && $line !== '') {
                $lines[] = $line;
                $line = $word;
            } else {
                $line = $candidate;
            }
        }

        if ($line !== '') {
            $lines[] = $line;
        }

        return $lines ?: ['-'];
    }

    private static function text(float $x, float $y, string $text, int $size, bool $white = false): string
    {
        $encoded = mb_convert_encoding($text, 'Windows-1252', 'UTF-8');
        $escaped = str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], $encoded);
        $color = $white ? '1 1 1 rg' : '0.08 0.13 0.18 rg';

        return "BT /F1 {$size} Tf {$color} {$x} {$y} Td ({$escaped}) Tj ET\n";
    }

    /** @param array<int, string> $pages */
    private static function document(array $pages): string
    {
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
        ];
        $pageReferences = [];

        foreach ($pages as $index => $stream) {
            $pageId = 4 + ($index * 2);
            $contentId = $pageId + 1;
            $pageReferences[] = $pageId.' 0 R';
            $objects[$pageId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 '.self::PAGE_WIDTH.' '.self::PAGE_HEIGHT.'] /Resources << /Font << /F1 3 0 R >> >> /Contents '.$contentId.' 0 R >>';
            $objects[$contentId] = '<< /Length '.strlen($stream).">>\nstream\n{$stream}endstream";
        }

        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $pageReferences).'] /Count '.count($pages).' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0];
        foreach ($objects as $id => $object) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id." 0 obj\n".$object."\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= 'xref'."\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($id = 1; $id <= count($objects); $id++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }
        $pdf .= 'trailer << /Size '.(count($objects) + 1).' /Root 1 0 R >>'."\nstartxref\n{$xref}\n%%EOF";

        return $pdf;
    }
}
