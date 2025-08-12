<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    @php
        $role = Auth::check() ? Auth::user()->role : null;
    @endphp

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-book"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Library</div>
    </a>

    <hr class="sidebar-divider my-0">
    
    @if ($role === 'admin')
    <li class="nav-item">
        <a class="nav-link" href="{{ route('users.index') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Users</span>
        </a>
    </li>
    @endif

    <li class="nav-item">
        <a class="nav-link" href="{{ route('books.index') }}">
            <i class="fas fa-fw fa-book"></i>
            <span>Books</span>
        </a>

        <a class="nav-link" href="{{ route('categories.index') }}">
            <i class="fas fa-fw fa-tags"></i>
            <span>Categories</span>
        </a>

        <a class="nav-link" href="{{ route('book_categories.index') }}">
            <i class="fas fa-fw fa-list"></i>
            <span>Book Categories</span>
        </a>

        <a class="nav-link" href="{{ route('loans.index') }}">
            <i class="fas fa-fw fa-exchange-alt"></i>
            <span>Loan</span>
        </a>
    </li>


    <hr class="sidebar-divider my-2">

    <li class="nav-item">
        <a class="nav-link" href="#"
        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
