<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller implements HasMiddleware
{
          public static function middleware(): array
{
    return [
        // examples with aliases, pipe-separated names, guards, etc:
       // 'role_or_permission:admin|user-list',
       // new Middleware('role:vistor', only: ['index']),
       // new Middleware(\Spatie\Permission\Middleware\RoleMiddleware::using('vistor'), except:['show']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('project-list'), only:['index']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('project-create'), only:['create','store']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('project-show'), only:['show']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('project-update'), only:['edit','update','docshow','docs']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('project-delete'), only:['destroy']),
        new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('project-complete'), only:['completeview']),
    ];
}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $user = Auth::user();

    // All users: get active projects
    $activeProjects = Project::with('lead')->where('status', 'active')->orderby('created_at','desc')->paginate(10);

         return view('dashboard.project.index',compact('activeProjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          $users = User::role('Project Lead')->get();
        return view('dashboard.project.create',compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string|max:255',
        'deadline' => 'required|date',
        'file' => 'nullable|mimes:pdf|max:5240',
        //'file' => 'nullable|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document|max:5240',
  // allow PDF, DOC, DOCX
        
         'lead' => 'nullable|exists:users,id', // Ensure role exists
    ],[
    'name.required' => 'name required.',
    'description.required'    => 'description required.',
    'deadline.required'      => 'deadline required.',
    
    
    'file.mimes'    => 'Only PDF documents are allowed.',
    'file.max'      => 'Document must be less than 5MB.',


]);
     $project = new Project();
     if(isset($request->file))
     {
        $path = $request->file('file')->store('/', 'public'); // ✔️ save to public disk
        $project->file = $path;
     }
     
     
       
        $project->lead_id = $request->lead;
     
     $project->name = $request->name;
     $project->description = $request->description;
     $project->deadline = $request->deadline;
     $project->save();

    return redirect()->route('project.index')->with('success', 'Project created sucessfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          
        $project = Project::findorfail($id);
        return view('dashboard.project.show',compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users = User::role('Project Lead')->get();
         $project = Project::findorfail($id);
        return view('dashboard.project.edit',compact('project','users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string|max:255',
        'deadline' => 'required|date',
         'status' => 'nullable',
        'file' => 'nullable|mimes:pdf,doc,docx|max:5240',
        //'file' => 'nullable|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document|max:5240',
  // allow PDF, DOC, DOCX
        
         'lead' => 'nullable|exists:users,id', // Ensure role exists
    ],[
    'name.required' => 'name required.',
    'description.required'    => 'description required.',
    'deadline.required'      => 'deadline required.',
    
    
    'file.mimes'    => 'Only PDF or Word documents are allowed.',
    'file.max'      => 'Document must be less than 5MB.',


]);
     $project =  Project::findorfail($id);
     if(isset($request->file))
     { File::delete(public_path('uploads/'.$project->file));
        $path = $request->file('file')->store('/', 'public'); // ✔️ save to public disk
        $project->file = $path;
     }
     
     
       
    $project->lead_id = $request->lead;
     
     $project->name = $request->name;
     $project->description = $request->description;
     $project->deadline = $request->deadline;
     $project->status = $request->status;
     $project->save();

    return redirect()->route('project.index')->with('success', 'Project updated sucessfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
           //return redirect()->route('user.index');
       $project = project::findOrFail($id);
        File::delete(public_path('uploads/'.$project->file));
        //File::delete(public_path($prospectus->name));
      // Delete the user
      $project->delete();

      flash()->success('Project deleted successfully');
    return redirect()->route('project.index');
    }

     public function download(string $id){

        $project = Project::findOrFail($id);
        //return Storage::download($prospectus->name);
       // return Storage::download("public".$prospectus->name);
       //dd(Storage::disk('public')->exists($prospectus->name));
        $filePath = $project->file; // the path in your storage/public
    $customFileName = 'Project-' . $project->name . '.' . pathinfo($filePath, PATHINFO_EXTENSION);

        //return Storage::disk('public')->download($filePath,$customFileName);
        return Storage::disk('public')->response($filePath, $customFileName);

       // return Storage::download('public/'.$prospectus->name);
    }

     public function docs(Request $request, string $id)
    {
        
        $request->validate([
        
        'file' => 'nullable|mimes:pdf|max:5240',
        //'file' => 'nullable|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document|max:5240',
  // allow PDF, DOC, DOCX
         // Ensure role exists
    ],[
   
    
    
    'file.mimes'    => 'Only PDF documents are allowed.',
    'file.max'      => 'Document must be less than 5MB.',


]);
     $project =  Project::findorfail($id);
     if(isset($request->file))
     { File::delete(public_path('uploads/'.$project->file));
        $path = $request->file('file')->store('/', 'public'); // ✔️ save to public disk
        $project->file = $path;
     }
     
     
       
   
     $project->save();

    return redirect()->route('lead.index')->with('success', 'Project Document uploaded sucessfully.');
    }
     public function dochow(string $id)
    {
          
      $project = Project::findorfail($id);
        return view('dashboard.project.docs',compact('project'));
    }

     public function view($id)
    {
        $project = Project::findorfail($id);
        $filePath =  $project->file;

        if (!Storage::disk('public')->exists($filePath)) {
            return redirect()->back()->with('error','file not found');
        }

        

        return view('dashboard.project.docs-view', compact( 'project'));
    }

     public function completeview()
    {
       // All users: get active projects
    $activeProjects = Project::with('lead')->where('status', 'completed')->orderby('created_at','desc')->paginate(10);


        

        return view('dashboard.project.complete', compact( 'activeProjects'));
    }

}
