<?php
namespace App\Adapters;
use InvalidArgumentException;
class ConventionAdapterFactory {
    public static function make(string $format): ConventionGeneratorInterface {
        return match (strtolower($format)) {
            'pdf' => new PdfGeneratorAdapter(),
            'png' => new PngGeneratorAdapter(),
            'docx', 'word' => new DocxGeneratorAdapter(),
            default => throw new InvalidArgumentException('Unsupported format. Use pdf, png or docx.'),
        };
    }
}
