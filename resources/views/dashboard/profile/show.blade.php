@extends('layouts.app')

@section('admin_content' )

   <section class="content-main">
                <div class="content-header">
                    <h2 class="content-title">Profile Details</h2>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="row gx-5">
                           
                            <div class="col-lg-9">
                                <section class="content-body p-xl-4">
                                    
                                        <div class="row">
                                            <div class="col-lg-8">
                                                <div class="row gx-3">
                                                    <div class="col-lg-12 mb-4">
                                                        <label class="form-label">Name</label>
                                                        <input class="form-control" type="text" readonly value="{{ $profile->name }}" />
                                                    </div>
                                                   
                                                   
                                                    <!-- col .// -->
                                                </div>
                                                 <div class="row gx-3">
                                                   
                                                   
                                                    <!-- col .// -->
                                                    <div class="col-lg-12 mb-4">
                                                        <label class="form-label">Email</label>
                                                        <input class="form-control" type="email" readonly value="{{ $profile->email }}"  />
                                                    </div>

                                                     <div class="col-lg-12 mb-4">
                                                        <label class="form-label">Contact</label>
                                                        <input class="form-control" type="text" readonly value="{{ $profile->contact }}"  />
                                                    </div>
                                                   
                                                   
                                                    <!-- col .// -->
                                                </div>
                                                <!-- row.// -->
                                            </div>
                                            <!-- col.// -->
                                            <aside class="col-lg-4">
                                                <figure class="text-lg-center">
                                                    <img class="img-lg mb-3 img-avatar shadow border border-success" src="{{ ($profile->profile_photo_path) ? asset($profile->profile_photo_path) : asset('assets/imgs/people/avatar-2.png') }}" alt="User Photo"  />
                                                    <figcaption>
                                                        <a class="btn btn-primary rounded font-md" href="{{ route('profile.edit',$profile->id) }}"> Edit Profile</a>
                                                    </figcaption>
                                                </figure>
                                            </aside>
                                            
                                            <!-- col.// -->
                                        </div>
                                        <!-- row.// -->
                                        <br />
                                       
                                    
                                    <hr class="my-5" />
                                    <div class="row" style="max-width: 920px">

                                        <div class="col-md">
                                                
                                              
                               
                                        <div class="col-md">
                                            <article class="box mb-3 bg-light">
                                                <a class="btn float-end btn-light btn-sm rounded font-md" href="{{ route('password.edit',$profile->id) }}">Change</a>
                                                <h6>Password</h6>
                                                <small class="text-muted d-block" style="width: 70%">You can reset or change your password by clicking here</small>
                                            </article>
                                        </div>
                                        
                                        <div class="col-md">
                                           <h6>Two Factor Authentication</h6>
                                            <div class="text-muted d-block">Add additional security to your account using two factor authentication.
                                                When two factor authentication is enabled, you will be prompted for a secure, random token during authentication. You may retrieve this token from your phone\'s Google Authenticator application.
                                            </div>
                                                <div class="card-body">
                                                      @if (auth()->user()->two_factor_confirmed_at !== null)
                                                        <div class="alert alert-success">
                                                            Two factor authentication confirmed and enabled successfully.
                                                        </div>
                                                    @endif
                                                    
                                                    @if (auth()->user()->two_factor_confirmed_at == null)
                                                        <div class="alert alert-danger">
                                                            Two factor authentication Disabled.
                                                        </div>
                                                    @endif

                                                   
                                                         @if (auth()->user()->two_factor_secret)
                                                         @if(auth()->user()->two_factor_confirmed_at == null)

                                                         
                                                                <div>
                                                                     <h4>
                                                                            Two Factor Authentication Code Confirm
                                                                    </h4>
                                                                    <form method="POST" action="{{ route('two-factor.confirm') }}" >
                                                                    @csrf
                                                                        

                                                                    
                                                                    
                                                                        <!-- form-group// -->
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Code</label>
                                                                            <input class="form-control" placeholder="code" type="text" name="code" />
                                                                            @error('code')
                                                                                <div class="mx-auto text-danger">{{ $message }}</div>
                                                                            @enderror
                                                                        </div>

                                                                    
                                                                        
                                                                        <!-- form-group  .// -->
                                                                        <div class="mb-4">
                                                                            <button type="submit" class="btn btn-primary">Confirm</button>
                                                                        </div>
                                                                        <!-- form-group// -->
                                                                    </form>
                                                                
                                                                </div>
                                                            @endif
                                                            @endif
                                                    <form method="POST" action="{{ route('two-factor.enable') }}">
                                                        @csrf

                                                        @if (auth()->user()->two_factor_secret)
                                                            @method('DElETE')

                                                            <div class="pb-5">
                                                                 <h3 class="mb-2">Qr Code:</h3>
                                                                {!! auth()->user()->twoFactorQrCodeSvg() !!}
                                                            </div>
                                                            
                                                                <div class="mt-2">
                                                                    Setup Key: {{ auth()->user()->two_factor_secret ? decrypt(auth()->user()->two_factor_secret) : '' }}
                                                                </div>

                                                              @if(auth()->user()->two_factor_confirmed_at !== null)
                                                            <div>
                                                                <h3>Recovery Codes:</h3>

                                                                <ul>
                                                                    @foreach (json_decode(decrypt(auth()->user()->two_factor_recovery_codes)) as $code)
                                                                        <li>{{ $code }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                            @endif
                                                           
                                                            <button class="btn btn-danger mt-2">Disable</button>
                                                        @else
                                                            <button class="btn btn-primary mt-2">Enable</button>
                                                        @endif
                                                    </form>
                                                </div> 
                                        </div>
                                       
                                        <!-- col.// -->
                                    </div>
                                    <!-- row.// -->
                                </section>
                                <!-- content-body .// -->
                            </div>
                            <!-- col.// -->
                        </div>
                        <!-- row.// -->
                    </div>
                    <!-- card body end// -->
                </div>
                <!-- card end// -->
            </section>
@endsection