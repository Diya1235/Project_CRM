<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
//1 manager,3 rep, 1 activity,2 leads
        $manager = User::create([
            'name' => 'Manager',
            'email' => 'manager@test.com',
            'password' => Hash::make('manager'),
            'role' => 'manager',
        ]);

        $rep1 = User::create([
            'name' => 'Amit',
            'email' => 'amit@test.com',
            'password' => Hash::make('amit'),
            'role' => 'rep',
        ]);

        $rep2 = User::create([
            'name' => 'Rahul',
            'email' => 'rahul@test.com',
            'password' => Hash::make('rahul'),
            'role' => 'rep',

        ]);

        $rep3 = User::create([
            'name' => 'Priya',
            'email' => 'priya@gmail.com',
            'role' => 'rep',
            'password'=>Hash::make('priya'),
        ]);

        $lead1 = Lead::create([
            'name' => 'ABC Company',
            'email' => 'abc@test.com',
            'phone' => '9999999999',
            'company' => 'ABC',
            'source' => 'web',
            'status' => 'new',
            'expected_value' => 50000,
            'assigned_to' => $rep1->id,
        ]);

        Activity::create([
            'lead_id' => $lead1->id,
            'user_id' => $rep1->id,
            'type' => 'call',
            'body' => 'Called customer',
            'occurred_at' => now(),
        ]);

        Lead::create([
            'name' => 'XYZ Company',
            'email' => 'xyz@test.com',
            'phone' => '8888888888',
            'company' => 'XYZ',
            'source' => 'referral',
            'status' => 'qualified',
            'expected_value' => 70000,
            'assigned_to' => $rep2->id,

        ]);

        $lead2 = Lead::create([
            'name' => 'MPC Company',
            'email' => 'mpc@test.com',
            'phone' => '9999999999',
            'company' => 'mpc',
            'source' => 'web',
            'status' => 'new',
            'expected_value' => 50000,
            'assigned_to' => $rep3->id,
        ]);
Lead::factory()->count(10)->create();
    }
}
