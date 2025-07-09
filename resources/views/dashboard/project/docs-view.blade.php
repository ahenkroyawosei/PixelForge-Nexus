@extends('layouts.app')

@section('admin_content')

    <section class="content-main">
        <div class="row">
            <div class="col-9">
                <div class="content-header">
                    <h2 class="content-title"> View Project Document</h2>
                    <div>

                        <a href="{{ route('project.index') }}" class="btn btn-md rounded font-sm hover-up mt-2">
                            <i class="material-icons md-folder_open"></i> Active project list</a>
                    </div>
                    @can('project-assign-list')
                         <div>

                        <a href="{{ route('project-assign.index') }}" class="btn btn-md rounded font-sm hover-up mt-2"><i class=" material-icons md-assignment"></i> Assign project list</a>
                    </div>
                    @endcan
                    @can('project-lead-list')
                         <div>

                        <a href="{{ route('lead.index') }}" class="btn btn-md rounded font-sm hover-up mt-2"><i class="material-icons md-supervisor_account"></i> Lead project list</a>
                    </div>
                    @endcan
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Viewing Project: {{ $project->name }}</h4>
                    </div>
                    <div class="card-body">
                  
   
        <!-- Embed PDF directly -->
        <embed src="{{ asset('uploads/'.$project->file) }}" type="application/pdf" width="100%" height="800px" />
    
                    </div>
                </div>

                <!-- card end// -->
            </div>

        </div>
    </section>

@endsection