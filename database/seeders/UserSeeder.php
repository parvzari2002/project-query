<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class UserSeeder extends Seeder
{


    public function run(): void
    {
        $json = File::get(database_path('json/users.json'));
        $users = json_decode($json, true);

        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'] ?? null,
                'age' => $user['age'],
                'city' => $user['city'],
            ]);
        }
    }
}
