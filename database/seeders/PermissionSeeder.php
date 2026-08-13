<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'users' => [
                'view',
                'create',
                'update',
                'delete',
            ],

            'roles' => [
                'view',
                'create',
                'update',
                'delete',
            ]
        ];

        foreach ($permissions as $module => $abilities)  {
            foreach ($abilities as $ability) {
                Permission::updateOrCreate([
                    'name' => Str::headline("{$module} {$ability}"),
                    'slug' => "{$module}.{$ability}",
                ]);
            }
        }
    }
}
