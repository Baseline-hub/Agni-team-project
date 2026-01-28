<header class="navbar navbar-expand navbar-light sticky-top shadow-sm bg-white">
    <div class="container-fluid">
        <button class="btn btn-link me-3" id="sidebarToggle" style="color:#04beb3;">
            <i class="bi bi-list fs-4"></i>
        </button>

        <a class="navbar-brand fw-bold" href="/" style="color:#04beb3;">
            AdminHub
        </a>

        <div class="ms-auto">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" style="color:#04beb3;">
                        <i class="bi bi-person-circle fs-5"></i> {{ auth()->user()->name ?? 'Admin' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li><a class="dropdown-item" href="#">Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-start w-100 border-0 bg-transparent p-0 ps-3 py-2">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</header>