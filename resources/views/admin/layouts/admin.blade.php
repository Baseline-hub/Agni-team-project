<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> --}}
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- DataTables + Bootstrap 5 integration -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css">
    <!--Sidebar cdn-->
	{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script> --}}
	<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <style>
        html, body { height: 100%; margin: 0; }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }
        #sidebar {
            width: 250px;
            min-width: 250px;
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
        }
        #sidebar.hidden { left: -250px; }
        
        #page-content-wrapper {
            transition: all 0.3s ease;
            margin-left: 250px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        #page-content-wrapper.full { margin-left: 0; }
        
        main { flex: 1 0 auto; }
        footer { flex-shrink: 0; }
        
        /* Mobile */
        @media (max-width: 768px) {
            #sidebar { left: -250px; }
            #sidebar.show-mobile { left: 0; }
            #page-content-wrapper { margin-left: 0; }
        }

        .bg-gradient-primary {
    background: linear-gradient(135deg, #6f42c1, #4e2a8a) !important;
}
.nav-link.active {
    font-weight: 500;
}
    </style>
</head>
<body class="bg-light">

    <!-- Sidebar -->
    @include('admin.partials.admin-sidebar')

    <!-- Main Content Wrapper -->
    <div id="page-content-wrapper">
        
        <!-- Header -->
        @include('admin.partials.admin-header')
        
        <!-- Page Content -->
        <main class="container-fluid p-4">
            @yield('content')
        </main>
        
        <!-- Footer -->
        @include('admin.partials.admin-footer')
        
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        const wrapper = document.getElementById('page-content-wrapper');
        const toggleBtn = document.getElementById('sidebarToggle');

        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('show-mobile');
            } else {
                sidebar.classList.toggle('hidden');
                wrapper.classList.toggle('full');
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show-mobile');
            } else {
                sidebar.classList.remove('hidden');
                wrapper.classList.add('full');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>