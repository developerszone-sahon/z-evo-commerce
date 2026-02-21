<?php

namespace Database\Seeders;

use App\Models\EventLog;
use App\Models\VisitorMaster;
use Illuminate\Database\Seeder;

class EventLogsDemoSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        $visitors = VisitorMaster::query()->pluck('visitor_id')->all();
        if (count($visitors) === 0) {
            return;
        }

        $allowed = [
            'PageView',
            'AddToCart',
            'BeginCheckout',
            'Purchase',
            'FakeOrderAttempt',
        ];

        $now = now();
        $rows = [];

        for ($i = 0; $i < 60; $i++) {
            $rows[] = [
                'visitor_id' => $faker->randomElement($visitors),
                'event_name' => $faker->randomElement($allowed),
                'url' => $faker->url(),
                'event_time' => $faker->dateTimeBetween('-7 days', 'now'),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        EventLog::insert($rows);
    }
}
