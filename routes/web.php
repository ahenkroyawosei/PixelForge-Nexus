<?php

use App\Http\Controllers\AssignedProjectController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProspectusController;
use App\Http\Controllers\PasswordEditController;
use App\Http\Controllers\Pcontroller;
use App\Http\Controllers\ProjectAssignController;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('auth.login');
})->name('home');


     //route::resource('dashboard/user',UserController::class);

     // route::resource('dashboard/role',RoleController::class);

    //route::resource('dashboard/permission',PermissionController::class);

    //route::resource('dashboard/prospectus',ProspectusController::class);

    // route::get('dashboard/role-permissions',[PermissionController::class,'rolePermissions'])->name('role.permissions');
    //route::post('dashboard/sync-permissions',[PermissionController::class,'syncPermissions'])->name('sync.permissions');



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();

    $totalProjects = Project::count();
    $totalActiveProjects = Project::where('status', 'active')->count();
    $totalCompletedProjects = Project::where('status', 'completed')->count();

    $totalAssignedToUser = $user->assignedProjects()->count();
    $totalLeadByUser = $user->leadingProjects()->count();

    $totalCompletedLeadByUser = Project::where('status', 'completed')
    ->where('lead_id', Auth::id())
    ->count();

    return view('dashboard', compact(
        'totalProjects',
        'totalActiveProjects',
        'totalCompletedProjects',
        'totalAssignedToUser',
        'totalLeadByUser',
        'totalCompletedLeadByUser'
    ));
        //return view('dashboard');
    })->name('dashboard');

    route::resource('dashboard/project',ProjectController::class);

     Route::get('dashboard/projects/complete', [ProjectController::class, 'completeview'])->name('project.complete');

    Route::get('dashboard/projects/{project}/assign', [ProjectAssignController::class, 'showAssignForm'])->name('project.assign.form');
    
    Route::post('projects/{project}/assign', [ProjectAssignController::class, 'storeAssignment'])->name('project.assign.store');



Route::get('dashboard/project-document/view/{id}', [ProjectController::class, 'view'])->name('project.view');

    route::get('dashboard/project/{id}/documemt/upload',[ProjectController::class,'dochow'])->name('docs.show');

     route::get('dashboard/assigned-project',[ProjectAssignController::class,'leadindex'])->name('lead.index');

    route::resource('dashboard/project-assign',ProjectAssignController::class);

     route::resource('dashboard/user',UserController::class);

      route::resource('dashboard/role',RoleController::class);

    route::resource('dashboard/permission',PermissionController::class);

   

     route::resource('dashboard/user/password',PasswordEditController::class);

     route::resource('dashboard/user/profile',Pcontroller::class);

      route::get('dashboard/project-docs/{id}/download',[ProjectController::class,'download'])->name('project.download');

    route::get('dashboard/role-permissions',[PermissionController::class,'rolePermissions'])->name('role.permissions');
    route::post('dashboard/sync-permissions',[PermissionController::class,'syncPermissions'])->name('sync.permissions');

});
