<?php

namespace App\States;

use App\Models\Application;

class AcceptedState implements ApplicationState
{
    public function handle(Application $application): void
    {
        $application->update([
            'status' => 'accepted'
        ]);
    }
}
