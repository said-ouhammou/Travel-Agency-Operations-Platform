<?php

namespace App\Enums;

enum PermissionEnum : string {
    case VIEW_ROLES = 'roles.view';
    case CREATE_ROLE = 'roles.create';
    case UPDATE_ROLE = 'roles.update';
    case DELETE_ROLES = 'roles.delete';

    case VIEW_USERS = 'users.view';
    case CREATE_USER = 'users.create';
    case UPDATE_USER = 'users.update';
    case DELETE_USER = 'users.delete';
}
