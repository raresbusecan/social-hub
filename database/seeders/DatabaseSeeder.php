<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    $categories = [
        ['name' => 'Sports', 'slug' => 'sports', 'icon' => 'fa-futbol', 'color' => '#F59E0B'],
        ['name' => 'Music', 'slug' => 'music', 'icon' => 'fa-music', 'color' => '#EC4899'],
        ['name' => 'Tech', 'slug' => 'tech', 'icon' => 'fa-laptop-code', 'color' => '#3B82F6'],
        ['name' => 'Food', 'slug' => 'food', 'icon' => 'fa-utensils', 'color' => '#10B981'],
        ['name' => 'Outdoors', 'slug' => 'outdoors', 'icon' => 'fa-mountain', 'color' => '#14B8A6'],
        ['name' => 'Art', 'slug' => 'art', 'icon' => 'fa-palette', 'color' => '#A855F7'],
        ['name' => 'Gaming', 'slug' => 'gaming', 'icon' => 'fa-gamepad', 'color' => '#6366F1'],
        ['name' => 'Wellness', 'slug' => 'wellness', 'icon' => 'fa-spa', 'color' => '#06B6D4'],
    ];
    foreach ($categories as $c) {
        Category::firstOrCreate(['slug' => $c['slug']], $c);
    }

    User::firstOrCreate(
        ['email' => 'demo@activitio.test'],
        [
            'name' => 'Demo User',
            'password' => Hash::make('password'),
            'bio' => 'Just here to meet cool people and try new things.',
            'location' => 'Lisbon, Portugal',
        ]
    );

    // ── Activități de test ──────────────────────────────────────────
    $categoryIds = \App\Models\Category::pluck('id')->toArray();
    $userIds     = \App\Models\User::pluck('id')->toArray();

    $activities = [
        ['title' => 'Football in the park',      'description' => 'Friendly football match. Bring boots and water!',                        'location' => 'Central Park, Lisbon',      'max_participants' => 22],
        ['title' => 'Morning run',               'description' => 'Easy 5-10km run at sunrise. All paces welcome.',                         'location' => 'Parque das Nações, Lisbon', 'max_participants' => 20],
        ['title' => 'React workshop',            'description' => 'Learn React from scratch: hooks, context, and practical projects.',       'location' => 'Online (Zoom)',             'max_participants' => 30],
        ['title' => 'Board game night',          'description' => 'Catan, Ticket to Ride and more. Everyone welcome!',                      'location' => 'The Pawn Café, Lisbon',     'max_participants' => 12],
        ['title' => 'Sushi cooking class',       'description' => 'Learn to make sushi with an experienced chef. Ingredients included.',    'location' => 'Studio Kitchen, Porto',     'max_participants' => 8],
        ['title' => 'Jazz in the garden',        'description' => 'Live jazz at the Museum garden. Bring blankets and good vibes.',         'location' => 'Art Museum, Porto',         'max_participants' => 100],
        ['title' => 'Acrylic painting',          'description' => 'Beginner-friendly painting workshop. All materials provided.',           'location' => 'Creative Studio, Lisbon',   'max_participants' => 10],
        ['title' => 'Guitar jam session',        'description' => 'Know a few chords? Come improvise and have fun.',                        'location' => 'Rehearsal Room, Lisbon',    'max_participants' => 6],
        ['title' => 'Hiking trip',               'description' => 'Easy hike with panoramic views. Carpooling from city center.',           'location' => 'Serra da Arrábida',         'max_participants' => 18],
        ['title' => 'CS2 LAN Party',             'description' => 'Bring your laptop, we bring the speed. Friendly CS2 tournament.',       'location' => 'GameZone, Lisbon',          'max_participants' => 16],
        ['title' => 'Yoga in the park',          'description' => 'Yoga session for all levels. Bring your mat.',                          'location' => 'Jardim da Estrela, Lisbon', 'max_participants' => 25],
        ['title' => 'Street food tour',          'description' => 'Explore the best street food spots in the city together.',              'location' => 'Mercado da Ribeira, Lisbon','max_participants' => 14],
    ];

    foreach ($activities as $act) {
        \App\Models\Activity::create([
            'creator_id'      => $userIds[array_rand($userIds)],
            'category_id'     => $categoryIds[array_rand($categoryIds)],
            'title'           => $act['title'],
            'description'     => $act['description'],
            'location'        => $act['location'],
            'max_participants' => $act['max_participants'],
            'starts_at'       => now()->addDays(rand(1, 60))->addHours(rand(8, 20)),
            'created_at'      => now()->subHours(rand(1, 72)),
            'updated_at'      => now(),
        ]);
    }
    }
}


