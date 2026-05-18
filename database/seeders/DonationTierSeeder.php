<?php

namespace Database\Seeders;

use App\Models\DonationTier;
use Illuminate\Database\Seeder;

class DonationTierSeeder extends Seeder
{
    public function run(): void
    {
        $tiers = [
            [
                'label' => 'Every Dollar Counts',
                'amount' => 10.00,
                'description' => 'A small but meaningful contribution to help youth in need.',
                'order' => 1,
                'is_active' => true,
                'frequency_supported' => ['one_time', 'monthly', 'annually'],
            ],
            [
                'label' => 'Make a Difference',
                'amount' => 25.00,
                'description' => 'Help provide essential resources for our programs.',
                'order' => 2,
                'is_active' => true,
                'frequency_supported' => ['one_time', 'monthly', 'quarterly', 'annually'],
            ],
            [
                'label' => 'Champion of Change',
                'amount' => 50.00,
                'description' => 'Become a champion for youth empowerment and opportunity.',
                'order' => 3,
                'is_active' => true,
                'frequency_supported' => ['one_time', 'monthly', 'quarterly', 'annually'],
            ],
            [
                'label' => 'Community Hero',
                'amount' => 100.00,
                'description' => 'Your generosity makes a lasting impact in our community.',
                'order' => 4,
                'is_active' => true,
                'frequency_supported' => ['one_time', 'monthly', 'quarterly', 'annually'],
            ],
            [
                'label' => 'Major Supporter',
                'amount' => 250.00,
                'description' => 'A significant investment in the future of our youth.',
                'order' => 5,
                'is_active' => true,
                'frequency_supported' => ['one_time', 'quarterly', 'annually'],
            ],
            [
                'label' => 'Platinum Benefactor',
                'amount' => 500.00,
                'description' => 'The highest tier of giving — an extraordinary commitment to our mission.',
                'order' => 6,
                'is_active' => true,
                'frequency_supported' => ['one_time', 'annually'],
            ],
        ];

        foreach ($tiers as $tier) {
            DonationTier::firstOrCreate(
                ['label' => $tier['label']],
                $tier
            );
        }
    }
}
