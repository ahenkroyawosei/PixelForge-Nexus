@extends('layouts.app')

@section('admin_content' )

  <section class="content-main">
                <div class="content-header">
                    <div>
                        <h2 class="content-title card-title">Dashboard</h2>
                        <p>Whole data about your project here</p>
                    </div>
                   
                </div>
                <div class="row">
                    @role('Admin')
                    <div class="col-lg-3">
                        <div class="card card-body mb-4">
                            <article class="icontext">
                                <span class="icon icon-sm rounded-circle bg-info-light"><i class="text-primary material-icons md-folder"></i></span>
                                <div class="text">
                                    <h6 class="mb-1 card-title"> Projects</h6>
                                    <span>{{ $totalProjects }}</span>
                                    <span class="text-sm"> Project Total </span>
                                </div>
                            </article>
                        </div>
                    </div>
                   @endrole

                    @role(['Admin','Developer','Project Lead'])
                    <div class="col-lg-3">
                        <div class="card card-body mb-4">
                            <article class="icontext">
                                <span class="icon icon-sm rounded-circle bg-info-light"><i class="text-primary material-icons md-play_arrow"></i></span>
                                <div class="text">
                                    <h6 class="mb-1 card-title"> Active Projects</h6>
                                    <span>{{ $totalActiveProjects }}</span>
                                    <span class="text-sm"> Active Project Total </span>
                                </div>
                            </article>
                        </div>
                    </div>
                   @endrole

                    @role('Admin')
                    <div class="col-lg-3">
                        <div class="card card-body mb-4">
                            <article class="icontext">
                                <span class="icon icon-sm rounded-circle bg-info-light"><i class="text-primary material-icons md-check_circle"></i></span>
                                <div class="text">
                                    <h6 class="mb-1 card-title"> Complete Projects</h6>
                                    <span>{{ $totalCompletedProjects }}</span>
                                    <span class="text-sm"> Complete Project Total </span>
                                </div>
                            </article>
                        </div>
                    </div>
                   @endrole

                   @role('Developer')
                    <div class="col-lg-3">
                        <div class="card card-body mb-4">
                            <article class="icontext">
                                <span class="icon icon-sm rounded-circle bg-info-light"><i class="text-primary material-icons md-assignment_ind"></i></span>
                                <div class="text">
                                    <h6 class="mb-1 card-title">Project Assigned</h6>
                                    <span>{{ $totalAssignedToUser }}</span>
                                    <span class="text-sm"> Project Assigned Total </span>
                                </div>
                            </article>
                        </div>
                    </div>
                    @endrole

                     @role('Project Lead')
                    <div class="col-lg-3">
                        <div class="card card-body mb-4">
                            <article class="icontext">
                                <span class="icon icon-sm rounded-circle bg-info-light"><i class="text-primary material-icons md-supervisor_account"></i></span>
                                <div class="text">
                                    <h6 class="mb-1 card-title">Project Lead</h6>
                                    <span>{{ $totalLeadByUser }}</span>
                                    <span class="text-sm"> Project Lead Total </span>
                                </div>
                            </article>
                        </div>
                    </div>
                    @endrole
                      @role('Project Lead')
                    <div class="col-lg-3">
                        <div class="card card-body mb-4">
                            <article class="icontext">
                                <span class="icon icon-sm rounded-circle bg-info-light"><i class="text-primary material-icons md-supervisor_account"></i></span>
                                <div class="text">
                                    <h6 class="mb-1 card-title">Lead Complete</h6>
                                    <span>{{ $totalCompletedLeadByUser }}</span>
                                    <span class="text-sm"> Total </span>
                                </div>
                            </article>
                        </div>
                    </div>
                    @endrole
                   
                </div>
              
               
               
            </section>
    
@endsection