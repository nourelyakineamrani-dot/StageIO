<?php

namespace App\States;

use App\Models\Application;

class ApplicationStateContext
{
    private ApplicationState $state;

    public function __construct(ApplicationState $state)
    {
        $this->state = $state;
    }

    public function setState(ApplicationState $state): void
    {
        $this->state = $state;
    }

    public function apply(Application $application): void
    {
        $this->state->handle($application);
    }
}
