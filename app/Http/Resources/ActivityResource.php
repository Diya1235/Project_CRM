<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class ActivityResource extends JsonResource
{

public function toArray(Request $request): array
{

return [

'id'=>$this->id,


'type'=>$this->type,


'body'=>$this->body,


'occurred_at'=>$this->occurred_at,


'logged_by'=>
new UserResource(
$this->whenLoaded('user')
)

];

}

}