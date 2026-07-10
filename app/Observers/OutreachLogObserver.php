<?php

namespace App\Observers;

use App\Models\OutreachLog;
use App\Services\VisitorStatusEngine;

class OutreachLogObserver
{
    public function __construct(private VisitorStatusEngine $statusEngine) {}

    public function created(OutreachLog $log): void
    {
        $this->statusEngine->recompute($log->visitor);
    }

    public function updated(OutreachLog $log): void
    {
        $this->statusEngine->recompute($log->visitor);
    }
}
