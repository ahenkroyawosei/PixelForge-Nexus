@extends('layouts.app')

@section('admin_content' )

  <section class="content-main mt-30">
                <div class="card mx-auto card-login">
                    <div class="card-header">

                        <div class="brand-wrap d-flex justify-content-center">
                        <h4 class="card-title mb-3">Creative SkillZ LLC</h4>

                        </div>
                         <div class="brand-wrap d-flex justify-content-center">

                        <h6 class="card-title mb-2">PixelForge Nexus</h6>
                        </div>
                    </div>
                    <div class="card-body">
                        <h4 class="card-title mb-4">Sign in</h4>
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <input class="form-control" placeholder="Username or email" type="email" id="email" name="email" value="{{  old('email')}}" autofocus  />
                                @error('email')
                                    <div class="mx-auto text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- form-group// -->
                            <div class="mb-3">
                                <input class="form-control" placeholder="Password" type="password" id="password" name="password"  autocomplete="current-password" />
                                 @error('password')
                                    <div class="mx-auto text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- form-group// -->
                            <div class="mb-3">

                                <label class="form-check">
                                    <input type="checkbox" class="form-check-input"  id="remember_me" name="remember"/>
                                    <span class="form-check-label">Remember</span>
                                </label>
                            </div>
                            <!-- form-group form-check .// -->
                            <div class="mb-4">
                                <button type="submit" class="btn btn-primary w-50">Login</button>
                            </div>
                            <!-- form-group// -->
                        </form>


                        <p class="text-center mb-4 text-muted">Designed by: Yaw Osei Ahenkro 15802071</a></p>
                    </div>
                </div>
            </section>

@endsection
