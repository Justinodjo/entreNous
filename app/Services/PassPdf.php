<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;

/** Transforme le HTML du pass en PDF (dompdf, polices DejaVu fournies : accents et « · » corrects). */
class PassPdf
{
    public static function render(string $html): string
    {
        $temp = storage_path('app/dompdf');

        if (! is_dir($temp)) {
            @mkdir($temp, 0775, true);
        }

        $options = new Options;
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);
        $options->set('chroot', base_path());

        if (is_dir($temp) && is_writable($temp)) {
            $options->set('tempDir', $temp);
        }

        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->render();

        return $dompdf->output();
    }
}