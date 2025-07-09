<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectAssign;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;

class ProjectAssignController extends Controller implements HasMiddleware
{
          public static function middleware(): array
{
    return [
        // examples with aliases, pipe-separated names, guards, etc:
       // 'role_or_permission:admin|user-list',
       // new Middleware('role:vistor', only: ['index']),
       // new Middleware(\Spatie\Permission\Middleware\RoleMiddleware::using('vistor'), except:['show']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('project-assign-list'), only:['index']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('project-assign-create'), only:['create','store']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('project-assign-show'), only:['show']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('project-assign-update'), only:['edit','update']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('project-assign-delete'), only:['destroy']),
         new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('project-lead-list'), only:['leadindex']),
    ];
}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $user = Auth::user();

    // All users: get active projects
    $activeProjects = ProjectAssign::with('developer','project.lead')->where('developer_id',$user->id)->orderby('created_at','desc')->paginate(10);

         return view('dashboard.project.assign',compact('activeProjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $project = Project::with('developers')->findorfail($id);
        return view('dashboard.project.lead-dev',compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

     public function leadindex()
    {
         $user = Auth::user();
         // 1️⃣ All users: get active projects
    $activeProjects = Project::with('lead','developers')->where('status', 'active')->where('lead_id', $user->id)->orderby('created_at','desc')->paginate(10);

         return view('dashboard.project.lead',compact('activeProjects'));
    }

    public function showAssignForm(Project $project)
{
    $developers = User::role('Developer')->get(); // adjust as needed

    // Get IDs of developers already assigned to this project
    $assignedDeveloperIds = ProjectAssign::where('project_id', $project->id)->pluck('developer_id')->toArray();

    return view('dashboard.project.developer', compact('project', 'developers', 'assignedDeveloperIds'));
}

public function storeAssignment(Request $request, Project $project)
{
    $validated = $request->validate([
        'developer_id' => 'required|array',
         'developer_id.*' => 'exists:users,id',
    ]);

    // Clear old assignments and insert new ones
    ProjectAssign::where('project_id', $project->id)->delete();
    if (!empty($validated['developer_id'])) {
        foreach ($validated['developer_id'] as $developerId) {
            ProjectAssign::create([
                'project_id' => $project->id,
                'developer_id' => $developerId,
            ]);
        }
    }

    return redirect()->route('lead.index')->with('success', 'Developer assigned successfully.');
}


}
