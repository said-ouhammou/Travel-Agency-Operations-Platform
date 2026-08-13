<?php

namespace App\Services;

use App\Models\Permission;
use Illuminate\Support\Str;

class PermissionService
{
    public function getGroupedPermissions(): array
    {
        return Permission::query()
            ->orderBy('slug')
            ->get()
            ->groupBy(fn (Permission $permission) => Str::before($permission->slug, '.'))
            ->map(function ($permissions, $module) {

                return [
                    'name' => Str::headline($module),
                    'slug' => $module,
                    'permissions' => $permissions->map(function (Permission $permission) {

                        return [
                            'id' => $permission->id,
                            'name' => Str::after($permission->slug, '.'),
                            'slug' => $permission->slug,
                        ];

                    })->values(),
                ];

            })
            ->values()
            ->toArray();
    }
}
