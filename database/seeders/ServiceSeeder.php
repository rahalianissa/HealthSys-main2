<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            'Cardiologie',
            'Dentaire',
            'Pédiatrie',
            'Gynécologie',
            'Ophtalmologie',
            'Dermatologie',
            'Neurologie',
            'Orthopédie',
            'Psychiatrie',
            'Urgences'
        ];

        foreach ($services as $service) {
            Service::create(['nom' => $service]);
        }
    }
}
