@extends('layouts.app')

@section('admin_content')

    <section class="content-main">
        <div class="row">
            <div class="col-9">
                <div class="content-header">
                    <h2 class="content-title">Edit User</h2>
                    <div>

                        <a href="{{ route('user.index') }}" class="btn btn-md rounded font-sm hover-up">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Update User Details</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('user.update', $user->id) }}">
                            @csrf
                            @method('put')
                            <div class="row">
                                <div class="col-md-3 mb-4">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" placeholder="enter name" class="form-control" id="name" name="name"
                                        autofocus value="{{ $user->name }}" />
                                    @error('name')
                                        <div class="mx-auto text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" placeholder="enter email" class="form-control" id="email"
                                        name="email" value="{{ $user->email}}" />
                                    @error('email')
                                        <div class="mx-auto text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" placeholder="enter passord" class="form-control" id="password"
                                        name="password" />
                                    @error('password')
                                        <div class="mx-auto text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label for="password_confirmation" class="form-label">Password Confirmation</label>
                                    <input type="password" placeholder="confirm passord" class="form-control"
                                        id="password_confirmation" name="password_confirmation" />
                                    @error('password_confirmation')
                                        <div class="mx-auto text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-3">
                                    <select name="role" class="form-control" required>
                                        <option value="">Select a Role</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->name }}" {{ $userRole == $role->name ? 'selected' : '' }}>
                                                {{ ucfirst($role->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role')
                                        <div class="mx-auto text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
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