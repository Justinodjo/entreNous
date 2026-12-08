<?php

namespace App\Support;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;

/** Génération de QR codes en PHP pur (bacon/bacon-qr-code, sans extension GD ni Imagick). */
class QrCode
{
    /** @return list<list<bool>> matrice des modules (true = module sombre), sans marge */
    public static function matrix(string $text): array
    {
        $matrix = Encoder::encode($text, ErrorCorrectionLevel::M(), 'UTF-8')->getMatrix();
        $rows = [];

        for ($y = 0; $y < $matrix->getHeight(); $y++) {
            $row = [];
            for ($x = 0; $x < $matrix->getWidth(); $x++) {
                $row[] = $matrix->get($x, $y) === 1;
            }
            $rows[] = $row;
        }

        return $rows;
    }

    /** SVG vectoriel pour la page web (net à toutes les tailles). */
    public static function svg(string $text, int $quiet = 2): string
    {
        $rows = self::matrix($text);
        $count = count($rows);
        $size = $count + 2 * $quiet;
        $path = '';

        foreach ($rows as $y => $row) {
            $x = 0;
            while ($x < $count) {
                if (! $row[$x]) {
                    $x++;

                    continue;
                }

                $start = $x;
                while ($x < $count && $row[$x]) {
                    $x++;
                }

                $path .= sprintf('M%d %dh%dv1h-%dz', $start + $quiet, $y + $quiet, $x - $start, $x - $start);
            }
        }

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %1$d %1$d" role="img" aria-label="QR code du pass" shape-rendering="crispEdges"><rect width="%1$d" height="%1$d" fill="#fff"/><path d="%2$s" fill="#111"/></svg>',
            $size,
            $path,
        );
    }

    /** Tableau HTML de cellules pour le PDF : le rendu des images SVG de dompdf est peu fiable, les tableaux le sont. */
    public static function table(string $text, int $cell = 6, int $quiet = 2): string
    {
        $rows = self::matrix($text);
        $count = count($rows);
        $html = '<table align="center" cellspacing="0" cellpadding="0" style="border-collapse:collapse;background:#fff;margin:0 auto">';

        for ($y = -$quiet; $y < $count + $quiet; $y++) {
            $html .= '<tr>';
            for ($x = -$quiet; $x < $count + $quiet; $x++) {
                $dark = $x >= 0 && $y >= 0 && $x < $count && $y < $count && $rows[$y][$x];
                $html .= '<td style="width:'.$cell.'px;height:'.$cell.'px;padding:0;font-size:0;line-height:0;background:'.($dark ? '#111' : '#fff').'"></td>';
            }
            $html .= '</tr>';
        }

        return $html.'</table>';
    }
}