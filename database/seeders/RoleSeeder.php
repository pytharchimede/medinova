<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // === PERMISSIONS MÉTIER ===
        $permissions = [

            // Patients
            'view patients',
            'create patients',
            'edit patients',
            'delete patients',

            // Consultations
            'view consultations',
            'create consultations',
            'edit consultations',
            'delete consultations',

            // Hospitalisations
            'manage hospitalisations',

            // Imagerie
            'manage imaging',

            // Laboratoire
            'manage lab',

            // Administration
            'manage users',
            'manage roles',
            'manage hospitals',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // === RÔLES ===
        $superAdmin = Role::firstOrCreate(['name' => 'SuperAdmin']);
        $adminCHU = Role::firstOrCreate(['name' => 'AdminCHU']);
        $medecin = Role::firstOrCreate(['name' => 'Medecin']);
        $infirmier = Role::firstOrCreate(['name' => 'Infirmier']);
        $laborantin = Role::firstOrCreate(['name' => 'Laborantin']);
        $radiologue = Role::firstOrCreate(['name' => 'Radiologue']);
        $accueil = Role::firstOrCreate(['name' => 'Accueil']);

        // === ASSIGNATION PERMISSIONS ===

        // SuperAdmin → TOUT
        $superAdmin->givePermissionTo(Permission::all());

        // Admin CHU
        $adminCHU->givePermissionTo([
            'view patients',
            'create patients',
            'edit patients',
            'view consultations',
            'create consultations',
            'edit consultations',
            'manage hospitalisations',
            'manage users',
        ]);

        // Médecin
        $medecin->givePermissionTo([
            'view patients',
            'create patients',
            'view consultations',
            'create consultations',
            'edit consultations',
        ]);

        // Infirmier
        $infirmier->givePermissionTo([
            'view patients',
            'view consultations',
        ]);

        // Laborantin
        $laborantin->givePermissionTo([
            'manage lab'
        ]);

        // Radiologue
        $radiologue->givePermissionTo([
            'manage imaging'
        ]);

        // Accueil
        $accueil->givePermissionTo([
            'view patients',
            'create patients'
        ]);
    }
}
