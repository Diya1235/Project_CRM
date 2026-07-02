<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Activity;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lead extends Model
{
    //
 use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'source',
        'expected_value',
        'assigned_to',
        'status'
    ];
    public function rep()
    {
        return $this->belongsTo(User::class,'assigned_to');
    }
    public function activities()
{
return $this->hasMany(Activity::class);
}
}
