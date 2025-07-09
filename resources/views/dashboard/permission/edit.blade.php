@extends('layouts.app')

@section('admin_content' )

   <section class="content-main">
                <div class="row">
                    <div class="col-9">
                        <div class="content-header">
                            <h2 class="content-title">Edit Permission</h2>
                            <div>
                               
                                <a  href="{{ route('permission.index') }}"class="btn btn-md rounded font-sm hover-up">View All</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h4>Edit User Permission</h4>
                            </div>
                            <div class="card-body">
                                <form method="post" action="{{ route('permission.update',$permission->id) }}">
                                    @csrf
                                    @method('put')
                                    <div class="row">
                                        <div class="col-md-3 mb-4">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" placeholder="enter name" class="form-control" id="name" name="name" autofocus value="{{ $permission->name}}" />
                                         </div>

                                        
                                    <div class="row mt-3">
                                        <div class="col-md-3">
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