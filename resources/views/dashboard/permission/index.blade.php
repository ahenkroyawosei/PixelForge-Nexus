@extends('layouts.app')

@section('admin_content' )


    <section class="content-main">
                <div class="content-header">
                    <div>
                        <h2 class="content-title card-title">Permissions</h2>
                        <p>List of Permissions</p>
                    </div>
                    <div>
                        <a href="{{ route('role.permissions') }}" class="btn btn-primary"><i class="text-muted material-icons md-person_add"></i>Role Permission</a>
                        <a href="{{ route('permission.create') }}" class="btn btn-primary"><i class="text-muted material-icons md-person_add"></i>Add Permission</a>
                    </div>
                </div>
                <div class="card mb-4">
                  

                
           <!-- card-header end// -->
                    <div class="card-body">
                        <div class="">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#ID</th>
                                        <th scope="col">Name</th>
    
                                        
                                        <th scope="col" class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($permissions as $permission )
                                        
                                    
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><b>{{ $permission->name }}</b></td>
                                        
                                        
                                        <td class="text-end">
                                            <form method="post" action="{{ route('permission.destroy',$permission->id) }}">
                                                @csrf
                                                @method('delete')
                                            
                                            <a href="{{ route('permission.show', $permission->id) }}" class="btn btn-md rounded font-sm">Detail</a>
                                            <div class="dropdown">
                                                <a href="#" data-bs-toggle="dropdown" class="btn btn-light rounded btn-sm font-sm"> <i class="material-icons md-more_horiz"></i> </a>
                                                <div class="dropdown-menu">
                                                    
                                                    <a class="dropdown-item" href="{{ route('permission.edit',$permission->id) }}"><i class="text-muted material-icons md-edit"></i>Edit info</a>
                                                    <button class="dropdown-item text-danger" onclick="return confirm('Are you sure?')"><i class="text-danger material-icons md-delete"></i>Delete</button>
                                                </div>
                                            </div>
                                            </form>
                                            <!-- dropdown //end -->
                                        </td>
                                    </tr>
                                   @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- table-responsive //end -->
                    </div>   
              
               
                
            </section>
    
@endsection