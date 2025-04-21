<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>
<style>
.logo-text {
    font-family: 'Calibri';
    text-align: center;
}

.logo-main {
    font-size: 18px;
    color: #0c84ff;
    font-weight: bold;
    position: relative;
    display: inline-block;
    letter-spacing: 5px;
    line-height: 2px;
}

</style>
<body>


    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <div class="sidebar">

          <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="info">
                <span class="logo-text">
                    <span class="logo-main">KeenRabbits</span><br>
                </span>
            </div>
          </div>


          {{-- when log to system view the user name --}}
          <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                {{-- <li class="nav-item">
                    <a class="nav-link d-flex align-items-center" href="#">
                        <i class="fa-duotone fa-regular fa-hand-wave"></i>
                        Hii! {{ Auth::user()->name }}
                    </a>
                </li>  --}}

        
              <li class="nav-item men-uopen">
                <a href="{{ route('admin.category') }}" class="nav-link @if(request()->routeIs('admin.dashboard'))active @endif ">
                  <i class="nav-icon fas fa-tachometer-alt"></i>
                  <p>
                    Dashboard
                  </p>
                </a>
            </li>

            <li class="nav-item">

                    {{-- <a href="{{ route('category') }}" class="nav-link @if(request()->routeIs('category') || request()->routeIs('summary.view')) active @endif"> --}}
                <a href="{{ route('admin.category') }}" class="nav-link @if(request()->routeIs('admin.category'))active @endif">
                    <i class="nav-icon fas fa-list"></i>
                    <p>Companies</p>
                </a>
            </li>


            <li class="nav-item">

                 <a href="{{ route('admin.inventory') }}" class="nav-link @if(request()->routeIs('admin.inventory'))active @endif">
                    <i class="nav-icon fas fa-cogs"></i>
                <p>Inventory</p>
            </a>
        </li>

            <li class="nav-item">
                <a href="{{ route('logout') }}" class="nav-link @if(request()->routeIs('logout'))active @endif "
                onclick="event.preventDefault();
                              document.getElementById('logout-form').submit();">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                 {{ __('Logout') }}
             </a>

             <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                 @csrf
             </form>
            </li>

            <br>
            {{-- <hr> <!-- Horizontal line after SP Categories --> --}}

            {{-- <li class="nav-item">
                <a href="{{ route('sp_category.index') }}" class="nav-link @if(request()->routeIs('sp_category.index'))active @endif">
                    <i class="nav-icon fas fa-tags"></i>
                    <p>SP Categories</p>
                </a>
            </li> --}}



            {{-- <li class="nav-item">
                <a href="{{ route('services.index') }}" class="nav-link @if(request()->routeIs('services.index'))active @endif">
                    <i class="nav-icon fas fa-cogs"></i>
                    <p>Services</p>
                </a>
            </li> --}}



            {{-- <li class="nav-item">
                <a href="{{ route('projects.index') }}" class="nav-link @if(request()->routeIs('projects.index')) active @endif">
                    <i class="nav-icon fas fa-project-diagram"></i>
                    <p>Projects</p>
                </a>
            </li> --}}

            {{-- <li class="nav-item">
                <a href="{{ route('admin.subscriptions') }}" class="nav-link @if(request()->routeIs('admin.subscriptions')) active @endif">
                    <i class="nav-icon fas fa-envelope"></i>
                    <p>View Subscriptions</p>
                </a>
            </li> --}}

            {{-- <li class="nav-item">
                <a href="{{ route('career.index') }}" class="nav-link @if(request()->routeIs('career.index')) active @endif">
                    <i class="nav-icon fas fa-briefcase"></i>
                    <p>Career</p>
                </a>
            </li> --}}

            {{-- <hr> <!-- Horizontal line after Projects --> --}}
{{-- 
            <li class="nav-item">
                <a href="{{ route('edu.dashboard') }}" class="nav-link @if(request()->routeIs('edu.dashboard')) active @endif">
                    <i class="nav-icon fas fa-book"></i>
                    <p>Education</p>
                </a>
            </li> --}}


            <br>
            {{-- <hr> <!-- Horizontal line after Projects --> --}}
            {{-- <li class="nav-item">
                <a href="{{ route('logout') }}" class="nav-link @if(request()->routeIs('logout'))active @endif "
                onclick="event.preventDefault();
                              document.getElementById('logout-form').submit();">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                 {{ __('Logout') }}
             </a>

             <form id="logout-form" action="{{ route('logout') }}" method="GET" class="d-none">
                 @csrf
             </form>
            </li> --}}
            {{-- <hr> <!-- Horizontal line after Projects --> --}}
            </nav>
            </div>
      </aside>
</body>
</html>
