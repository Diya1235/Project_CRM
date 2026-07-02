<?php

namespace App\Http\Controllers\Api;

use App\Events\LeadStatusChanged;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use App\Http\Resources\LeadResource;
use App\Models\Lead;
use Illuminate\Http\Request;
use App\Jobs\NotifyRepJob;

class LeadController extends Controller
{
    public function index(Request $request)
    {

        $user = auth()->user();

        $query = Lead::with([
            'rep',
            'activities',
        ]);

        if ($user->role == 'rep') {
            $query->where(
                'assigned_to',
                $user->id
            );
        }

        $query->when(
            $request->status,
            fn ($q) => $q->where(
                'status',
                $request->status
            )
        );

        $query->when(
            $request->source,
            fn ($q) => $q->where(
                'source',
                $request->source
            )
        );

        $query->when(
            $request->assigned_to,
            fn ($q) => $q->where(
                'assigned_to',
                $request->assigned_to
            )
        );

        if ($request->search) {

            $query->where(function ($q) use ($request) {

                $q->where(
                    'name',
                    'like',
                    "%{$request->search}%"
                )
                    ->orWhere(
                        'email',
                        'like',
                        "%{$request->search}%"
                    )
                    ->orWhere(
                        'company',
                        'like',
                        "%{$request->search}%"
                    );

            });

        }

        $sort = $request->sort ?? 'created_at';
        $order = $request->order ?? 'desc';

        if (in_array($sort, ['created_at', 'expected_value'])) {
            $query->orderBy($sort, $order);
        }

        return LeadResource::collection(
            $query->paginate(
                $request->get('per_page', 10)
            )
        );

    }

    public function store(StoreLeadRequest $request)
    {

        $data = $request->validated();

$data['status'] = 'new';

$lead = Lead::create($data);

NotifyRepJob::dispatch($lead->id);

return response()->json($lead, 201);
        return (new LeadResource($lead))
            ->response()
            ->setStatusCode(201);

    }

    public function show(Lead $lead)
    {

        $this->authorize(
            'view',
            $lead
        );

        $lead->load([
            'rep',
            'activities.user',
        ]);

        return new LeadResource($lead);

    }

    public function update(
        UpdateLeadRequest $request,
        Lead $lead
    ) {

        $oldStatus = $lead->status;

        $this->authorize(
            'update',
            $lead
        );

        if (
            in_array(
                $request->status,
                [
                    'won',
                    'lost',
                ]
            )
            &&
            $lead->activities()->count() == 0 // counting lead activities,if its 0,it wont allow them to change status.
        ) {

            return response()->json([

                'message' => 'Activity required before closing lead',

            ], 422);

        }

        $lead->update(
            $request->validated()
        );

        event(new LeadStatusChanged(
            $lead,
            $oldStatus,
            $lead->status,
            auth()->user()
        ));

        return new LeadResource($lead);

    }

    public function assign(
        Request $request,
        Lead $lead
    ) {

        if (
            auth()->user()->role != 'manager'
        ) {

            return response()->json([
                'message' => 'Only manager can assign',
            ], 403);

        }

        $request->validate([

            'assigned_to' => 'required|exists:users,id',

        ]);

        $lead->update([

            'assigned_to' => $request->assigned_to,

        ]);

        return new LeadResource($lead);

    }
}
