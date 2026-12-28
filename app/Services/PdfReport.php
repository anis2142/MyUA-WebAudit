<?php

namespace App\Services;

class PdfReport
{
    public function download(string $view, array $data, string $filename, bool $landscape = false)
    {
        abort_unless(class_exists(\Dompdf\Dompdf::class),503,'PDF dependency is missing. Run composer require dompdf/dompdf:^3.1 in the project terminal.');
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        $pdf = new \Dompdf\Dompdf($options);
        $pdf->loadHtml(view($view,$data)->render(),'UTF-8');
        $pdf->setPaper('A4',$landscape?'landscape':'portrait');
        $pdf->render();
        return response($pdf->output(),200,['Content-Type'=>'application/pdf','Content-Disposition'=>'attachment; filename="'.$filename.'"','Cache-Control'=>'private, no-store']);
    }
}
