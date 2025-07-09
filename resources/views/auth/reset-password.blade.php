@extends('layouts.app')

@section('admin_content')

 <section class="content-main mt-20">
                <div class="card mx-auto card-login">
                    <div class="card-header">
                         <h4 class="card-title mb-4">Da-Great Impact School Complex </h4>
                        <div class="brand-wrap d-flex justify-content-center">
                        <img style="height: 50px;" src="{{  asset('assets/imgs/theme/logo.jpg')}}" class="img-fluid" alt="School Logo" />
                        </div>
                    </div>
                    <div class="card-body">
                        <h4 class="card-title mb-4">Update Password</h4>
                        <form method="POST" action="{{ route('password.update') }}" >
                            @csrf
                            <input type="hidden" name="token" value="{{ $request->route('token') }}">
                             

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input class="form-control" placeholder="Your email" type="email" name="email"  value="{{ old('email',$request->email)}}"/>
                                 @error('email')
                                    <div class="mx-auto text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                           
                            <!-- form-group// -->
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input class="form-control" placeholder="Password" type="password" name="password" />
                                 @error('password')
                                    <div class="mx-auto text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                             <!-- form-group// -->
                            <div class="mb-3">
                                <label class="form-label">Confirm password</label>
                                <input class="form-control" placeholder="Confirm Password" type="password" name="password_confirmation"/>
                                 @error('password_confirmation')
                                    <div class="mx-auto text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- form-group  .// -->
                            <div class="mb-4">
                                <button type="submit" class="btn btn-primary w-100">Reset Password</button>
                            </div>
                            <!-- form-group// -->
                        </form>
                        
                       
                    </div>
                </div>
            </section>
    
@endsection