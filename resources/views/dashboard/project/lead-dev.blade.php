@extends('layouts.app')

@section('admin_content')
    <section class="content-main">
        <div class="content-header">
            <div>
                <h2 class="content-title card-title">Projects</h2>
                <p>Project Details</p>
            </div>
             @can('project-lead-list')
                  <div>
                <a href="{{ route('lead.index') }}" class="btn btn-primary"><i
                        class="text-muted material-icons md-folder"></i>View All</a>
            </div>
             @endcan
              @can('project-assign-list')
                  <div>
                <a href="{{ route('project-assign.index') }}" class="btn btn-primary"><i
                        class="text-muted material-icons md-folder"></i>View All</a>
            </div>
             @endcan
                 
           
           
        </div>
        <div class="card mb-4">



            <!-- card-header end// -->
            <div class="card-body">

                <div class="container my-4">
    <div class="card shadow rounded-3">
        <div class="card-header  text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Project Details</h3>
           
        </div>

        <div class="card-body">
            <div class="mb-3">
                <h5 class="text-muted">Name:</h5>
                <p class="fs-5">{{ $project->name }}</p>
            </div>

            <div class="mb-3">
                <h5 class="text-muted">Description:</h5>
                <p>{{ $project->description }}</p>
            </div>

            <div class="mb-3">
                <h5 class="text-muted">Status:</h5>
                <span class="badge {{ $project->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                    {{ ucfirst($project->status) }}
                </span>
            </div>

            <div class="mb-3">
                <h5 class="text-muted">Lead:</h5>
                <p>{{ $project->lead?->name ?? 'No lead assigned' }}</p>
            </div>

            <div class="mb-3">
                <h5 class="text-muted">Deadline:</h5>
                <p class="badge bg-danger">
                    {{ \Carbon\Carbon::parse($project->deadline)->format('d M Y, h:i A') }}
                </p>
            </div>
            <div class="mb-3">
                      <h5 class="text-muted">Assigned Developers</h5>
                    <ul>
                        @forelse($project->developers as $developer)
                            <li>{{ $developer->name }} ({{ $developer->email }})</li>
                        @empty
                            <li>No developers assigned to this project.</li>
                        @endforelse
                    </ul>
            </div>
            @if($project->file)
            <div class="mb-3">
                <h5 class="text-muted">Project Document:</h5>
                <a href="{{ route('project.download', $project->id) }}" class="btn btn-primary">
                    Download Document
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

                <!-- table-responsive //end -->
            </div>



    </section>
@endsection
