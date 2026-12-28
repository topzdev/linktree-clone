<?php

namespace Database\Seeders;

use App\Models\Socials;
use Illuminate\Database\Seeder;

class SocialsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Socials::insert([
            [
                "social_id" => "facebook",
                "value" => "https://www.facebook.com/example",
                "user_id" => 1
            ],
            [
                "social_id" => "instagram",
                "value" => "@example",
                "user_id" => 1
            ],
            [
                "social_id" => "youtube",
                "value" => "https://www.youtube.com/watch?v=dQw4w9WgXcQ",
                "user_id" => 1
            ]
        ]);
    }
}
