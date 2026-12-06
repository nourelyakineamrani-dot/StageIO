<?php
namespace App\Adapters;
use Barryvdh\DomPDF\Facade\Pdf;
use Imagick;
use RuntimeException;
class PngGeneratorAdapter implements ConventionGeneratorInterface {
    public function generate(string $view, array $data): string {
        if (!extension_loaded('imagick')) {
            throw new RuntimeException('Enable PHP Imagick and PDF/Ghostscript support to export PNG.');
        }
        $pdfContent = Pdf::loadView($view, $data)->output();
        $image = new Imagick();
        $image->setResolution(180, 180);
        $image->readImageBlob($pdfContent);
        $image->setIteratorIndex(0);
        $image->setImageFormat('png');
        $png = $image->getImageBlob();
        $image->clear();
        $image->destroy();
        return $png;
    }
}
