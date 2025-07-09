@extends('layouts.app')

@section('admin_content')

    <section class="content-main">
        <div class="row">
            <div class="col-9">
                <div class="content-header">
                    <h2 class="content-title">Edit Project</h2>
                    <div>

                        <a href="{{ route('lead.index') }}" class="btn btn-md rounded font-sm hover-up">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Update Project Document</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('project.update', $project->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('put')
                            <div class="row">
                                <div class="col-md-3 mb-4">
                                    <label for="file" class="form-label">Documents</label>
                                    <input type="file" class="form-control" id="file" name="file"
                                        accept=".pdf, application/pdf" />
                                    @error('file')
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