<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block">
                <a href="#" class="nav-link">Home</a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <span class="d-none d-md-inline fw-bold">
                        @if (session('user_role') == 1) Administrator
                        @elseif (session('user_role') == 4) Resepsionis
                        @elseif (session('user_role') == 2) Dokter Hewan
                        @elseif (session('user_role') == 3) Perawat
                        @elseif (session('user_role') == 5) Pemilik Hewan
                        @else User Guest
                        @endif
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <li class="user-footer">
                        <a href="#" class="btn btn-default btn-flat float-end"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                           Sign out
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>