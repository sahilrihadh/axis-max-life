<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    public function run()
    {
        $branches = [
            ['branch_code' => 'AXIS001', 'branch_name' => 'Mumbai Main'],
            ['branch_code' => 'AXIS002', 'branch_name' => 'Delhi Central'],
            ['branch_code' => 'AXIS003', 'branch_name' => 'Bangalore'],
            ['branch_code' => 'AXIS004', 'branch_name' => 'Chennai'],
            ['branch_code' => 'AXIS005', 'branch_name' => 'Kolkata'],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }
    }
}
