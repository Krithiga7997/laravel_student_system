<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Hod;

class HodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        // Hod::create([
        //     'name' => 'CSE HOD',
        //     'email' => 'csehod@gmail.com',
        //     'department' => 'CSE',
        //     'password' => bcrypt('hod123')
        // ]);

        Hod::create([
            'name' => 'ECE HOD',
            'email' => 'ecehod@college.edu',
            'department'  => 'ECE',
            'password' => bcrypt('hod123')
        ]);

        Hod::create([
            'name' => 'MECH HOD',
            'email' => 'ithod@college.edu',
            'department' => 'IT',
            'password' => bcrypt('hod123')
        ]);
    }
}
