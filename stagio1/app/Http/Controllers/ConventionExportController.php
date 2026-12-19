<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Adapters\PdfGeneratorAdapter;
use App\Adapters\PngGeneratorAdapter;
use App\Adapters\DocxGeneratorAdapter;
use Symfony\Component\HttpFoundation\Response;

class ConventionExportController extends Controller
{
    public function export(Request $request): Response
    {
        $validated = $request->validate([
            'format' => 'required|in:pdf,png,docx',
            'student_name' => 'nullable|string',
            'company_name' => 'nullable|string',
            'internship_title' => 'nullable|string',
        ]);

        $format = $validated['format'];

        $adapters = [
            'pdf' => new PdfGeneratorAdapter(),
            'png' => new PngGeneratorAdapter(),
            'docx' => new DocxGeneratorAdapter(),
        ];

        $adapter = $adapters[$format];

        return $adapter->generate($validated);
    }
}
