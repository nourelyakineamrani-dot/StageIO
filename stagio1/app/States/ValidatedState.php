<?php

namespace App\States;

use App\Models\Application;

class ValidatedState implements ApplicationState
{
    public function handle(Application $application): void
    {
        $application->update([
            'status' => 'validated'
        ]);
    }
}