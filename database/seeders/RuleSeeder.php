<?php

namespace Database\Seeders;

use App\Models\Rule;
use Illuminate\Database\Seeder;

class RuleSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            [
                'rule_number' => 1,
                'title' => 'Perish-able',
                'body' => "When you change your mind about purchasing an item that you took from a refrigerated area, you need to get that out of your cart ASAP. Don't bring it back to where you took it from. You need to make sure it's actively going bad so nobody else can buy it. Assert dominance.",
                'field_note' => 'For best effect, place with like colors.',
                'department' => 'Dairy / Frozen',
                'photo_path' => 'rules/rule-001.jpg',
            ],
            [
                'rule_number' => 2,
                'title' => 'What List?',
                'body' => 'Do not, under any circumstances, commit to buying only what is on your list. A clean linen candle or an artisanal jar of mustard will inevitably whisper to you - not as a sales pitch, but as an undeniable necessity. To resist is to deny the true spirit of retail.',
                'field_note' => '6 more hours to sell this stuff full price',
                'field_note_label' => 'Insider Tip',
                'department' => 'Home & Impulse',
                'photo_path' => 'rules/rule-002.jpg',
            ],
            [
                'rule_number' => 3,
                'title' => 'Produce Cross-Merchandising Mandate',
                'body' => "Don't come to my produce department with instant boxed dinner. Drop it right now and take some apples. You're welcome.",
                'field_note' => 'Now where was I?',
                'field_note_label' => 'Log History',
                'department' => 'Produce',
                'photo_path' => 'rules/rule-003.jpg',
            ],
            [
                'rule_number' => 4,
                'title' => 'Apparel Relocation Initiative',
                'body' => "Where's Waldo? Somewhere nearby a customer searches the rack for their perfect outfit for back to school. They can't find it because it's currently in produce. Don't forget to check everywhere. You're getting warmer.",
                'field_note' => null,
                'department' => 'Produce / Apparel',
                'photo_path' => 'rules/rule-004.jpg',
            ],
            [
                'rule_number' => 5,
                'title' => 'Unguided Cart Resiliency Study',
                'body' => 'Estimate the time to discovery of cart abandonment by considering the section of the store. This example demonstrates the Grocery Entrance area. 10 minutes tops.',
                'field_note' => 'You might find the contents of the cart grow anyway.',
                'department' => 'Front End / Grocery Entrance',
                'photo_path' => 'rules/rule-005.jpg',
            ],
            [
                'rule_number' => 6,
                'title' => 'Premature Exit Containment',
                'body' => 'If a rogue product is trying to reach the exit before its time, play along for a while. Let it ride the cart full of hope before you dump it curbside in frozen. Lesson learned.',
                'field_note' => 'The grass is always greener...',
                'department' => 'Frozen / Beverage Transit',
                'photo_path' => 'rules/rule-006.jpg',
            ],
            [
                'rule_number' => 7,
                'title' => 'Surplus Snack Re-Certification',
                'body' => "You're headed for check out when the text came through. Dinner plans are back on. Make sure to leave surplus items with the produce team to be weighed for re-certification.",
                'field_note' => 'Please confirm total weight 1.0 lbs. (Tolerance +/- 0.5 lbs)',
                'field_note_label' => 'QA Calibration Note',
                'department' => 'Produce / Scale Calibration',
                'photo_path' => 'rules/rule-007.jpg',
            ],
        ];

        foreach ($rules as $rule) {
            Rule::updateOrCreate(
                ['rule_number' => $rule['rule_number']],
                $rule
            );
        }
    }
}