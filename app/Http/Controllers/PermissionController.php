<?php

namespace App\Http\Controllers;

use App\Services\PermissionService;

class PermissionController extends Controller
{
    public function __construct(
        private readonly PermissionService $permissionService
    ) {}

    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Permissions retrieved successfully.',
            'data' => [
                'modules' => $this->permissionService->getGroupedPermissions(),
            ],
        ],200);
    }
}
