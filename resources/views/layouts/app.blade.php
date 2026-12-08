<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Ban Motor Jaya - Sistem Manajemen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Tema Dark Mode */
        body { background-color: #0f1115; color: #e2e8f0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* Sidebar Gelap */
        .sidebar { min-height: 100vh; background-color: #09090b; border-right: 1px solid #27272a; color: #fff; display: flex; flex-direction: column; }
        .sidebar .brand { padding: 20px; font-size: 1.2rem; font-weight: bold; border-bottom: 1px solid #27272a; color: #fff; text-decoration: none; display: block; letter-spacing: 1px; }
        .sidebar .nav-link { color: #a1a1aa; padding: 15px 20px; font-weight: 500; transition: 0.3s; border-left: 3px solid transparent; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: rgba(59, 130, 246, 0.1); color: #3b82f6; border-left: 3px solid #3b82f6; }
        .sidebar .nav-link i { margin-right: 10px; width: 20px; text-align: center; }
        
        /* Topbar */
        .topbar { background-color: #09090b; padding: 15px 20px; border-bottom: 1px solid #27272a; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        
        /* Card Custom */
        .card-custom { background-color: #18181b; border: 1px solid #27272a; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.3); }
        
        /* Tabel */
        .table { color: #e2e8f0; margin-bottom: 0; }
        .table thead { background-color: #09090b; color: #a1a1aa; border-bottom: 1px solid #27272a; }
        .table tbody tr { border-bottom: 1px solid #27272a; transition: 0.2s; }
        .table tbody tr:hover { background-color: rgba(255, 255, 255, 0.05); color: #fff; }
        .table td, .table th { border: none; padding: 15px; }
        
        /* Badge Stok */
        .badge-success { background-color: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid #10b981; }
        .badge-danger { background-color: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; }
        
        /* Alert */
        .alert-success { background-color: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; color: #10b981; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block sidebar p-0">
                <a href="{{ route('bans.index') }}" class="brand">
                    <i class="fas fa-industry text-primary me-2"></i> PT Ban Motor
                </a>
                <ul class="nav flex-column mt-3 flex-grow-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('bans.*') ? 'active' : '' }}" href="{{ route('bans.index') }}">
                            <i class="fas fa-boxes"></i> Data Stok Ban
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="fas fa-home"></i> Kembali ke Dashboard
                        </a>
                    </li>
                </ul>
                
                <!-- Tombol Logout -->
                <div class="mt-auto mb-4 px-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 fw-bold" style="border-radius: 8px;">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-md-4">
                <div class="topbar">
                    <h5 class="mb-0 fw-bold text-light">Sistem Manajemen Pabrik</h5>
                    <span class="text-secondary"><i class="fas fa-user-circle me-1"></i> Admin Produksi</span>
                </div>
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>