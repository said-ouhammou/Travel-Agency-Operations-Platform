<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Models\Role;
use App\Services\RoleService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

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

        return ApiResponse::success(
            'Role was retrieved successfully!',
            [
                'role' => $role->load('permissions'),
            ]
        );
    }

    public function update(UpdateRoleRequest $request, Role $role) : JsonResponse {
        $this->authorize('update', $role);

        $role = $this->roleService->update(
            $request->validated(),
            $role
        );

        return ApiResponse::success(
            'Role has been updated!',
            [
            'role' => $role->load('permissions'),
            ],
        );
    }

    public function destroy(Role $role) {
        $this->authorize('delete', $role);
        $role->delete();

        return ApiResponse::success(
            'role has been deleted successfully!'
        );
    }
}
