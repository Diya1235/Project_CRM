<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
class ReportController extends Controller
{
    public function performance()
    {

        $user = auth()->user();

        $query = User::where(
            'role',
            'rep'
        )
            ->withCount([
                'leads',
                'activities',
            ])
            ->withSum(
                'leads',
                'expected_value'
            );

        if ($user->role == 'rep') {

            $query->where(
                'id',
                $user->id
            );

        }

        return response()->json(
            $query->get()
        );

    }
}
