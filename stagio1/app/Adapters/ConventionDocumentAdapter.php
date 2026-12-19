<?php

namespace App\Adapters;

use Symfony\Component\HttpFoundation\Response;

interface ConventionDocumentAdapter
{
    public function generate(array $data): Response;
}
