<?php

namespace App\Services;

use App\Http\Resources\RoleResource;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

class RoleService
{
    public function create(array $data) {
        return DB::transaction(function() use ($data) {
            $role = Role::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'],
            ]);

            $role->permissions()->sync($data['permissions']);
            return $role->load('permissions');
        });
    }
}
