@extends('layouts.app')

@section('admin_content' )


    <section class="content-main">
                <div class="content-header">
                    <div>
                        <h2 class="content-title card-title">Permissions</h2>
                        <p>List of Permissions</p>
                    </div>
                    <div>
                        <a href="{{ route('permission.create') }}" class="btn btn-primary"><i class="text-muted material-icons md-person_add"></i>Add Permission</a>
                    </div>
                </div>
                <div class="card mb-4">

           <!-- card-header end// -->
                    <div class="card-body">
                        <form method="post" action="{{ route('sync.permissions') }}">
                            @csrf
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Permission Name</th>
                                        @foreach ($roles as $role )
                                             <th scope="col">{{ $role->name }}</th>
                                        @endforeach



                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($permissions as $permission )


                                    <tr>

                                        <td><b>{{ $permission->name }}</b></td>
                                        @foreach ($roles as $role)
                                              <td><input type="checkbox" class="form-check" name="permissions[{{ $role->name }}][]" value="{{ $permission->name }}" {{ $role->haspermissionto($permission->name) ? 'checked' : null }} /></td>
                                        @endforeach



                                    </tr>
                                   @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <input type="submit"  class="btn btn-primary" value="save">
                            </div>
                        </div>
                        </form>
                        <!-- table-responsive //end -->
                    </div>



            </section>

@endsection
