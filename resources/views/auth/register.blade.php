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
                        <h4 class="card-title mb-4">Create an Account</h4>
                        <form method="POST" action="{{ route('register') }}" >
                            @csrf

                             <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input class="form-control" placeholder="Your name" type="text" name="name" value="{{ old('name')}}" />
                                 @error('name')
                                    <div class="mx-auto text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input class="form-control" placeholder="Your email" type="email" name="email"  value="{{ old('email')}}"/>
                                 @error('email')
                                    <div class="mx-auto text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contact</label>
                                <input class="form-control" placeholder="Your contact" type="text" name="contact"  value="{{ old('contact')}}"/>
                                 @error('contact')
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
                                 @error('password')
                                    <div class="mx-auto text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- form-group// -->
                            <div class="mb-3">
                                <p class="small text-center text-muted">By signing up, you confirm that you’ve read and accepted our User Notice and Privacy Policy.</p>
                            </div>
                            <!-- form-group  .// -->
                            <div class="mb-4">
                                <button type="submit" class="btn btn-primary w-50">Sign Up</button>
                            </div>
                            <!-- form-group// -->
                        </form>
                        
                        <p class="text-center mb-2">Already have an account? <a href="{{ route('login') }}">Sign in now</a></p>
                    </div>
                </div>
            </section>
    
@endsection