<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Panel') - {{ config('app.name', 'PJTKI') }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Dropzone -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css">

    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --info-color: #17a2b8;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            font-size: 0.95rem;
        }

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, #2c3e50 100%);
            color: white;
            transition: all 0.3s;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 250px;
            z-index: 1000;
            overflow-y: auto;
            max-height: 100vh;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2); 
            border-radius: 5px;
        }

        .sidebar .nav-link {
            color: #bdc3c7;
            padding: 12px 20px;
            margin: 2px 10px;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background-color: var(--secondary-color);
            color: white;
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.3);
        }

        .sidebar .nav-link i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }

        /* Dropdown/Collapse Menu Styles */
        .sidebar .collapse .nav-link {
            padding-left: 50px;
            font-size: 0.9rem;
            margin: 2px 10px;
        }

        .sidebar .nav-link[data-bs-toggle="collapse"] {
            position: relative;
        }

        .sidebar .nav-link[data-bs-toggle="collapse"]::after {
            content: "\f107";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            right: 20px;
            transition: transform 0.3s;
        }

        .sidebar .nav-link[data-bs-toggle="collapse"][aria-expanded="true"]::after {
            transform: rotate(-180deg);
        }

        .sidebar .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }

        .navbar-admin {
            background: white;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .main-content {
            margin-left: 250px;
            transition: all 0.3s;
            padding: 20px;
        }

        .sidebar-collapsed .main-content {
            margin-left: 80px;
        }

        .sidebar-collapsed .sidebar {
            width: 80px;
        }

        .sidebar-collapsed .sidebar .nav-text,
        .sidebar-collapsed .sidebar .nav-link::after {
            display: none;
        }

        .sidebar-collapsed .sidebar .sidebar-header h4,
        .sidebar-collapsed .sidebar .sidebar-header small,
        .sidebar-collapsed .sidebar .sidebar-footer .text {
            display: none;
        }
        
        .sidebar-collapsed .sidebar .nav-link {
            justify-content: center;
            padding: 12px;
        }
        
        .sidebar-collapsed .sidebar .nav-link i {
            margin-right: 0;
        }

        .stat-card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            border-left: 4px solid transparent;
            background: white;
            margin-bottom: 20px;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.12);
        }

        .stat-card.primary {
            border-left-color: var(--secondary-color);
        }

        .stat-card.success {
            border-left-color: var(--success-color);
        }

        .stat-card.warning {
            border-left-color: var(--warning-color);
        }

        .stat-card.danger {
            border-left-color: var(--danger-color);
        }

        .stat-card.info {
            border-left-color: var(--info-color);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .bg-primary-light {
            background-color: rgba(52, 152, 219, 0.1);
            color: var(--secondary-color);
        }

        .bg-success-light {
            background-color: rgba(39, 174, 96, 0.1);
            color: var(--success-color);
        }

        .bg-warning-light {
            background-color: rgba(243, 156, 18, 0.1);
            color: var(--warning-color);
        }

        .bg-danger-light {
            background-color: rgba(231, 76, 60, 0.1);
            color: var(--danger-color);
        }

        .bg-info-light {
            background-color: rgba(23, 162, 184, 0.1);
            color: var(--info-color);
        }
        
        .bg-purple-light {
             background-color: rgba(111, 66, 193, 0.1);
             color: #6f42c1;
        }

        .chart-container,
        .table-container,
        .card-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .table-container {
            padding: 0;
            overflow: hidden;
        }

        .table-container .table-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            background: #f8f9fa;
        }

        .table-container .table-responsive {
            padding: 0 20px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 1.8rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .page-header .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e9ecef;
        }

        .badge-status {
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .badge-approved {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-rejected {
            background-color: #f8d7da;
            color: #721c24; 
        }

        .badge-processing {
            background-color: #cce5ff;
            color: #004085;
        }

        .badge-flown {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .badge-completed {
            background-color: #d4edda;
            color: #155724;
        }
        
        /* Specific Admin Colors */
        .text-sales { color: var(--secondary-color); }
        .text-finance { color: var(--success-color); }
        .text-agency { color: var(--warning-color); }
        .text-training { color: #6f42c1; }

        @media (max-width: 768px) {
            .sidebar {
                margin-left: -250px;
            }

            .sidebar.show {
                margin-left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar-collapsed .main-content {
                margin-left: 0;
            }

            .stat-card {
                margin-bottom: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="container-fluid p-0">
        <!-- Sidebar -->
        @auth
            @php
                $user = Auth::user();
                $roleDisplay = match($user->role) {
                    'admin' => 'Administrator',
                    'sales' => 'Manager Sales',
                    'finance' => 'Manager Finance',
                    'agency' => 'Manager Agensi',
                    'training' => 'Manager Training',
                    'agency_partner' => 'Mitra Agensi',
                    'training_partner' => 'Mitra Pelatihan',
                    'sales_partner' => 'Mitra Sales',
                    'candidate' => 'Kandidat',
                    default => 'User'
                };
                
                // Hide sidebar for Manager roles and Candidates as requested
                $hideSidebar = in_array($user->role, ['sales', 'finance', 'agency', 'training', 'candidate', 'user']);
            @endphp
            
            @unless($hideSidebar)
            <nav class="sidebar" id="sidebarMenu">
                <div class="sidebar-header">
                    <h4 class="mb-1">
                        <i class="fas fa-user-tie me-2"></i>
                        <span class="nav-text">{{ config('app.name', 'PJTKI') }}</span>
                    </h4>
                    <small class="text-muted nav-text">
                        {{ $roleDisplay }}
                    </small>
                </div>

                <ul class="nav flex-column mt-3">
                    {{-- COMMON MENU --}}
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>

                    {{-- SUPER ADMIN MENU --}}
                    @if($user->role == 'admin')
                        <div class="sidebar-heading text-muted small px-3 mt-3 mb-1 nav-text">MENU UTAMA</div>

                        {{-- Total Peserta --}}
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('admin.candidates.index') ? 'active' : '' }}" href="{{ route('admin.candidates.index') }}">
                                <i class="fas fa-users text-white"></i>
                                <span class="nav-text">Total Peserta</span>
                                <span class="badge bg-primary ms-auto">{{ \App\Models\User::where('role', 'candidate')->count() }}</span>
                            </a>
                        </li>

                        {{-- Total Jobs --}}
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('admin.jobs.index') ? 'active' : '' }}" href="{{ route('admin.jobs.index') }}">
                                <i class="fas fa-briefcase text-white"></i>
                                <span class="nav-text">Total Jobs</span>
                                <span class="badge bg-success ms-auto">{{ \App\Models\Job::count() }}</span>
                            </a>
                        </li>

                        {{-- Pelatihan --}}
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('admin.trainings.index') ? 'active' : '' }}" href="{{ route('admin.trainings.index') }}">
                                <i class="fas fa-graduation-cap text-white"></i>
                                <span class="nav-text">Pelatihan</span>
                                <span class="badge bg-info ms-auto">{{ \App\Models\Training::count() }}</span>
                            </a>
                        </li>

                        {{-- Mitra Agensi --}}
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('admin.agencies.index') ? 'active' : '' }}" href="{{ route('admin.agencies.index') }}">
                                <i class="fas fa-building text-white"></i>
                                <span class="nav-text">Mitra Agensi</span>
                                <span class="badge bg-warning text-dark ms-auto">{{ \App\Models\Agency::count() }}</span>
                            </a>
                        </li>

                        {{-- Users Custom --}}
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('admin.custom-users.*') ? 'active' : '' }}" href="{{ route('admin.custom-users.index') }}">
                                <i class="fas fa-user-cog text-white"></i>
                                <span class="nav-text">Custom User</span>
                                <span class="badge bg-secondary ms-auto">{{ \App\Models\User::custom()->count() }}</span>
                            </a>
                        </li>

                        {{-- Artikel --}}
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('admin.articles.index') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}">
                                <i class="fas fa-newspaper text-white"></i>
                                <span class="nav-text">Kelola Artikel</span>
                                <span class="badge bg-danger ms-auto">{{ \App\Models\Article::count() }}</span>
                            </a>
                        </li>

                        <div class="sidebar-heading text-muted small px-3 mt-3 mb-1 nav-text">MANAJEMEN UTAMA</div>
                        
                        {{-- 1. Manager Sales --}}
                        <li class="nav-item">
                            <a class="nav-link collapsed" href="#salesSubmenu" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fas fa-bullhorn text-info"></i>
                                <span class="nav-text">Manager Sales</span>
                            </a>
                            <div class="collapse {{ Request::is('admin/sales*') ? 'show' : '' }}" id="salesSubmenu">
                                <ul class="nav flex-column">
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.sales-partners.index') ? 'active' : '' }}" href="{{ route('admin.sales-partners.index') }}">Mitra Sales</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.sales.users') ? 'active' : '' }}" href="{{ route('admin.sales.users') }}">Kelola Sales User</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.sales.verification') ? 'active' : '' }}" href="{{ route('admin.sales.verification') }}">Verifikasi/Banned</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.sales.fee') ? 'active' : '' }}" href="{{ route('admin.sales.fee') }}">Fee Sales</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.sales.requirements') ? 'active' : '' }}" href="{{ route('admin.sales.requirements') }}">Custom Persyaratan</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.sales.payout') ? 'active' : '' }}" href="{{ route('admin.sales.payout') }}">Custom Payout</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        {{-- 2. Manager Keuangan --}}
                        <li class="nav-item">
                            <a class="nav-link collapsed" href="#financeSubmenu" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fas fa-money-bill-wave text-success"></i>
                                <span class="nav-text">Manager Keuangan</span>
                            </a>
                            <div class="collapse {{ Request::is('admin/finance*') ? 'show' : '' }}" id="financeSubmenu">
                                <ul class="nav flex-column">
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.finance.revenue') ? 'active' : '' }}" href="{{ route('admin.finance.revenue') }}">Revenue & Profit</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.finance.transactions') ? 'active' : '' }}" href="{{ route('admin.finance.transactions') }}">Transaksi Divisi</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.finance.cost') ? 'active' : '' }}" href="{{ route('admin.finance.cost') }}">Cost & Tax</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.finance.payout') ? 'active' : '' }}" href="{{ route('admin.finance.payout') }}">Sistem Payout</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        {{-- 3. Manager Agensi --}}
                        <li class="nav-item">
                            <a class="nav-link collapsed" href="#agencySubmenu" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fas fa-building text-warning"></i>
                                <span class="nav-text">Manager Agensi</span>
                            </a>
                            <div class="collapse {{ Request::is('admin/agency*') ? 'show' : '' }}" id="agencySubmenu">
                                <ul class="nav flex-column">
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.agency-partners.index') ? 'active' : '' }}" href="{{ route('admin.agency-partners.index') }}">Mitra Agensi</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.agencies.index') ? 'active' : '' }}" href="{{ route('admin.agencies.index') }}">Kelola Agensi/P3MI</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.agency.verification') ? 'active' : '' }}" href="{{ route('admin.agency.verification') }}">Verifikasi/Banned</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.agency.countries') ? 'active' : '' }}" href="{{ route('admin.agency.countries') }}">Daftar Negara</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.agency.pricing') ? 'active' : '' }}" href="{{ route('admin.agency.pricing') }}">Mengatur Harga</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        {{-- 4. Manager LPK --}}
                        <li class="nav-item">
                            <a class="nav-link collapsed" href="#lpkSubmenu" data-bs-toggle="collapse" aria-expanded="false">
                                <i class="fas fa-graduation-cap" style="color: #6f42c1;"></i>
                                <span class="nav-text">Manager LPK</span>
                            </a>
                            <div class="collapse {{ Request::is('admin/training*') ? 'show' : '' }}" id="lpkSubmenu">
                                <ul class="nav flex-column">
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.training-partners.index') ? 'active' : '' }}" href="{{ route('admin.training-partners.index') }}">Mitra Training</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::routeIs('admin.trainings.index') ? 'active' : '' }}" href="{{ route('admin.trainings.index') }}">Kelola LPK</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#">Valuta Asing</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#">Digital Marketing</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#">Logistik</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <div class="sidebar-heading text-muted small px-3 mt-3 mb-1 nav-text">SYSTEM</div>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('admin.permissions.index') ? 'active' : '' }}" href="{{ route('admin.permissions.index') }}">
                                <i class="fas fa-shield-alt"></i>
                                <span class="nav-text">Permissions</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-cogs"></i>
                                <span class="nav-text">Pengaturan</span>
                            </a>
                        </li>
                    
                    {{-- ROLE-SPECIFIC MENUS FOR OTHER USERS --}}
                    @elseif($user->role == 'finance')
                        <div class="sidebar-heading text-muted small px-3 mt-3 mb-1 nav-text">MANAGER KEUANGAN</div>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('admin.finance.index') ? 'active' : '' }}" href="{{ route('admin.finance.index') }}">
                                <i class="fas fa-tachometer-alt text-success"></i>
                                <span class="nav-text">Dashboard Keuangan</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.finance.index') }}">
                                <i class="fas fa-exchange-alt text-success"></i>
                                <span class="nav-text">Transaksi</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.finance.index') }}">
                                <i class="fas fa-cogs text-success"></i>
                                <span class="nav-text">Pengaturan</span>
                            </a>
                        </li>

                    @elseif($user->role == 'sales')
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-ticket-alt"></i>
                                <span class="nav-text">Voucher</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-handshake"></i>
                                <span class="nav-text">Mitra</span>
                            </a>
                        </li>
                    
                    {{-- AGENCY PARTNER MENU --}}
                    @elseif($user->role == 'agency_partner')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('jobs.index') ? 'active' : '' }}" href="{{ route('jobs.index') }}">
                                <i class="fas fa-briefcase"></i>
                                <span class="nav-text">Job Offers</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-users"></i>
                                <span class="nav-text">Kandidat</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-file-invoice-dollar"></i>
                                <span class="nav-text">Keuangan</span>
                            </a>
                        </li>

                    {{-- CANDIDATE MENU --}}
                    @elseif($user->role == 'candidate')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('jobs.index') ? 'active' : '' }}" href="{{ Route::has('jobs.index') ? route('jobs.index') : '#' }}">
                                <i class="fas fa-briefcase"></i>
                                <span class="nav-text">Lowongan Kerja</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('jobs.index') ? 'active' : '' }}" href="{{ Route::has('jobs.index') ? route('jobs.index') : '#' }}">
                                <i class="fas fa-user-tie"></i>
                                <span class="nav-text">Job Mandiri</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('trainings.index') ? 'active' : '' }}" href="{{ Route::has('trainings.index') ? route('trainings.index') : '#' }}">
                                <i class="fas fa-graduation-cap"></i>
                                <span class="nav-text">Pelatihan Saya</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('document-processing') ? 'active' : '' }}" href="{{ Route::has('document-processing') ? route('document-processing') : '#' }}">
                                <i class="fas fa-file-alt"></i>
                                <span class="nav-text">Dokumen Saya</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('applications.index') ? 'active' : '' }}" href="{{ Route::has('applications.index') ? route('applications.index') : '#' }}">
                                <i class="fas fa-file-signature"></i>
                                <span class="nav-text">Lamaran Saya</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">
                                <i class="fas fa-user-circle"></i>
                                <span class="nav-text">Profil Saya</span>
                            </a>
                        </li>

                    {{-- MITRA AGENCY MENU --}}
                    @elseif($user->role == 'agency_partner')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('agency.candidates.index') ? 'active' : '' }}" href="{{ Route::has('agency.candidates.index') ? route('agency.candidates.index') : '#' }}">
                                <i class="fas fa-id-card"></i>
                                <span class="nav-text">Peserta Masuk</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('agency.candidates.flown') ? 'active' : '' }}" href="{{ Route::has('agency.candidates.flown') ? route('agency.candidates.flown') : '#' }}">
                                <i class="fas fa-plane-departure"></i>
                                <span class="nav-text">Peserta Terbang</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('agency.candidates.process') ? 'active' : '' }}" href="{{ Route::has('agency.candidates.process') ? route('agency.candidates.process') : '#' }}">
                                <i class="fas fa-tasks"></i>
                                <span class="nav-text">Peserta Proses</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('agency.partners') ? 'active' : '' }}" href="{{ Route::has('agency.partners') ? route('agency.partners') : '#' }}">
                                <i class="fas fa-users"></i>
                                <span class="nav-text">Total Mitra bergabung</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('agency.profile') ? 'active' : '' }}" href="{{ Route::has('agency.profile') ? route('agency.profile') : '#' }}">
                                <i class="fas fa-building"></i>
                                <span class="nav-text">Profil Agensi</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('agency.finance') ? 'active' : '' }}" href="{{ Route::has('agency.finance') ? route('agency.finance') : '#' }}">
                                <i class="fas fa-wallet"></i>
                                <span class="nav-text">Keuangan</span>
                            </a>
                        </li>

                    {{-- MITRA TRAINING MENU --}}
                    @elseif($user->role == 'training_partner')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('training.create') ? 'active' : '' }}" href="{{ Route::has('training.create') ? route('training.create') : '#' }}">
                                <i class="fas fa-plus-square"></i>
                                <span class="nav-text">Tambah Pelatihan</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('training.programs') ? 'active' : '' }}" href="{{ Route::has('training.programs') ? route('training.programs') : '#' }}">
                                <i class="fas fa-book"></i>
                                <span class="nav-text">Kelola Program</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('training.students') ? 'active' : '' }}" href="{{ Route::has('training.students') ? route('training.students') : '#' }}">
                                <i class="fas fa-users"></i>
                                <span class="nav-text">Data Peserta</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('training.students.passed') ? 'active' : '' }}" href="{{ Route::has('training.students.passed') ? route('training.students.passed') : '#' }}">
                                <i class="fas fa-user-check"></i>
                                <span class="nav-text">Peserta Lolos</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('training.students.process') ? 'active' : '' }}" href="{{ Route::has('training.students.process') ? route('training.students.process') : '#' }}">
                                <i class="fas fa-user-cog"></i>
                                <span class="nav-text">Peserta Proses</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('training.students.pending') ? 'active' : '' }}" href="{{ Route::has('training.students.pending') ? route('training.students.pending') : '#' }}">
                                <i class="fas fa-user-clock"></i>
                                <span class="nav-text">Peserta Pending</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('training.certificates') ? 'active' : '' }}" href="{{ Route::has('training.certificates') ? route('training.certificates') : '#' }}">
                                <i class="fas fa-certificate"></i>
                                <span class="nav-text">Sertifikasi</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('training.profile') ? 'active' : '' }}" href="{{ Route::has('training.profile') ? route('training.profile') : '#' }}">
                                <i class="fas fa-school"></i>
                                <span class="nav-text">Profil LPK</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('training.finance') ? 'active' : '' }}" href="{{ Route::has('training.finance') ? route('training.finance') : '#' }}">
                                <i class="fas fa-file-invoice-dollar"></i>
                                <span class="nav-text">Keuangan</span>
                            </a>
                        </li>

                    {{-- MITRA SALES MENU --}}
                    @elseif($user->role == 'sales_partner')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('sales.candidates.index') ? 'active' : '' }}" href="{{ Route::has('sales.candidates.index') ? route('sales.candidates.index') : '#' }}">
                                <i class="fas fa-id-card"></i>
                                <span class="nav-text">Peserta Masuk</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('sales.candidates.training') ? 'active' : '' }}" href="{{ Route::has('sales.candidates.training') ? route('sales.candidates.training') : '#' }}">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <span class="nav-text">Peserta Berlatih</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('sales.candidates.flown') ? 'active' : '' }}" href="{{ Route::has('sales.candidates.flown') ? route('sales.candidates.flown') : '#' }}">
                                <i class="fas fa-plane"></i>
                                <span class="nav-text">Peserta Terbang</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('sales.vouchers') ? 'active' : '' }}" href="{{ Route::has('sales.vouchers') ? route('sales.vouchers') : '#' }}">
                                <i class="fas fa-ticket-alt"></i>
                                <span class="nav-text">Kelola Voucher</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('sales.promotions') ? 'active' : '' }}" href="{{ Route::has('sales.promotions') ? route('sales.promotions') : '#' }}">
                                <i class="fas fa-bullhorn"></i>
                                <span class="nav-text">Promosi</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('sales.reports') ? 'active' : '' }}" href="{{ Route::has('sales.reports') ? route('sales.reports') : '#' }}">
                                <i class="fas fa-chart-pie"></i>
                                <span class="nav-text">Laporan Sales</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('sales.finance') ? 'active' : '' }}" href="{{ Route::has('sales.finance') ? route('sales.finance') : '#' }}">
                                <i class="fas fa-wallet"></i>
                                <span class="nav-text">Keuangan</span>
                            </a>
                        </li>
                    @endif
                    
                    <li class="nav-item mt-5 mb-5">
                         <a class="nav-link text-danger" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i>
                            <span class="nav-text">Logout</span>
                        </a>
                    </li>
                </ul>
            </nav>
            @endunless
        @endauth

        <!-- Main Content -->
        <div class="main-content"style="{{ (!auth()->check() || (isset($hideSidebar) && $hideSidebar)) ? 'margin-left: 0;' : '' }}">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-admin mb-4 rounded-3">
                <div class="container-fluid">
                    @auth
                        @unless(isset($hideSidebar) && $hideSidebar)
                        <button class="btn btn-link text-dark" id="sidebarToggle">
                            <i class="fas fa-bars"></i>
                        </button>
                        @endunless
                    @else
                        <a class="navbar-brand" href="{{ url('/') }}">
                            <i class="fas fa-handshake me-2 text-primary"></i>PJTKI
                        </a>
                    @endauth

                    @auth
                        @if($user->role == 'candidate')
                        <div class="collapse navbar-collapse justify-content-center" id="candidateNavbar">
                            <ul class="navbar-nav mb-2 mb-lg-0">
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::routeIs('candidate.dashboard') ? 'active fw-bold text-primary' : '' }}" href="{{ route('candidate.dashboard') }}">
                                        <i class="fas fa-home me-1"></i> Beranda
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::routeIs('candidate.jobs') ? 'active fw-bold text-primary' : '' }}" href="{{ route('candidate.jobs') }}">
                                        <i class="fas fa-briefcase me-1"></i> Job Offer
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::routeIs('candidate.independent-jobs') ? 'active fw-bold text-primary' : '' }}" href="{{ route('candidate.independent-jobs') }}">
                                        <i class="fas fa-user-tie me-1"></i> Job Mandiri
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::routeIs('candidate.trainings') ? 'active fw-bold text-primary' : '' }}" href="{{ route('candidate.trainings') }}">
                                        <i class="fas fa-graduation-cap me-1"></i> Pelatihan
                                    </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-th-large me-1"></i> Lainnya
                                    </a>
                                    <ul class="dropdown-menu border-0 shadow">
                                        <li><a class="dropdown-item" href="{{ route('candidate.documents') }}">Dokumen Saya</a></li>
                                        <li><a class="dropdown-item" href="{{ route('candidate.applications') }}">Lamaran Saya</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        @endif
                    @endauth

                    <div class="d-flex align-items-center ms-auto">
                        @auth
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center text-dark" href="#" role="button" data-bs-toggle="dropdown">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" class="user-avatar me-2" alt="User">
                                    <span>{{ $user->name }}</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                    <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-user me-2"></i> Profil</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); document.getElementById('logout-form-auth').submit();">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </a>
                                        <form id="logout-form-auth" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <div class="d-flex gap-2">
                                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-sign-in-alt me-1"></i> Login
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-primary btn-sm text-white">
                                    <i class="fas fa-user-plus me-1"></i> Daftar
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            @yield('content')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <script>
        $(document).ready(function() {
            $('#sidebarToggle').on('click', function() {
                $('body').toggleClass('sidebar-collapsed');
            });

            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
