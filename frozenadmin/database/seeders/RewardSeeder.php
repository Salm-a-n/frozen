<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 
class RewardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $rewards = [
            // 🎯 Instant Wins
            ['type' => 'Instant Win', 'message' => 'Free topping (sprinkles, cookie crumble, gummy bears)'],
            ['type' => 'Instant Win', 'message' => 'Free drizzle (chocolate, caramel, strawberry)'],
            ['type' => 'Instant Win', 'message' => 'Free waffle cone upgrade'],
            ['type' => 'Instant Win', 'message' => 'Mini scoop shot on top'],
            ['type' => 'Instant Win', 'message' => 'Free small drink'],
            ['type' => 'Instant Win', 'message' => 'Double loyalty stamps'],
            ['type' => 'Instant Win', 'message' => '$1 off any order'],
            ['type' => 'Instant Win', 'message' => '$2 off orders $10+'],
            ['type' => 'Instant Win', 'message' => '10% off next visit'],
            ['type' => 'Instant Win', 'message' => '15% off sundaes or shakes'],
            ['type' => 'Instant Win', 'message' => '20% off when you bring a friend'],
            ['type' => 'Instant Win', 'message' => 'BOGO Half-Off — buy one, get one 50% off'],
            ['type' => 'Instant Win', 'message' => 'Happy Hour Unlock — anytime today'],
            ['type' => 'Instant Win', 'message' => 'Mystery Discount (5–20% off)'],

            // 💎 Rare Big Wins
            ['type' => 'Rare Big Win', 'message' => 'Jackpot! 1 Year of Free Ice Cream!'],
            ['type' => 'Rare Big Win', 'message' => 'Grand Prize: Party Pack for 5!'],
            ['type' => 'Rare Big Win', 'message' => 'Exclusive Gold Card – Unlimited toppings for a month!'],

            // 😂 Fun Wins
            ['type' => 'Fun Win', 'message' => 'Better luck next time — but here’s a smile!'],
            ['type' => 'Fun Win', 'message' => 'You’re awesome! Try again tomorrow!'],
            ['type' => 'Fun Win', 'message' => 'Sweet try! Come back for a surprise!'],
        ];

        DB::table('rewards')->insert($rewards);
    }
    }

