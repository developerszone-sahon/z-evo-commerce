<?php

namespace Database\Seeders;

use App\Models\VisitorMaster;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VisitorsMasterDemoSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        for ($i = 0; $i < 10; $i++) {
            VisitorMaster::create([
                'visitor_id' => (string) Str::uuid(),
                'ip' => $faker->ipv4(),
                'user_agent' => $faker->userAgent(),
                'country' => $faker->country(),
                'city' => $faker->city(),
                'isp' => $faker->company(),
                'status' => 1,
                'user_id' => null,
            ]);
        }
    }
}
