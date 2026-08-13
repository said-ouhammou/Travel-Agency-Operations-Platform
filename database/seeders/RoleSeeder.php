<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::updateOrCreate([
            'name' => "system",
            'description' => 'full access',
            'status' => true,
            'is_system' => true,
        ]);

        $role->permissions()->sync(Permission::pluck('id'));
    }
}
