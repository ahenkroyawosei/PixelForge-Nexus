@extends('layouts.app')

@section('admin_content' )

   <section class="content-main">
                <div class="content-header">
                    <h2 class="content-title">Password Update</h2>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="row gx-5">
                           
                            <div class="col-lg-9">
                                <section class="content-body p-xl-4">
                                    
                                        <div class="row">
                                         <form method="post" action="{{ route('password.update',$profile->id) }}">
                                            @csrf
                                            @method('put')
                                            <div class="col-lg-8">
                                               
                                                 <div class="row gx-3">
                                                   
                                                   
                                                    <!-- col .// -->
                                                    <div class="col-lg-12 mb-4">
                                                        <label class="form-label">Email</label>
                                                        <input class="form-control" type="email"  value="{{ $profile->email }}" name="email"  readonly/>
                                                        
                                                    </div>

                                                     <div class="col-lg-12 mb-4">
                                                        <label class="form-label">New Password</label>
                                                        <input class="form-control" type="password"   name="password" autofocus />
                                                         @error('password')
                                                            <div class="mx-auto text-danger" >{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                   
                                                     <div class="col-lg-12 mb-4">
                                                        <label class="form-label">Confirm Password</label>
                                                        <input class="form-control" type="password"   name="password_confirmation"  />
                                                         @error('password_confirmation')
                                                            <div class="mx-auto text-danger" >{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                   
                                                    <!-- col .// -->
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <input type="submit" value="Update" class="btn btn-primary">
                
                                                    </div>
                                                </div>
                                                <!-- row.// -->
                                            </div>
                                            </form>
                                        </div>
                                        <!-- row.// -->
                                        <br />
                                       
                                    
                                    <hr class="my-5" />
                                   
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