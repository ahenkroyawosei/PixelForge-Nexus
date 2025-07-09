@extends('layouts.app')

@section('admin_content')
    <section class="content-main">
        <div class="content-header">
            <div>
                <h2 class="content-title card-title">Projects</h2>
                <p>List of Assigned Projects</p>
            </div>
            
           
        </div>
        <div class="card mb-4">



            <!-- card-header end// -->
            <div class="card-body">

                 <div class="table-responsive-sm">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#ID</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Deadline</th>
                                        <th scope="col">Documents</th>
                                        <th scope="col">Status</th>
                                         <th scope="col">Lead</th>
                                        <th scope="col" class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($activeProjects as $activeProject )
                                        
                                    
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><b>{{ $activeProject->project->name }}</b></td>
                                        <td>{{ $activeProject->project->description }}</td>
                                         <td><b class=" bg-danger badge">{{ \Carbon\Carbon::parse($activeProject->deadline)->format('d/m/Y') }}</b></td>
                                        <td>
                                            <b>
                                                @if(!empty($activeProject->project->file))
                                                    <!-- If value exists, display something specific -->
                                                    <b class=" bg-success badge"><a href="{{ route('project.view',$activeProject->id) }}" class="text-white">View Docs</a>
                                                @else
                                                    <!-- If value is null or empty, display something else -->
                                                    {{ 'Null' }}
                                                @endif
                                            </b>
                                        </td>
                                        <td>
                                            <b class="badge bg-info">
                                              {{ucfirst($activeProject->project->status)  }}
                                            </b>
                                        </td>
                                        <td>
                                            <b>
                                                {{ $activeProject->project->lead->name ?? 'No lead assigned' }}
                                            </b>
                                        </td>
                                        
                                      
                                        <td class="text-end">
                                            
                                             @can('project-show')
                                                  <a href="{{ route('project-assign.show',$activeProject->project_id) }}" class="btn btn-md rounded font-sm">Detail</a>
                                             @endcan
                                           
                                           
                                            <!-- dropdown //end -->
                                        </td>
                                    </tr>
                                   @endforeach
                                </tbody>
                            </table>
                            {{ $activeProjects->links() }}
                        </div>
                <!-- table-responsive //end -->
            </div>



    </section>
@endsection
