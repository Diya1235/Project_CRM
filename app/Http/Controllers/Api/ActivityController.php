<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Activity;
use App\Http\Requests\StoreActivityRequest;
use App\Http\Resources\ActivityResource;



class ActivityController extends Controller
{


public function store(
StoreActivityRequest $request,
Lead $lead
)
{


$this->authorize(
'update',
$lead
);



$data = $request->validated();



$data['lead_id']=$lead->id;

$data['user_id']=auth()->id();



$data['occurred_at']
=
$data['occurred_at']
??
now();




$activity = Activity::create($data);



return (new ActivityResource($activity))
->response()
->setStatusCode(201);



}



}