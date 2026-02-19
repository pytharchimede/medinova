<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Hospital;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Génération code hôpital automatique
        $cityCode = 'ABI';
        $sequence = str_pad(Hospital::count() + 1, 3, '0', STR_PAD_LEFT);
        $hospitalCode = "CHU-{$cityCode}-{$sequence}";

        $hospital = Hospital::firstOrCreate(
            ['name' => 'CHU Abidjan'],

            [
                'code' => $hospitalCode
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'amani_ulrich@outlook.fr'],
            [
                'name' => 'Ulrich Amani',
                'password' => Hash::make('@Succes2019'),
                'hospital_id' => $hospital->id,
            ]
        );

        if (method_exists($user, 'assignRole')) {
            $user->assignRole('SuperAdmin');
        }
    }
}
