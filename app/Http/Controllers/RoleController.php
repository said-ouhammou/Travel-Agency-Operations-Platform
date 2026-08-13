<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Models\Role;
use App\Services\RoleService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function __construct(
        protected readOnly RoleService $roleService
    ) {}
    public function index() {
        return response()->json([
            'success' => true,
            'message' => 'role was retrieved successfully!',
            'data' => [
                'role' => Role::with('permissions')->get(),
            ]
        ],200);
    }
    public function store(StoreRoleRequest $request) : JsonResponse {
        $this->authorize('create', Role::class);

        $role = $this->roleService->create($request->validated());

        return ApiResponse::success(
            message: 'New role has been created!',
            data: [
                'role' => new RoleResource($role),
            ],
            status: 201
        );
    }

    public function show(Role $role) {
        $this->authorize('view', $role);

        return response()->json([
            'success' => true,
            'message' => 'role was retrieved successfully!',
            'data' => [
                'role' => $role->load('permissions'),
            ]
        ],200);
    }

    public function update(UpdateRoleRequest $request, Role $role) : JsonResponse {
        $this->authorize('update', $role);

        $data = $request->validated();

        return DB::transaction(function() use ($data, $role) {
            $role->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'],
            ]);

            $role->permissions()->sync($data['permissions']);

            return response()->json([
                'success' => true,
                'message' => 'Role has been updated!',
                'data' => [
                    'role' => $role->load('permissions'),
                ]
            ],201);
        });
    }

    public function destroy(Role $role) {
        $this->authorize('delete', $role);
        $role->delete();

        return response()->json([
            'success' => true,
            'message' => 'role has been deleted successfully!',
        ],200);
    }
}
