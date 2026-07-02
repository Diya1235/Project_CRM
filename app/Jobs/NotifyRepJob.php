<?php

namespace App\Jobs;

use App\Models\Lead;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class NotifyRepJob implements ShouldQueue
{
    use Queueable;

   public function __construct(
    public int $leadId
) {}

public function handle(): void
{
    $lead = Lead::find($this->leadId);

    if (! $lead) {
        return;
    }

    Log::info(
        "Lead #{$lead->id} assigned to user {$lead->assigned_to}"
    );
}
}