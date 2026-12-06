<?php
namespace App\Adapters;
use Barryvdh\DomPDF\Facade\Pdf;
class PdfGeneratorAdapter implements ConventionGeneratorInterface {
    public function generate(string $view, array $data): string {
        return Pdf::loadView($view, $data)->output();
    }
}
