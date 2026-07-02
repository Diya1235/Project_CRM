<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class LeadResource extends JsonResource
{

public function toArray(Request $request): array
{

return [

'id' => $this->id,

'name' => $this->name,

'email' => $this->email,

'phone' => $this->phone,

'company' => $this->company,


'source' => $this->source,

'status' => $this->status,


'expected_value' =>
$this->expected_value,


'assigned_rep' =>
new UserResource(
$this->whenLoaded('rep')
),


'activities' =>
ActivityResource::collection(
$this->whenLoaded('activities')
),


'created_at'=>$this->created_at

];

}

}