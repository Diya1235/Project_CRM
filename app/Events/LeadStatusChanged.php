<?php

namespace App\Events;

use App\Models\Lead;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LeadStatusChanged
{
    use Dispatchable, SerializesModels;

    public $lead;
    public $oldStatus;
    public $newStatus;
    public $user;

    public function __construct(
        Lead $lead,
        $oldStatus,
        $newStatus,
        $user
    )
    {
        $this->lead = $lead;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
        $this->user = $user;
    }
}