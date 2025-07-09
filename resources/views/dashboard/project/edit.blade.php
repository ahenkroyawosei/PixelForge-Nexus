@extends('layouts.app')

@section('admin_content')

    <section class="content-main">
        <div class="row">
            <div class="col-9">
                <div class="content-header">
                    <h2 class="content-title">Edit Project</h2>
                    <div>

                        <a href="{{ route('project.index') }}" class="btn btn-md rounded font-sm hover-up">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Update Project Details</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('project.update', $project->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="row">
                                <div class="col-md-3 mb-4">
                                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" placeholder="enter name" class="form-control" id="name" name="name"
                                        value="{{ old('name', $project->name)}}" />
                                    @error('name')
                                        <div class="mx-auto text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="description" class="form-label">Description <span
                                            class="text-danger">*</span></label>
                                    <textarea placeholder="enter description" class="form-control" id="description"
                                        name="description"
                                        row="4">{{ old('description', $project->description) }}</textarea>
                                    @error('description')
                                        <div class="mx-auto text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label for="status" class="form-label">Status
                                    </label>
                                    <select name="status" class="form-select">
                                        <option value="">Select status</option>
                                        <option value="active" {{ (old('status', $project->status ?? '') === 'active') ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="completed" {{ (old('status', $project->status ?? '') === 'completed') ? 'selected' : '' }}>
                                            Completed
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="mx-auto text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label for="deadline" class="form-label">Deadline <span
                                            class="text-danger">*</span></label>
                                    <input type="date" placeholder="enter deadline" class="form-control" id="deadline"
                                        name="deadline" value="{{ old('deadline', $project->deadline) }}" />
                                    @error('deadline')
                                        <div class="mx-auto text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label for="file" class="form-label">Documents</label>
                                    <input type="file" class="form-control" id="file" name="file"
                                        accept=".pdf, application/pdf" />
                                    @error('file')
                                        <div class="mx-auto text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="lead" class="form-label">Project Lead</label>
                                    <select name="lead" class="form-select">
                                        <option value="">Select a Lead</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('lead', $project->lead_id) == $user->id ? 'selected' : '' }}>
                                                {{ ucfirst($user->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('lead')
                                        <div class="mx-auto text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-3 ">
                                    <input type="submit" value="Update" class="btn btn-primary">

                                </div>
                            </div>


                        </form>
                    </div>
                </div>

                <!-- card end// -->
            </div>

        </div>
    </section>

@endsection