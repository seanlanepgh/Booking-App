<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $clients = [
            ['name' => 'Wayne Enterprises'],
            ['name' => 'Stark Industries'],
            ['name' => 'Umbrella Corporation']
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}
