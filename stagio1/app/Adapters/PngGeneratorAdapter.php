<?php

namespace App\Adapters;

use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class PngGeneratorAdapter implements ConventionDocumentAdapter
{
    public function generate(array $data): Response
    {
        $pdf = Pdf::loadView('conventions.template', [
            'convention' => $data
        ]);

        $image = new \Imagick();

        $image->setResolution(150, 150);
        $image->readImageBlob($pdf->output());

        $image->setIteratorIndex(0);
        $image->setImageFormat('png');

        $png = $image->getImageBlob();

        $image->clear();
        $image->destroy();

        return response(
            $png,
            200,
            [
                'Content-Type' => 'image/png',
                'Content-Disposition' => 'attachment; filename="convention.png"'
            ]
        );
    }
}
