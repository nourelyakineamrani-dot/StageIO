<?php

namespace App\Builders;

class StudentCVBuilder
{
    private array $attributes = [];

    public function __construct(array $existingData = [])
    {
        $this->attributes = $existingData;
    }

    public function withUniversity($value): self
    {
        $this->attributes['university'] = $value;
        return $this;
    }

    public function withSpeciality($value): self
    {
        $this->attributes['speciality'] = $value;
        return $this;
    }

    public function withLevel($value): self
    {
        $this->attributes['level'] = $value;
        return $this;
    }

    public function withPhone($value): self
    {
        $this->attributes['phone'] = $value;
        return $this;
    }

    public function withGithubLink($value): self
    {
        $this->attributes['github_link'] = $value;
        return $this;
    }

    public function withPortfolioLink($value): self
    {
        $this->attributes['portfolio_link'] = $value;
        return $this;
    }

    public function withProjects($value): self
    {
        $this->attributes['projects'] = $value;
        return $this;
    }

    public function build(): array
    {
        return $this->attributes;
    }
}

