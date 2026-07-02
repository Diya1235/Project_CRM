<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;


class LeadPolicy
{


public function view(
User $user,
Lead $lead
)
{

return 
$user->role == 'manager'
||
$lead->assigned_to == $user->id;

}



public function update(
User $user,
Lead $lead
)
{

return 
$user->role == 'manager'
||
$lead->assigned_to == $user->id;

}



public function delete(
User $user,
Lead $lead
)
{

return $user->role == 'manager';

}


}