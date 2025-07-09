<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        //role permissions
        Permission::create(['name' => 'role-list']);
        Permission::create(['name' => 'role-create']);
        Permission::create(['name' => 'role-show']);
        Permission::create(['name' => 'role-update']);
        Permission::create(['name' => 'role-delete']);

        //permission
        Permission::create(['name' => 'permission-list']);
        Permission::create(['name' => 'permission-create']);
        Permission::create(['name' => 'permission-show']);
        Permission::create(['name' => 'permission-update']);
        Permission::create(['name' => 'permission-delete']);
        Permission::create(['name' => 'permission-sync']);

        //users
        Permission::create(['name' => 'user-list']);
        Permission::create(['name' => 'user-create']);
        Permission::create(['name' => 'user-show']);
        Permission::create(['name' => 'user-update']);
        Permission::create(['name' => 'user-delete']);

        //project
        Permission::create(['name' => 'project-list']);
        Permission::create(['name' => 'project-create']);
        Permission::create(['name' => 'project-show']);
        Permission::create(['name' => 'project-update']);
        Permission::create(['name' => 'project-delete']);
        Permission::create(['name' => 'project-complete']);
       

         //project assignment
        Permission::create(['name' => 'project-assign-list']);
        Permission::create(['name' => 'project-assign-create']);
        Permission::create(['name' => 'project-assign-show']);
        Permission::create(['name' => 'project-assign-update']);
        Permission::create(['name' => 'project-assign-delete']);
        Permission::create(['name' => 'project-lead-list']);
        
        

        

      


        $Admin = Role::create(['name' => 'Admin'])->syncPermissions(Permission::all());
        $developer = Role::create(['name' => 'Project Lead'])->syncPermissions(['project-list',
        'project-update','project-lead-list','project-assign-create',
        'project-assign-update','project-assign-delete','project-show','project-assign-show']);
        $projectlead = Role::create(['name' => 'Developer'])->syncPermissions(['project-list','project-assign-list',
        'project-show','project-assign-show']);

    }
}
