<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
class UserController extends Controller implements HasMiddleware
{
         public static function middleware(): array
{
    return [
        // examples with aliases, pipe-separated names, guards, etc:
       // 'role_or_permission:admin|user-list',
       // new Middleware('role:vistor', only: ['index']),
       // new Middleware(\Spatie\Permission\Middleware\RoleMiddleware::using('vistor'), except:['show']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('user-list'), only:['index']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('user-create'), only:['create','store']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('user-show'), only:['show']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('user-update'), only:['edit','update']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('user-delete'), only:['destroy']),
    ];
}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
      $sortBy = $request->get('sort_by', 'name');
        $direction = $request->get('direction', 'asc');

         $perPage = $request->input('per_page', 20);

        // Whitelist sortable fields
        $allowedSorts = ['name', 'email', 'role'];
        $allowedDirections = ['asc', 'desc'];

        if (!in_array($sortBy, $allowedSorts)) $sortBy = 'name';
        if (!in_array($direction, $allowedDirections)) $direction = 'asc';

        $users = User::when($request->has('search'), function($q) use($request){
            $q->where('name','LIKE',"%$request->search%")
            ->orwhere('email','LIKE',"%$request->search%")
            ->orWhereHas('roles', function ($roleQuery) use ($request) {
              $roleQuery->where('name', 'LIKE', "%$request->search%");
          });;
        })->orderBy($sortBy, $direction)->paginate($perPage);

        return view('dashboard.user.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $roles = Role::all();
        return view('dashboard.user.create',compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|confirmed|min:6',
        'role' => 'required|string|exists:roles,name', // Ensure role exists
    ]);

    // Create user
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // Assign role
    $user->assignRole($request->role); // e.g. 'admin', 'editor'

    return redirect()->route('user.index')->with('success', 'User created and role assigned.');

        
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
        //$user = User::find($id);
         $user = User::findOrFail($id);
        $roles = Role::all();
    $userRole = $user->roles->pluck('name')->first(); // assuming one role per user

        

        return view('dashboard.user.edit',compact('user','roles','userRole'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $id,
        'role' => 'required|string|exists:roles,name',
        'password' => 'nullable|string|min:6|confirmed',
    ]);

    $user = User::findOrFail($id);

    // Update basic fields
    $user->name = $request->name;
    $user->email = $request->email;

    // Only update password if it's filled and confirmed
    if (!empty($request->password)) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    // Sync the new role
    $user->syncRoles([$request->role]);

    return redirect()->route('user.index')->with('success', 'User updated successfully.');
        

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       // $user = User::findOrFail($id);
       // $user->delete();
        // Add a success notification
        //flash()->success('User deleted successfully!');

       //return redirect()->route('user.index');
       $user = User::findOrFail($id);

    // Detach all roles (optional, but good for cleanup)
    $user->syncRoles([]); // or $user->roles()->detach();

    // Delete the user
    $user->delete();

    return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }

 
}
