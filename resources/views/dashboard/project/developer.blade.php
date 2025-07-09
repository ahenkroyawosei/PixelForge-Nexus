@extends('layouts.app')

@section('admin_content')

    <section class="content-main">
        <div class="row">
            <div class="col-9">
                <div class="content-header">
                    <h2 class="content-title">Assign Developers</h2>
                    <div>

                        <a href="{{ route('lead.index') }}" class="btn btn-md rounded font-sm hover-up">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Project Name: {{ $project->name }}</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('project.assign.store', $project->id) }}">
                            @csrf



                            <div class="row ">
                                <h5>Developers</h5>
                                @foreach ($developers as $developer)

                                    <div class="col-md-2 mt-2">
                                        <input type="checkbox"
                                            name="developer_id[]"
                                            value="{{ $developer->id }}"
                                            class="form-check-input"
                                            id="dev_{{ $developer->id }}"
                                            {{ in_array((int) $developer->id, $assignedDeveloperIds) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="dev_{{ $developer->id }}"> {{ $developer->name }}</label>
                                    </div>
                                @endforeach
                                
                            </div>

                            <div class="row">
                                <div class="col-md-3 mt-3">
                                    <input type="submit" value="Save" class="btn btn-primary">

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