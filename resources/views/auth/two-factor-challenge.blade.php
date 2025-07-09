@extends('layouts.app')

@section('admin_content')

 <section class="content-main mt-30">
                <div class="card mx-auto card-login">
                    <div class="card-header">
                        
                         
                        <div class="brand-wrap d-flex justify-content-center">
                        <h4 class="card-title mb-3">Creative SkillZ LLC</h4>
                        
                        </div>
                         <div class="brand-wrap d-flex justify-content-center">
                       
                        <h6 class="card-title mb-2">PixelForge Nexus</h6>
                        </div>
                    
                           <h4 class="mb-3 text-center">🔐 Two-Factor Authentication</h4>

                            <p class="text-muted small">
                                Please confirm access to your account by entering the authentication code provided by your Authenticator app or using one of your recovery codes.
                            </p>
                        
                    </div>
                    <div class="card-body">
                          <!-- Display validation errors -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        
        <form method="POST" action="{{ route('two-factor.login') }}">
            @csrf

            <!-- Authenticator Code Input -->
           
                <div class="mb-3">
                    <label for="code" class="form-label">Authentication Code</label>
                    <input type="text" id="code" name="code" class="form-control" placeholder="123456" autofocus autocomplete="one-time-code">
                </div>
            

           

            <div class="d-flex justify-content-between align-items-center">
               

                <button type="submit" class="btn btn-primary">Login</button>
            </div>
        </form>

                        
                       
                    </div>
                </div>
            </section>
    
@endsection