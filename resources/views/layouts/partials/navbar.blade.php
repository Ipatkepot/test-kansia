<nav class="navbar content-navbar navbar-expand-xl align-items-center">
    <div class="container-fluid">
        <div class="navbar-nav align-items-center">
            <div class="nav-item d-flex align-items-center">
                <i class="fa-solid fa-magnifying-glass fs-5 text-muted me-2"></i>
                <input type="text" class="form-control border-0 shadow-none bg-transparent" placeholder="Search...">
            </div>
        </div>

        <ul class="navbar-nav flex-row align-items-center ms-auto">
            @guest
                @if (Route::has('login'))
                    <li class="nav-item me-2">
                        <a class="nav-link fw-bold text-secondary" href="{{ route('login') }}">Login</a>
                    </li>
                @endif
                @if (Route::has('register'))
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm px-4 rounded-pill" href="{{ route('register') }}">Register</a>
                    </li>
                @endif
            @else
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                        <div class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background:#e7e7ff; color:#696cff; width: 35px; height: 35px;">
                            <i class="fa-solid fa-user small"></i>
                        </div>
                        <span class="ms-2 fw-semibold text-dark">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                        <li>
                            <a class="dropdown-item rounded" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa-solid fa-power-off me-2 text-danger"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </li>
                    </ul>
                </li>
            @endguest
        </ul>
    </div>
</nav>