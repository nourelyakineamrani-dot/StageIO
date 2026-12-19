<?php

namespace App\Adapters;

use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class PdfGeneratorAdapter implements ConventionDocumentAdapter
{
    public function generate(array $data): Response
    {
        $pdf = Pdf::loadView('conventions.template', [
            'convention' => $data
        ]);

        return response(
            $pdf->output(),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="convention.pdf"'
            ]
        );
    }
}
