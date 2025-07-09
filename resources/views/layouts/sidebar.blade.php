<aside class="navbar-aside" id="offcanvas_aside">
    <div class="aside-top">
        <a href="{{ route('dashboard') }}" class="brand-wrap">
            <div class="brand-wrap d-flex justify-content-center">

                <h6 class="card-title mb-2">PixelForge Nexus</h6>
            </div>
        </a>
        <div>
            <button class="btn btn-icon btn-aside-minimize"><i
                    class="text-muted material-icons md-menu_open"></i></button>
        </div>
    </div>
    <nav>
        <ul class="menu-aside" >
            <li class="menu-item active">
                <a class="menu-link" href="{{ route('dashboard') }}">
                    <i class="icon material-icons md-home"></i>
                    <span class="text">Dashboard</span>
                </a>
            </li>


            <li class="menu-item has-submenu">
                @can('project-list')

                    <a class="menu-link" href="{{ route('project.index') }}">
                        <i class="icon material-icons md-folder_open"></i>
                        <span class="text">Project</span>
                    </a>
                @endcan
                <div class="submenu">
                     @can('project-list')

                    <a  href="{{ route('project.index') }}">
                        
                         <i class="icon material-icons md-play_arrow"></i>Active Project
                    </a>
                @endcan
                 @role('Admin')
                        <a href="{{ route('project.complete') }}">

                             <i class="icon material-icons md-check_circle"></i>Project Completed
                        </a>
                    @endrole
                    @role('Developer')
                        <a href="{{ route('project-assign.index') }}">

                             <i class="icon material-icons md-assignment_ind"></i>Project Assigned
                        </a>
                    @endrole

                    @role('Project Lead')
                        <a href="{{ route('lead.index') }}"> <i class="icon material-icons md-supervisor_account"></i>Project Lead</a>
                    @endrole
                </div>
            </li>

                @can('permission-list')
                <li class="menu-item">
                    <a class="menu-link" href="{{ route('permission.index') }}">
                        <i class="icon material-icons md-security"></i>
                        <span class="text">Permissions</span>
                    </a>

                </li>
            @endcan

                @can('role-list')
                    <li class="menu-item">
                        <a class="menu-link" href="{{ route('role.index') }}">
                            <i class="icon material-icons md-admin_panel_settings"></i>
                            <span class="text">Roles</span>
                        </a>

                    </li>
                @endcan

            @can('user-list')
                <li class="menu-item">
                    <a class="menu-link" href="{{ route('user.index') }}">
                        <i class="icon material-icons md-people"></i>
                        <span class="text">Users</span>
                    </a>

                </li>
            @endcan




            <hr />

            <br />
            <br />
    </nav>
</aside>