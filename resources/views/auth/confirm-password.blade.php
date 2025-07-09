@extends('layouts.app')

@section('admin_content')

 <section class="content-main mt-20">
                <div class="card mx-auto card-login">
                    <div class="card-header">
                         <h5 class="card-title mb-4 alert alert-info">
                            This is a secure area of the application. Please confirm your password before continuing.
                        </h5>
                        
                    </div>
                    <div class="card-body">
                         <h4>
                                Two Factor Authentication
                        </h4>
                        <form method="POST" action="{{ route('password.confirm') }}" >
                           @csrf
                             

                           
                           
                            <!-- form-group// -->
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input class="form-control" placeholder="Password" type="password" name="password" />
                                 @error('password')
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
                </div>
            </section>
    
@endsection