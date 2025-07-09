@extends('layouts.app')

@section('admin_content')

 <section class="content-main mt-40">
                <div class="card mx-auto card-login">
                    <div class="card-header">
                         <h4 class="card-title mb-4">Da-Great Impact School Complex </h4>
                        <div class="brand-wrap d-flex justify-content-center">
                        <img style="height: 50px;" src="{{  asset('assets/imgs/theme/logo.jpg')}}" class="img-fluid" alt="School Logo" />
                        </div>
                    </div>
                    <div class="card-body">
                        
                        
                            <div class="mb-3">
                                <p>Before continuing, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.</p>
                                @if (session('status') == 'verification-link-sent')
                                    <div class="mb-4 text-info">
                                        A new verification link has been sent to the email address you provided in your profile settings.
                                    </div>
                                @endif
                              
                            <div class="mt-4">
                                <form method="POST" action="{{ route('verification.send') }}">
                                    @csrf

                               <div class="mb-4">
                                <button type="submit" class="btn btn-primary w-100">Resend Verification Email</button>
                            </div>
                            </form>

                            </div>
                           
                           
                           
                            <!-- form-group// -->
                        
                        
                        
                    </div>
                </div>
            </section>
    
@endsection