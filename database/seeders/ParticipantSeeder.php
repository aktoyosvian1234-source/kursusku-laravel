<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Participant;

class ParticipantSeeder extends Seeder
{
    public function run(): void
    {
        $participants = [
            [
                'name' => 'Andi Pratama',
                'email' => 'andi.pratama@example.com',
                'phone' => '081234567801',
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti.rahmawati@example.com',
                'phone' => '081234567802',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'phone' => '081234567803',
            ],
            [
                'name' => 'Dewi Anggraini',
                'email' => 'dewi.anggraini@example.com',
                'phone' => '081234567804',
            ],
            [
                'name' => 'Rizky Maulana',
                'email' => 'rizky.maulana@example.com',
                'phone' => '081234567805',
            ],
        ];

        foreach ($participants as $participant) {
            Participant::updateOrCreate(
                ['email' => $participant['email']],
                $participant
            );
        }
    }
}
