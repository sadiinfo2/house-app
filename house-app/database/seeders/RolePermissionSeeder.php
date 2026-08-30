<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Roles available across the PMS. Modules add their own permissions
     * over time; only what's needed today is created here.
     *
     * @var list<string>
     */
    public const ROLES = [
        'super-admin',
        'admin',
        'property-owner',
        'property-manager',
        'accountant',
        'staff',
        'tenant',
    ];

    /**
     * @var list<string>
     */
    public const PERMISSIONS = [
        'settings.manage',
        'users.manage',
        'roles.manage',
        'slides.manage',
        'property.view',
        'property.create',
        'property.update',
        'property.delete',
        'floor.view',
        'floor.create',
        'floor.update',
        'floor.delete',
        'unit.view',
        'unit.create',
        'unit.update',
        'unit.delete',
    ];

    /**
     * View-only access to property/floor/unit data (accounting & staff roles).
     *
     * @var list<string>
     */
    public const PROPERTY_VIEW_PERMISSIONS = [
        'property.view',
        'floor.view',
        'unit.view',
    ];

    /**
     * Full property/floor/unit management (owner & manager roles).
     *
     * @var list<string>
     */
    public const PROPERTY_MANAGE_PERMISSIONS = [
        'property.view', 'property.create', 'property.update', 'property.delete',
        'floor.view', 'floor.create', 'floor.update', 'floor.delete',
        'unit.view', 'unit.create', 'unit.update', 'unit.delete',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::ROLES as $role) {
            Role::findOrCreate($role);
        }

        foreach (self::PERMISSIONS as $permission) {
            Permission::findOrCreate($permission);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // super-admin implicitly bypasses all permission checks via Gate::before.
        Role::findByName('admin')->syncPermissions(self::PERMISSIONS);
        Role::findByName('property-owner')->syncPermissions(self::PROPERTY_MANAGE_PERMISSIONS);
        Role::findByName('property-manager')->syncPermissions(self::PROPERTY_MANAGE_PERMISSIONS);
        Role::findByName('accountant')->syncPermissions(self::PROPERTY_VIEW_PERMISSIONS);
        Role::findByName('staff')->syncPermissions(self::PROPERTY_VIEW_PERMISSIONS);
    }
}
