@extends('admin.layouts.admin')

@section('title', 'Advanced Dashboard')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js/dist/chart.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .clock-card {
            background: linear-gradient(135deg, #04beb3, #027368);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(4, 190, 179, 0.25);
            min-width: 260px;
            transition: transform 0.2s;
        }

        .clock-card:hover {
            transform: translateY(-3px);
        }

        .stat-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border-radius: 10px;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12) !important;
        }
    </style>
@endpush

@section('content')
    @include('admin.components.loader')

    <div class="container-fluid px-3 px-md-4">

        <!-- Header -->
        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
            <div>
                <h1 class="h3 mb-1 text-gray-800">Library Dashboard</h1>
                <p class="mb-0 text-muted">Welcome back, Admin! Here's what's happening in your library today.</p>
            </div>

            <div class="clock-card p-3 text-white" style="
                                 background: linear-gradient(135deg, #04beb3 0%, #027368 100%);
                                 border-radius: 12px;
                                 box-shadow: 0 6px 18px rgba(4, 190, 179, 0.35);
                                 min-width: 260px;
                                 max-width: 300px;
                                 border: 1px solid rgba(4, 190, 179, 0.4);
                                 transition: all 0.25s ease;
                             "
                onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 25px rgba(4,190,179,0.5)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 18px rgba(4,190,179,0.35)'">

                <div class="d-flex align-items-center gap-3">

                    <!-- Left: Clock Icon -->
                    <div class="flex-shrink-0">
                        <i class="far fa-clock" style="font-size: 2.6rem; opacity: 0.95;"></i>
                    </div>

                    <!-- Right: Time + Date/Day -->
                    <div class="text-end flex-grow-1">
                        <div class="fs-3 fw-bold" id="liveTime" style="letter-spacing: 2px; line-height: 1;">
                            Loading...
                        </div>

                        <div class="d-flex align-items-center justify-content-end gap-2 mt-1 fs-6 fw-medium opacity-90">
                            <span id="liveDate"></span>
                            <span class="opacity-75">•</span>
                            <span id="liveDay"></span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4">
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card stat-card shadow-sm h-100 border-0">
                    <div class="card-body p-3" style="background: linear-gradient(135deg, #04beb3, #038f86); color: white;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1 font-weight-bold">Total Books</h6>
                                <h3 class="mb-0">1,250</h3>
                            </div>
                            <i class="fas fa-book fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card stat-card shadow-sm h-100 border-0">
                    <div class="card-body p-3" style="background: linear-gradient(135deg, #04beb3, #037066); color: white;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1 font-weight-bold">Issued Books</h6>
                                <h3 class="mb-0">320</h3>
                            </div>
                            <i class="fas fa-book-reader fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card stat-card shadow-sm h-100 border-0">
                    <div class="card-body p-3" style="background: linear-gradient(135deg, #f39c12, #e67e22); color: white;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1 font-weight-bold">Overdue</h6>
                                <h3 class="mb-0">45</h3>
                            </div>
                            <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card stat-card shadow-sm h-100 border-0">
                    <div class="card-body p-3" style="background: linear-gradient(135deg, #04beb3, #03665e); color: white;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1 font-weight-bold">Total Users</h6>
                                <h3 class="mb-0">180</h3>
                            </div>
                            <i class="fas fa-users fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card stat-card shadow-sm h-100 border-0">
                    <div class="card-body p-3" style="background: linear-gradient(135deg, #04beb3, #048f80); color: white;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1 font-weight-bold">This Month Logins</h6>
                                <h3 class="mb-0">142</h3>
                            </div>
                            <i class="fas fa-sign-in-alt fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card stat-card shadow-sm h-100 border-0">
                    <div class="card-body p-3" style="background: linear-gradient(135deg, #e74c3c, #c0392b); color: white;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1 font-weight-bold">Pending Payments</h6>
                                <h3 class="mb-0">₹12,500</h3>
                            </div>
                            <i class="fas fa-rupee-sign fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <!-- Recent Activity -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header d-flex align-items-center" style="background: #04beb3; color: white;">
                        <h6 class="mb-0">
                            <i class="fas fa-history me-2"></i> Recent Activity
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">

                            <!-- Issued book -->
                            <div class="list-group-item px-4 py-3 border-bottom">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="rounded p-2" style="background: rgba(4, 190, 179, 0.12);">
                                            <i class="fas fa-book" style="color: #04beb3; font-size: 1.5rem;"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-semibold">Atomic Habits</h6>
                                        <p class="mb-1 text-muted small">
                                            Issued to <strong>Raijveer</strong>
                                        </p>
                                        <p class="mb-0 text-muted small">1 hour ago</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Returned book -->
                            <div class="list-group-item px-4 py-3 border-bottom">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="rounded p-2" style="background: rgba(4, 190, 179, 0.12);">
                                            <i class="fas fa-undo-alt" style="color: #04beb3; font-size: 1.5rem;"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-semibold">The Psychology of Money</h6>
                                        <p class="mb-1 text-muted small">• Morgan Housel</p>
                                        <p class="mb-0 text-muted small">Returned • 3 hours ago</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Added to inventory -->
                            <div class="list-group-item px-4 py-3">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="rounded p-2" style="background: rgba(4, 190, 179, 0.12);">
                                            <i class="fas fa-plus-circle" style="color: #04beb3; font-size: 1.5rem;"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-semibold">Fourth Wing</h6>
                                        <p class="mb-1 text-muted small">• Rebecca Yarros</p>
                                        <p class="mb-0 text-muted small">Added to inventory • Yesterday</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header d-flex align-items-center"
                        style="background:#04beb3; color:white; border-bottom:1px solid rgba(255,255,255,0.2);">
                        <h6 class="mb-0">
                            <i class="fas fa-bolt me-2"></i> Quick Actions
                        </h6>
                    </div>
                    <div class="card-body p-4" style="background:#f8f9fa;">
                        <div class="row g-3">

                            <!-- Add Book -->
                            <div class="col-6">
                                <button
                                    class="quick-action-box w-100 d-flex flex-column align-items-center justify-content-center gap-2"
                                    style="min-height:140px; border-radius:12px; border:1px solid #dee2e6; background:white; color:#333; transition:all 0.35s cubic-bezier(0.34,1.56,0.64,1); position:relative; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);"
                                    onmouseover="this.style.transform='translateY(-12px)'; this.style.boxShadow='0 16px 32px rgba(4,190,179,0.28)'; this.style.borderColor='#04beb3'; this.style.background='#04beb3'; this.style.color='white'; this.querySelectorAll('i,span').forEach(el => el.style.color='white');"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'; this.style.borderColor='#dee2e6'; this.style.background='white'; this.style.color='#333'; this.querySelectorAll('i,span').forEach(el => el.style.color='');">
                                    <i class="fas fa-plus fa-2x" style="transition:all 0.35s ease; color:#04beb3;"></i>
                                    <span class="fw-medium" style="transition:all 0.35s ease;">Add Book</span>
                                </button>
                            </div>

                            <!-- New Member -->
                            <div class="col-6">
                                <button
                                    class="quick-action-box w-100 d-flex flex-column align-items-center justify-content-center gap-2"
                                    style="min-height:140px; border-radius:12px; border:1px solid #dee2e6; background:white; color:#333; transition:all 0.35s cubic-bezier(0.34,1.56,0.64,1); position:relative; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);"
                                    onmouseover="this.style.transform='translateY(-12px)'; this.style.boxShadow='0 16px 32px rgba(4,190,179,0.28)'; this.style.borderColor='#04beb3'; this.style.background='#04beb3'; this.style.color='white'; this.querySelectorAll('i,span').forEach(el => el.style.color='white');"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'; this.style.borderColor='#dee2e6'; this.style.background='white'; this.style.color='#333'; this.querySelectorAll('i,span').forEach(el => el.style.color='');">
                                    <i class="fas fa-user-plus fa-2x" style="transition:all 0.35s ease; color:#04beb3;"></i>
                                    <span class="fw-medium" style="transition:all 0.35s ease;">New Member</span>
                                </button>
                            </div>

                            <!-- Issue Book -->
                            <div class="col-6">
                                <button
                                    class="quick-action-box w-100 d-flex flex-column align-items-center justify-content-center gap-2"
                                    style="min-height:140px; border-radius:12px; border:1px solid #dee2e6; background:white; color:#333; transition:all 0.35s cubic-bezier(0.34,1.56,0.64,1); position:relative; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);"
                                    onmouseover="this.style.transform='translateY(-12px)'; this.style.boxShadow='0 16px 32px rgba(4,190,179,0.28)'; this.style.borderColor='#04beb3'; this.style.background='#04beb3'; this.style.color='white'; this.querySelectorAll('i,span').forEach(el => el.style.color='white');"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'; this.style.borderColor='#dee2e6'; this.style.background='white'; this.style.color='#333'; this.querySelectorAll('i,span').forEach(el => el.style.color='');">
                                    <i class="fas fa-hand-holding fa-2x"
                                        style="transition:all 0.35s ease; color:#04beb3;"></i>
                                    <span class="fw-medium" style="transition:all 0.35s ease;">Issue Book</span>
                                </button>
                            </div>

                            <!-- Return Book -->
                            <div class="col-6">
                                <button
                                    class="quick-action-box w-100 d-flex flex-column align-items-center justify-content-center gap-2"
                                    style="min-height:140px; border-radius:12px; border:1px solid #dee2e6; background:white; color:#333; transition:all 0.35s cubic-bezier(0.34,1.56,0.64,1); position:relative; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);"
                                    onmouseover="this.style.transform='translateY(-12px)'; this.style.boxShadow='0 16px 32px rgba(4,190,179,0.28)'; this.style.borderColor='#04beb3'; this.style.background='#04beb3'; this.style.color='white'; this.querySelectorAll('i,span').forEach(el => el.style.color='white');"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'; this.style.borderColor='#dee2e6'; this.style.background='white'; this.style.color='#333'; this.querySelectorAll('i,span').forEach(el => el.style.color='');">
                                    <i class="fas fa-undo-alt fa-2x" style="transition:all 0.35s ease; color:#04beb3;"></i>
                                    <span class="fw-medium" style="transition:all 0.35s ease;">Return Book</span>
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Today's Summary & Payments -->
        <div class="row g-4 mt-2">
            <div class="col-lg-6">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-header text-white" style="background: #04beb3;">
                        <h6 class="mb-0"><i class="fas fa-chart-line me-2"></i>Today's Quick Stats</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3"><strong>15</strong> Books Issued Today</li>
                            <li class="mb-3"><strong>8</strong> Books Returned</li>
                            <li class="mb-3"><strong>₹2,800</strong> Collected (Fines)</li>
                            <li class="mb-3"><strong>42</strong> Active Users Online Now</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-header text-white" style="background: #04beb3;">
                        <h6 class="mb-0"><i class="fas fa-wallet me-2"></i>Payment Status</h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <h4 class="text-success fw-bold">₹45,000</h4>
                                <p class="mb-0 text-muted small">Paid This Month</p>
                            </div>
                            <div class="col-6 border-start">
                                <h4 class="text-danger fw-bold">₹12,500</h4>
                                <p class="mb-0 text-muted small">Unpaid / Pending</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <h4 class="mb-4 mt-5 text-gray-800">Analytics & Graphs</h4>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-header text-white" style="background: #04beb3;">
                        <h6 class="mb-0"><i class="fas fa-book-medical me-2"></i>Books Issued (Last 30 Days)</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="issuedTrendChart" height="180"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-header text-white" style="background: #04beb3;">
                        <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Payment Status Distribution</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="paymentPieChart" height="180"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-header text-white" style="background: #04beb3;">
                        <h6 class="mb-0"><i class="fas fa-users-cog me-2"></i>Daily User Logins - January 2026</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="loginBarChart" height="160"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-header text-white" style="background: #04beb3;">
                        <h6 class="mb-0"><i class="fas fa-book-open me-2"></i>Overall Book Status</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="bookStatusChart" height="160"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Issued Books -->
        <div class="card shadow-sm mt-5 border-0 mb-4">
            <div class="card-header text-white" style="background: #04beb3;">
                <h6 class="mb-0"><i class="fas fa-handshake me-2"></i>Recently Issued Books</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Book Title</th>
                                <th>User</th>
                                <th>Issued Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Laravel for Beginners</td>
                                <td>Rahul Sharma</td>
                                <td>14 Jan 2026</td>
                                <td>28 Jan 2026</td>
                                <td><span class="badge bg-success">On Time</span></td>
                            </tr>
                            <tr>
                                <td>Advanced PHP</td>
                                <td>Aman Verma</td>
                                <td>02 Jan 2026</td>
                                <td>16 Jan 2026</td>
                                <td><span class="badge bg-danger">Overdue</span></td>
                            </tr>
                            <tr>
                                <td>JavaScript Mastery</td>
                                <td>Neha Gupta</td>
                                <td>12 Jan 2026</td>
                                <td>26 Jan 2026</td>
                                <td><span class="badge bg-success">On Time</span></td>
                            </tr>
                            <tr>
                                <td>Tailwind CSS Guide</td>
                                <td>Vikram Singh</td>
                                <td>08 Jan 2026</td>
                                <td>22 Jan 2026</td>
                                <td><span class="badge bg-warning">Due Soon</span></td>
                            </tr>
                            <tr>
                                <td>Vue.js Advanced</td>
                                <td>Priya Mehta</td>
                                <td>15 Jan 2026</td>
                                <td>29 Jan 2026</td>
                                <td><span class="badge bg-success">On Time</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <!-- Charts -->
        <script>
            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top' } }
            };

            new Chart(document.getElementById('issuedTrendChart'), {
                type: 'line',
                data: {
                    labels: ['1 Jan', '4 Jan', '7 Jan', '10 Jan', '13 Jan', '16 Jan'],
                    datasets: [{
                        label: 'Books Issued',
                        data: [18, 25, 22, 30, 28, 35],
                        borderColor: '#04beb3',
                        backgroundColor: 'rgba(4, 190, 179, 0.12)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: { ...commonOptions }
            });

            new Chart(document.getElementById('paymentPieChart'), {
                type: 'pie',
                data: {
                    labels: ['Paid', 'Pending'],
                    datasets: [{
                        data: [45000, 12500],
                        backgroundColor: ['#04beb3', '#e74c3c'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: { ...commonOptions, plugins: { legend: { position: 'bottom' } } }
            });

            new Chart(document.getElementById('loginBarChart'), {
                type: 'bar',
                data: {
                    labels: ['1-5 Jan', '6-10 Jan', '11-15 Jan', '16 Jan'],
                    datasets: [{
                        label: 'User Logins',
                        data: [78, 92, 105, 48],
                        backgroundColor: '#04beb3'
                    }]
                },
                options: { ...commonOptions, plugins: { legend: { display: false } } }
            });

            new Chart(document.getElementById('bookStatusChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Available', 'Issued (On Time)', 'Overdue'],
                    datasets: [{
                        data: [930, 275, 45],
                        backgroundColor: ['#2ecc71', '#04beb3', '#e74c3c']
                    }]
                },
                options: { ...commonOptions, plugins: { legend: { position: 'bottom' } } }
            });
        </script>

        <!-- Real-time IST Clock -->
        <script>
            function updateISTClock() {
                const now = new Date();

                const time = now.toLocaleTimeString('en-IN', {
                    timeZone: 'Asia/Kolkata',
                    hour12: false,
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });

                const date = now.toLocaleDateString('en-IN', {
                    timeZone: 'Asia/Kolkata',
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                }).replace(',', '');

                const weekday = now.toLocaleDateString('en-IN', {
                    timeZone: 'Asia/Kolkata',
                    weekday: 'long'
                });

                document.getElementById('liveTime').textContent = time;
                document.getElementById('liveDate').textContent = date;
                document.getElementById('liveDay').textContent = weekday;
            }

            updateISTClock();
            setInterval(updateISTClock, 1000);
        </script>
    @endpush
@endsection