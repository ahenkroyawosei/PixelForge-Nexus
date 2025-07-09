@extends('layouts.app')

@section('admin_content' )

 <section class="content-main mt-40">
                <div class="card mx-auto card-login">
                    <div class="card-header">
                         <h4 class="card-title mb-4">Da-Great Impact School Complex </h4>
                        <div class="brand-wrap d-flex justify-content-center">
                        <img style="height: 50px;" src="{{  asset('assets/imgs/theme/logo.jpg')}}" class="img-fluid" alt="School Logo" />
                        </div>
                    </div>
                    <div class="card-body">
                        <h4 class="card-title mb-4">Forgot Password</h4>
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div class="mb-3">
                                <p>Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.</p>
                                @session('status')
                                <div class="mb-4 text-danger">
                                    {{ $value }}
                                </div>
                                @endsession
                                <input class="form-control" placeholder="Username or email" type="email" id="email" name="email" value="{{  old('email')}}" autofocus  />
                                @error('email')
                                    <div class="mx-auto text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                           
                           
                            <!-- form-group form-check .// -->
                            <div class="mb-4">
                                <button type="submit" class="btn btn-primary w-100">Email Password Reset Link</button>
                            </div>
                            <!-- form-group// -->
                        </form>
                        
                        
                    </div>
                </div>
            </section>

@endsection