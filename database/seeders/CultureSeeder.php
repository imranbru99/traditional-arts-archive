<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Puthandu and Vishu'],
            [
                'title' => 'Puthandu and Vishu',
                'happened_on' => '14 April 2026',
                'place' => 'Tamil Nadu and Kerala',
                'summary' => 'Tamil and Malayalam new years on the same solar day, with different tables: the kani viewing in Kerala, the mango-leaf toranam in Tamil homes.',
                'practice' => 'Do not merge the menus.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Durga Puja'],
            [
                'title' => 'Durga Puja',
                'happened_on' => '16–21 October 2026',
                'place' => 'Bengal',
                'summary' => 'Shashthi on the 16th through the Bengal visarjan on the 21st, in the New Delhi listing of the Bengal calendar.',
                'practice' => 'The pandal is a neighbourhood. Vijaya is the greeting after the immersion.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Diwali'],
            [
                'title' => 'Diwali',
                'happened_on' => '8 November 2026',
                'place' => 'India and the diaspora',
                'summary' => 'Lakshmi puja on Sunday 8 November in the New Delhi panchang. Dhanteras is the 6th. Chhoti Diwali is the 7th. Kali Puja is the same night in Bengal.',
                'practice' => 'Oil lamps, not a single national firework law. Check the city\'s ban.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A raga hour'],
            [
                'title' => 'A raga hour',
                'happened_on' => 'Time of day',
                'place' => 'Hindustani and Carnatic',
                'summary' => 'A raga belongs to a time and a system. Hindustani and Carnatic are not one scale.',
                'practice' => 'Write the raga, the tala, and the gharana or the composer. Do not upload the recording.',
                'source' => 'Music practice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ganga aarti'],
            [
                'title' => 'Ganga aarti',
                'happened_on' => 'Dusk',
                'place' => 'Varanasi and Haridwar',
                'summary' => 'Lamps at the river. The two cities do not hold the same gathering.',
                'practice' => 'Name the ghat.',
                'source' => 'Public rite',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Alpana and kolam'],
            [
                'title' => 'Alpana and kolam',
                'happened_on' => 'Drawn at dawn',
                'place' => 'Bengal and Tamil homes',
                'summary' => 'Rice-flour drawings at the door. The motif is regional.',
                'practice' => 'Use powder on the ground, not paint on a neighbour\'s step.',
                'source' => 'House craft',
            ]
        );
    }
}
