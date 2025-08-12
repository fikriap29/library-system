<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                    Hallo, {{ Auth::check() ? Auth::user()->name : 'Guest' }}!
                </span>
            </a>
        </li>
    </ul>
</nav>
