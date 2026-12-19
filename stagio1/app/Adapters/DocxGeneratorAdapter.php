<?php

namespace App\Adapters;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Symfony\Component\HttpFoundation\Response;

class DocxGeneratorAdapter implements ConventionDocumentAdapter
{
    public function generate(array $data): Response
    {
        $word = new PhpWord();

        $section = $word->addSection();

        $section->addTitle('Internship Agreement', 1);

        $section->addText(
            'Student: ' . ($data['student_name'] ?? '')
        );

        $section->addText(
            'Company: ' . ($data['company_name'] ?? '')
        );

        $section->addText(
            'Internship Title: ' . ($data['internship_title'] ?? '')
        );

        $tempFile = tempnam(sys_get_temp_dir(), 'convention_');

        IOFactory::createWriter($word, 'Word2007')
            ->save($tempFile);

        $content = file_get_contents($tempFile);

        unlink($tempFile);

        return response(
            $content,
            200,
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'Content-Disposition' =>
                    'attachment; filename="convention.docx"'
            ]
        );
    }
}
