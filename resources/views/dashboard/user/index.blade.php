@extends('layouts.app')

@section('admin_content' )


    <section class="content-main">
                <div class="content-header">
                    <div>
                        <h2 class="content-title card-title">Users</h2>
                        <p>List of Users</p>
                    </div>
                    <div>
                        <a href="{{ route('user.create') }}" class="btn btn-primary"><i class="text-muted material-icons md-person_add"></i>Add User</a>
                    </div>
                </div>
                <div class="card mb-4">
                    <header class="card-header">
                        <div class="row gx-3">
                            <div class="col-lg-4 col-md-6 me-auto">
                                <form method="GET" action="{{ route('user.index') }}">
                                     <input type="text" name="search" value="{{ request()->search }}" placeholder="Search..." class="form-control" onchange="this.form.submit()"/>
                                </form>
                            </div>
                            <th>
    
                                <div class="col-lg-3 col-3 col-md-3">
                                   
                                </div>
                            <div class="col-lg-4 col-6 col-md-3">
                                <form method="GET" id="sortForm">
                                    <div class="row">
                                        <div class="col-lg-6 col-6 col-md-3">
                                            <select name="sort_by" class="form-select" onchange="document.getElementById('sortForm').submit();">
                                                <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Sort by Name</option>
                                                <option value="email" {{ request('sort_by') == 'email' ? 'selected' : '' }}>Sort by Email</option>
                                                <option value="created_at" {{ request('sort_by') == 'role' ? 'selected' : '' }}>Sort by Role</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6 col-6 col-md-3">
                                            <select name="direction" class="form-select" onchange="document.getElementById('sortForm').submit();">
                                                <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>Ascending</option>
                                                <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>Descending</option>
                                            </select>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            
                            <div class="col-lg-2 col-6 col-md-3">
                                <form method="GET" id="perPageForm">
                                    <select name="per_page" class="form-select" onchange="document.getElementById('perPageForm').submit();">
                                        <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>Show 20</option>
                                        <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>Show 30</option>
                                        <option value="40" {{ request('per_page') == 40 ? 'selected' : '' }}>Show 40</option>
                                    </select>
                                </form>

                            </div>
                        </div>
                    </header>

                
           <!-- card-header end// -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#ID</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Role</th>
                                        <th scope="col" class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user )
                                        
                                    
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><b>{{ $user->name }}</b></td>
                                        <td>{{ $user->email }}</td>
                                        
                                        <td>
                                            @foreach($user->getRoleNames() as $role)
                                                <span class="badge bg-warning">{{ $role }}</span>
                                            @endforeach
                                        </td>
                                        <td class="text-end">
                                            <form method="post" action="{{ route('user.destroy',$user->id) }}">
                                                @csrf
                                                @method('delete')
                                            
                                            <a href="#" class="btn btn-md rounded font-sm">Detail</a>
                                            <div class="dropdown">
                                                <a href="#" data-bs-toggle="dropdown" class="btn btn-light rounded btn-sm font-sm"> <i class="material-icons md-more_horiz"></i> </a>
                                                <div class="dropdown-menu">
                                                    
                                                    <a class="dropdown-item" href="{{ route('user.edit',$user->id) }}"><i class="text-muted material-icons md-edit"></i>Edit info</a>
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
                            {{ $users->appends(request()->query())->links() }}
                        </div>
                        <!-- table-responsive //end -->
                    </div>   
              
               
                
            </section>

            <script>
function sortTable(column) {
    let currentSort = '{{ request("sort_by") }}';
    let currentDir = '{{ request("direction") }}';
    let newDir = (currentSort === column && currentDir === 'asc') ? 'desc' : 'asc';

    let url = new URL(window.location.href);
    url.searchParams.set('sort_by', column);
    url.searchParams.set('direction', newDir);
    window.location.href = url.toString();
}
</script>

    
@endsection