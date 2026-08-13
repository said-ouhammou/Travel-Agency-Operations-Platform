<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $systemRole = Role::where('name', 'system')->firstOrFail();

        $user = User::create([
            'created_by' => null,
            'role_id' =>$systemRole->id ,
            'first_name' => "System",
            'last_name' => "System",
            'email' => "admin@admin.com",
            'password' => Hash::make('admin'),
        ]);
    }
}
