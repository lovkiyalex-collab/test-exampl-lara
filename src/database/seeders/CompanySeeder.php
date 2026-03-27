<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Company::create([
            'name' => Str::random(255),
            'edrpou' => '3705783944',
            'address' => Str::random(255),
        ]);

        Company::create([
            'name' => Str::random(255),
            'edrpou' => '3705783945',
            'address' => Str::random(255),
        ]);

        Company::create([
            'name' => Str::random(255),
            'edrpou' => '3705783946',
            'address' => Str::random(255),
        ]);
    }
}
