<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
class PermissionController extends Controller implements HasMiddleware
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
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('permission-list'), only:['index']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('permission-create'), only:['create','store']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('permission-show'), only:['show']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('permission-update'), only:['edit','update']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('permission-delete'), only:['destroy']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('permission-sync'), only:['syncPermissions','rolePermissions']),
    ];
}


    public function index()
    {
        $permissions = Permission::all();
        return view('dashboard.permission.index', compact('permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         
        return view('dashboard.permission.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $permission = Permission::create([
        'name' => $request->input('name'),
        'guard_name' => 'web'
        ]);

        

        // Add a success notification
        flash()->success('Permission created successfully!');

       return redirect()->route('permission.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $permission = Permission::find($id);

        return view ('dashboard.permission.edit', compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $permission = Permission::where('id',$id)->update([
        'name' => $request->input('name'),
        'guard_name' => 'web'
        ]);

        

        // Add a success notification
        flash()->success('Permission updated successfully!');

       return redirect()->route('permission.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         // Find the permission
    $permission = Permission::findOrFail($id);

    // Optional: Remove this permission from all roles (Spatie handles this automatically on delete)
    // $permission->roles()->detach();

    // Delete the permission
    $permission->delete();

    // Forget cached permissions
    app()[PermissionRegistrar::class]->forgetCachedPermissions();

    // Flash message (optional)
    flash()->success('Permission deleted successfully!');

    // Redirect back
    return redirect()->route('permission.index');
    }

    public function rolePermissions(Request $request){

        $permissions = Permission::all();
        $roles = Role::all();
        
        return view('dashboard.permission.role-permission', compact('permissions','roles'));
    }

    public function syncPermissions(Request $request){

         app()[PermissionRegistrar::class]->forgetCachedPermissions();

         $roles = Role::all();
         foreach($roles as $role){
           $permissions =  $request->input('permissions.'.$role->name,[]);
           $role->syncPermissions($permissions);
         }

         // Redirect back
    return redirect()->route('permission.index')->with('success','Permissions sync successfully');
    
    }
}
