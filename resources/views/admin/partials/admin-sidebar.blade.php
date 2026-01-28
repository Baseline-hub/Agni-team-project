<aside id="sidebar" class="text-white vh-100 overflow-auto d-flex flex-column" style="background-color: #3e525d;">

    <!-- Logo -->
    <div class="text-center py-4 border-bottom border-secondary">
        <i class="bi bi-book-half fs-1 text-info"></i>
        <h4 class="fw-bold mt-2">Library Admin</h4>
        <small style="color: #04beb3">Book Management System</small>
    </div>

    <!-- Scrollable Menu -->
    <div class="flex-grow-1 overflow-auto px-3 py-4">
        <ul class="nav flex-column">

            <!-- Dashboard -->
            <li class="nav-item mb-2">
                <a class="nav-link text-white {{ Request::is('admin') ? 'active bg-primary rounded' : '' }}"
                    href="/admin">
                    <i class="bi bi-speedometer2 me-3"></i> Dashboard
                </a>
            </li>

            <!-- Books Management -->
            <li class="nav-item mb-2">
                <a class="nav-link text-white dropdown-toggle {{ Request::is('admin/books*') || Request::is('admin/categories*') || Request::is('admin/authors*') || Request::is('admin/publishers*') ? 'active bg-primary rounded' : '' }}"
                    data-bs-toggle="collapse" href="#booksMenu">
                    <i class="bi bi-book me-3"></i> Books
                </a>
                <div class="collapse {{ Request::is('admin/books*') || Request::is('admin/categories*') || Request::is('admin/authors*') || Request::is('admin/publishers*') ? 'show' : '' }}"
                    id="booksMenu">
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/books') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/books">All Books</a>
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/categories*') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/categories">Categories</a>
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/authors*') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/authors">Authors</a>
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/publishers*') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/publishers">Publishers</a>
                </div>
            </li>

            <!-- Issued Books -->
            <li class="nav-item mb-2">
                <a class="nav-link text-white dropdown-toggle {{ Request::is('admin/issued-books*') ? 'active bg-primary rounded' : '' }}"
                    data-bs-toggle="collapse" href="#issueMenu">
                    <i class="bi bi-arrow-left-right me-3"></i> Issued Books
                </a>
                <div class="collapse {{ Request::is('admin/issued-books*') ? 'show' : '' }}" id="issueMenu">
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/issued-books/issue') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/issued-books/issue">Issue Book</a>
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/issued-books/return') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/issued-books/return">Return Book</a>
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/issued-books') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/issued-books">Issued History</a>
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/issued-books/overdue') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/issued-books/overdue">Overdue Books</a>
                </div>
            </li>

            <!-- Users -->
            <li class="nav-item mb-2">
                <a class="nav-link text-white dropdown-toggle {{ Request::is('admin/users*') ? 'active bg-primary rounded' : '' }}"
                    data-bs-toggle="collapse" href="#usersMenu" role="button" aria-expanded="false"
                    aria-controls="usersMenu">
                    <i class="bi bi-people me-3"></i> Users
                </a>

                <div class="collapse {{ Request::is('admin/users*') ? 'show' : '' }}" id="usersMenu">
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/users') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/users">
                        All Users
                    </a>
                </div>
            </li>

            <!-- Collect Payment -->
            <li class="nav-item mb-2">
                <a class="nav-link text-white dropdown-toggle {{ Request::is('admin/payments*') ? 'active bg-primary rounded' : '' }}"
                    data-bs-toggle="collapse" href="#paymentMenu">
                    <i class="bi bi-cash-coin me-3"></i> Collect Payment
                </a>
                <div class="collapse {{ Request::is('admin/payments*') ? 'show' : '' }}" id="paymentMenu">
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/payments/pending') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/payments/pending">Pending Payments</a>
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/payments/paid') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/payments/paid">Paid Payments</a>
                </div>
            </li>

            <!-- Reports -->
            <li class="nav-item mb-2">
                <a class="nav-link text-white dropdown-toggle {{ Request::is('admin/reports*') ? 'active bg-primary rounded' : '' }}"
                    data-bs-toggle="collapse" href="#reportMenu">
                    <i class="bi bi-bar-chart me-3"></i> Reports
                </a>
                <div class="collapse {{ Request::is('admin/reports*') ? 'show' : '' }}" id="reportMenu">
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/reports/issued') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/reports/issued">Issued Books</a>
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/reports/overdue') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/reports/overdue">Overdue</a>
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/reports/inventory') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/reports/inventory">Inventory</a>
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/reports/export') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/reports/export">Export (PDF / CSV)</a>
                </div>
            </li>

            <!-- Settings -->
            <li class="nav-item mb-2">
                <a class="nav-link text-white dropdown-toggle {{ Request::is('admin/settings*') ? 'active bg-primary rounded' : '' }}"
                    data-bs-toggle="collapse" href="#settingsMenu">
                    <i class="bi bi-gear me-3"></i> Settings
                </a>
                <div class="collapse {{ Request::is('admin/settings*') ? 'show' : '' }}" id="settingsMenu">
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/settings') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/settings">General Settings</a>
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/settings/fine') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/settings/fine">Fine Amount Per Day</a>
                    <a class="nav-link text-white ps-5 py-2 {{ Request::is('admin/settings/email') ? 'active bg-primary rounded' : '' }}"
                        href="/admin/settings/email">Email Notifications</a>
                </div>
            </li>

        </ul>
    </div>

    <!-- User Profile Dropdown + Logout -->
    <div class="px-3 pb-4 mt-2 border-top border-secondary pt-3">
        <div class="dropdown">
            <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" href="#"
                data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle fs-4 me-3"></i>
                <div class="flex-grow-1">
                    <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                    <small class="d-block" style="color: #c0c8d0;">
                        {{ auth()->user()->email ?? 'admin@example.com' }}
                    </small>
                </div>
            </a>

            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow">
                <li>
                    <a class="dropdown-item" href="/admin/profile">
                        <i class="bi bi-person me-2"></i> My Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="/admin/settings">
                        <i class="bi bi-gear me-2"></i> Settings
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                        @csrf
                        @method('POST')
                        <button type="submit"
                            class="dropdown-item text-danger border-0 bg-transparent text-start w-100">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

</aside>
<style>
    .nav-link.bg-primary.rounded {
        background-color: #04beb3 !important;
        color: white !important;
    }

    .nav-link.dropdown-toggle.active.bg-primary.rounded {
        background-color: #343a40 !important;
        color: white !important;
    }

    .nav-link.dropdown-toggle.bg-primary.rounded {
        background-color: transparent !important;
        color: white !important;
    }

    .dropdown-item:hover {
        background-color: #04beb3 !important;
    }

    .nav-link:hover:not(.active):not(.parent-active),
    .dropdown-item:hover {
        background-color: rgba(4, 190, 179, 0.15) !important;
    }

    .nav-link.dropdown-toggle::after {
        color: inherit;
    }
</style>