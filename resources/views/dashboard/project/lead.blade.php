@extends('layouts.app')

@section('admin_content')
    <section class="content-main">
        <div class="content-header">
            <div>
                <h2 class="content-title card-title">Projects</h2>
                <p>List of Lead Projects</p>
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
                                         <th scope="col">Developers</th>
                                        <th scope="col" class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($activeProjects as $activeProject )
                                
                                    
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><b>{{ $activeProject->name }}</b></td>
                                        <td>{{ $activeProject->description }}</td>
                                         <td><b class=" bg-danger badge">{{ \Carbon\Carbon::parse($activeProject->deadline)->format('d/m/Y') }}</b></td>
                                        <td>
                                            <b>
                                                @if(!empty($activeProject->file))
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
                                              {{ ucfirst($activeProject->status) }}
                                            </b>
                                        </td>
                                       <td>
                                        @if ($activeProject->developers->count())
                                            @foreach ($activeProject->developers as $dev)
                                                <span class="badge bg-success">{{ $dev->name }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">No developers assigned</span>
                                        @endif
                                    </td>
                                        
                                      
                                        <td class="text-end">
                                            <form method="post" action="{{ route('project.destroy',$activeProject->id) }}">
                                                @csrf
                                                @method('delete')
                                             @can('project-show')
                                                  <a href="{{ route('project-assign.show',$activeProject->id) }}" class="btn btn-md rounded font-sm">Detail</a>
                                             @endcan
                                           
                                            <div class="dropdown">
                                                <a href="#" data-bs-toggle="dropdown" class="btn btn-light rounded btn-sm font-sm"> <i class="material-icons md-more_horiz"></i> </a>
                                                <div class="dropdown-menu">
                                                    @can('project-update')
                                                        <a class="dropdown-item" href="{{ route('docs.show',$activeProject->id) }}"><i class="text-muted material-icons md-edit"></i>Upload Project Document</a>
                                                    @endcan
                                                     @can('project-assign-create')
                                                        <a class="dropdown-item" href="{{ route('project.assign.form', $activeProject->id) }}"><i class="text-muted material-icons md-person_add"></i>Assign Developer</a>
                                                    @endcan
                                                    @can('project-delete')
                                                         <button class="dropdown-item text-danger" onclick="return confirm('Are you sure?')"><i class="text-danger material-icons md-delete"></i>Delete</button>
                                                    @endcan
                                                   
                                                </div>
                                            </div>
                                            </form>
                                            <!-- dropdown //end -->
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-danger">No Lead project found.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                            {{ $activeProjects->links() }}
                        </div>
                <!-- table-responsive //end -->
            </div>



    </section>
@endsection
