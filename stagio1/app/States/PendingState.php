<?php

namespace App\States;

use App\Models\Application;

class PendingState implements ApplicationState
{
    public function handle(Application $application): void
    {
        $application->update([
            'status' => 'pending'
        ]);
    }
}
