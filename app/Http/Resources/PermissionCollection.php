<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Str;

class PermissionCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'modules' => $this->collection
            ->groupBy(fn ($permission) => Str::before($permission->slug, '.'))
            ->map(function ($permissions, $module) {
                return [
                    'name' => Str::headline($module),
                    'slug' => $module,
                    'permissions' => PermissionResource::collection($permissions),
                ];
            })
            ->values(),
    ];;
    }
}
