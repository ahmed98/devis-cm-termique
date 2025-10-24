<?php

namespace App\Service;

use mPDF;

class MpdfService
{
    public function getOutputFromHtml(string $html): string
    {
        $mpdf = new Mpdf();
        $mpdf->WriteHTML($html);
        return $mpdf->Output('', 'S');
    }
}
