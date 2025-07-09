 <header class="main-header navbar">
                <div class="col-search">
                   <div class="row">
                    @auth
                        <span>Welcome: {{ Auth::user()->name }}</span>
                       
                    @endauth
                   </div>
                </div>
                <div class="col-nav">
                    <button class="btn btn-icon btn-mobile me-auto" data-trigger="#offcanvas_aside"><i class="material-icons md-apps"></i></button>
                    <ul class="nav">
                       
                        <li class="nav-item">
                            <a class="nav-link btn-icon darkmode" href="#"> <i class="material-icons md-nights_stay"></i> </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="requestfullscreen nav-link btn-icon"><i class="material-icons md-cast"></i></a>
                        </li>
                       
                        <li class="dropdown nav-item">
                            <a class="dropdown-toggle" data-bs-toggle="dropdown" href="#" id="dropdownAccount" aria-expanded="false"> <img class="img-xs rounded-circle" src="{{ (Auth()->user()->profile_photo_path) ? asset(Auth()->user()->profile_photo_path) : asset('assets/imgs/people/avatar-2.png') }}" alt="User" /></a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownAccount">
                                <a class="dropdown-item" href="{{ route('profile.show',Auth::id()) }}"><i class="material-icons md-settings"></i>Account Settings</a>
                                
                                <div class="dropdown-divider"></div>
                               <!-- <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="material-icons md-exit_to_app"></i>Logout</a>
                                <form id="logout-form" action="" method="post">
                                    
                                </form>-->
                                <a href="#" class="dropdown-item text-danger" id="logoutBtn">
                                    <i class="material-icons md-exit_to_app"></i> Logout
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    </ul>
                </div>
            </header>