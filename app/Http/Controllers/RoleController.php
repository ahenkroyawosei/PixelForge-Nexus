<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role as ModelsRole;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Routing\Controllers\Middleware;
class RoleController extends Controller implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     */

     public static function middleware(): array
{
    return [
        // examples with aliases, pipe-separated names, guards, etc:
       // 'role_or_permission:admin|user-list',
       // new Middleware('role:vistor', only: ['index']),
       // new Middleware(\Spatie\Permission\Middleware\RoleMiddleware::using('vistor'), except:['show']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('role-list'), only:['index']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('role-create'), only:['create','store']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('role-show'), only:['show']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('role-update'), only:['edit','update']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('role-delete'), only:['destroy']),
    ];
}
    public function index()
    {
         $roles = Role::all();

        return view('dashboard.role.index',compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::all();
        return view('dashboard.role.create',compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       // $role = Role::create(['name' => $request->input('name'),'guard_name' => 'web']);
       // $permissions = Permission::where('id',$request->input('permission'))->get();

       // foreach($permissions as $permission){
        //    $role->syncPermission($permission);
       // }

       $role = Role::create([
        'name' => $request->input('name'),
        'guard_name' => 'web'
        ]);

        // If multiple permission IDs are passed (array), get them
        $permissions = Permission::whereIn('id', $request->input('permission'))->get();

        // Assign all permissions at once
        $role->syncPermissions($permissions);

        // Add a success notification
        flash()->success('Role created successfully!');

       return redirect()->route('role.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $role = Role::with('permissions')->findOrFail($id);

    return view('dashboard.role.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role = Role::find($id);
        $permissions = permission::all();

        return view('dashboard.role.edit', compact('role','permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $role = Role::find($id);
        $role->name = $request->name;
        $role->save();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        
        // Assuming permissions are passed as array of IDs
        $permissions = Permission::whereIn('id', $request->permission)->get();
        $role->syncPermissions($permissions);

        // Add a success notification
        flash()->success('Role updated successfully!');

       return redirect()->route('role.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //$role = Role::find($id);
        //$permissions = Permission::all();

         $role = Role::findOrFail($id);

    // Optional: remove all assigned permissions first
    $role->syncPermissions([]); // removes all permissions

    // Delete the role itself
    $role->delete();

    // Optional: clear cached roles and permissions
    app()[PermissionRegistrar::class]->forgetCachedPermissions();

    // Optional flash message
    flash()->success('Role deleted successfully!');

    return redirect()->route('role.index');

    }
}
