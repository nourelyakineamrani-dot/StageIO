<?php

namespace App\Builders;

class StudentCVBuilder
{
    private array $attributes = [];

    public function __construct(array $existingData = [])
    {
        $this->attributes = $existingData;
    }

    public function withUniversity(mixed $value): self
    {
        $this->attributes['university'] = $value;
        return $this;
    }

    public function withSpeciality(mixed $value): self
    {
        $this->attributes['speciality'] = $value;
        return $this;
    }

    public function withLevel(mixed $value): self
    {
        $this->attributes['level'] = $value;
        return $this;
    }

    public function withPhone(mixed $value): self
    {
        $this->attributes['phone'] = $value;
        return $this;
    }

    public function withGithubLink(mixed $value): self
    {
        $this->attributes['github_link'] = $value;
        return $this;
    }

    public function withPortfolioLink(mixed $value): self
    {
        $this->attributes['portfolio_link'] = $value;
        return $this;
    }

    public function withProjects(mixed $value): self
    {
        $this->attributes['projects'] = $value;
        return $this;
    }

    public function build(): array
    {
        return $this->attributes;
    }
}
