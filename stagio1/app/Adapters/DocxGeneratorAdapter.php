<?php
namespace App\Adapters;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
class DocxGeneratorAdapter implements ConventionGeneratorInterface {
    public function generate(string $view, array $data): string {
        $word = new PhpWord();
        $section = $word->addSection();
        $section->addTitle('Convention de stage', 1);
        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '999999', 'cellMargin' => 100]);
        $labels = [
            'internship_id' => 'Internship ID', 'student_name' => 'Student name',
            'student_email' => 'Student email', 'student_university' => 'University',
            'student_speciality' => 'Speciality', 'student_level' => 'Level',
            'student_phone' => 'Phone', 'company_name' => 'Company',
            'company_location' => 'Company location', 'offer_title' => 'Internship title',
            'offer_description' => 'Description', 'internship_type' => 'Internship type',
            'wilaya' => 'Wilaya', 'start_date' => 'Start date', 'end_date' => 'End date',
            'validation_date' => 'Validation date', 'generated_date' => 'Generated date'
        ];
        foreach ($labels as $key => $label) {
            $table->addRow();
            $table->addCell(3000)->addText($label, ['bold' => true]);
            $table->addCell(7000)->addText((string)($data[$key] ?? ''));
        }
        $section->addTextBreak();
        $section->addText('Signatures: Student __________________   Company __________________');
        $tmp = tempnam(sys_get_temp_dir(), 'convention_docx_');
        IOFactory::createWriter($word, 'Word2007')->save($tmp);
        $content = file_get_contents($tmp);
        @unlink($tmp);
        return $content;
    }
}
