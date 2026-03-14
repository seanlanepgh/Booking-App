<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Client;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $clients = Client::all();

        foreach ($users as $user) {

            $start = Carbon::now()->startOfWeek()->addHours(9);

            for ($i = 0; $i < 3; $i++) {

                $startTime = $start->copy()->addHours($i * 2);
                $endTime = $startTime->copy()->addHour();

                Booking::create([
                    'title' => 'Client Meeting ' . ($i + 1),
                    'description' => 'Discuss project updates',
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'user_id' => $user->id,
                    'client_id' => $clients->random()->id
                ]);
            }
        }
    }
}
