<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Lead;
use App\Models\User;

class Activity extends Model
{
    protected $fillable = [
        'lead_id',
        'user_id',
        'type',
        'body',
        'occurred_at',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
     public function user()
    {
        return $this->belongsTo(User::class);
    }
}
