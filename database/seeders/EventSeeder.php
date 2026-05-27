<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Seat;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        if (Event::exists()) {
            return;
        }

        $event = Event::create([
            'name' => 'Aurora Live Music Night',
            'description' => 'An immersive evening of smooth beats, live performers, and premium seating in a climate-controlled venue.',
            'venue' => 'Skyline Theater',
            'starts_at' => now()->addWeeks(2)->setHour(19)->setMinute(0),
            'ends_at' => now()->addWeeks(2)->setHour(22)->setMinute(0),
            'ticket_price_cents' => 5500,
        ]);

        $prices = ['A' => 9000, 'B' => 7500, 'C' => 6500, 'D' => 5500];

        foreach (['A', 'B', 'C', 'D'] as $row) {
            for ($number = 1; $number <= 10; $number++) {
                Seat::create([
                    'event_id' => $event->id,
                    'row' => $row,
                    'number' => $number,
                    'label' => sprintf('%s%s', $row, $number),
                    'price_cents' => $prices[$row],
                    'status' => 'available',
                ]);
            }
        }
    }
}
