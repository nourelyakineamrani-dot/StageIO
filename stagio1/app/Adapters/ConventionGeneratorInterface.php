<?php
namespace App\Adapters;
interface ConventionGeneratorInterface {
    public function generate(string $view, array $data): string;
}
