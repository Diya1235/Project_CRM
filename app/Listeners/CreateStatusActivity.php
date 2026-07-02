<?php

namespace App\Listeners;

use App\Events\LeadStatusChanged;
use App\Models\Activity;

class CreateStatusActivity
{

    public function handle(
        LeadStatusChanged $event
    )
    {

        Activity::create([

            'lead_id'=>$event->lead->id,

            'user_id'=>$event->user->id,

            'type'=>'note',

            'body'=>
            "Status changed from "
            .$event->oldStatus.
            " to "
            .$event->newStatus,

            'occurred_at'=>now()

        ]);

    }
}