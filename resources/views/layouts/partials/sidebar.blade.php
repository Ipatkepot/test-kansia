<nav id="sidebar">
    <a href="{{ url('/') }}" class="sidebar-header">
        <i class="fa-solid fa-fire-bolt me-2"></i> SNEAT
    </a>
    
    <ul class="menu-inner">
        <li class="menu-item {{ request()->is('home') || request()->is('/') ? 'active' : '' }}">
            <a href="{{ url('/') }}" class="menu-link">
                <i class="fa-solid fa-house"></i> <div>Dashboard</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase mt-4 mb-2 text-muted" style="padding: 0 1rem; list-style: none;">
            <span>Master Data</span>
        </li>

        <li class="menu-item {{ request()->is('departements*') ? 'active' : '' }}">
            <a href="{{ route('departements.index') }}" class="menu-link">
                <i class="fa-solid fa-building"></i> <div>Departemen</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('jobs') || request()->is('jobs/*') && !request()->is('jobs/history*') ? 'active' : '' }}">
            <a href="{{ route('jobs.index') }}" class="menu-link">
                <i class="fa-solid fa-briefcase"></i> <div>Job</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('*history*') ? 'active' : '' }}">
            <a href="{{ route('jobhistory.index') }}" class="menu-link">
                <i class="fa-solid fa-clock-rotate-left"></i> <div>Job History</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('employees*') ? 'active' : '' }}">
            <a href="{{ route('employees.index') }}" class="menu-link">
                <i class="fa-solid fa-users"></i> <div>Employee</div>
            </a>
        </li>
    </ul>
</nav>