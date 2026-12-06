<?php

namespace App\States;

use App\Models\Application;

interface ApplicationState
{
    public function handle(Application $application): void;
}