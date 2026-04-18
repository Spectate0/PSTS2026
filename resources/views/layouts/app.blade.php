<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Nilai - PSTS WebPro 8')</title>
    
    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #64748b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
        }
        
        body { background-color: #f8fafc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        .navbar { 
            background: linear-gradient(135deg, var(--primary), #3730a3) !important; 
            box-shadow: 0 2px 10px rgba(79,70,229,0.3);
        }
        
        .navbar-brand { 
            font-weight: 700 !important; 
            font-size: 1.6rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .card { 
            border: none; 
            border-radius: 16px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
        }
        
        .btn { 
            border-radius: 12px; 
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }
        
        .btn:hover { transform: translateY(-2px); }
        
        .table { border-radius: 12px; overflow: hidden; }
        .table thead th { background: linear-gradient(135deg, var(--primary), #3730a3); color: white; }
        
        .badge { padding: 0.5em 1em; border-radius: 25px; font-weight: 600; }
        
        .avatar { width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), #3730a3); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
        
        @media (max-width: 768px) { .navbar-brand { font-size: 1.3rem; } }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-book-half me-2"></i>
                <span>Aplikasi Nilai</span>
                <span class="badge bg-light text-primary ms-2 fs-6">v1.0</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-3">
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 rounded-pill" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 rounded-pill active-nav" href="{{ route('grades.index') }}">
                            <i class="bi bi-journal-bookmark me-1"></i> Kelas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 rounded-pill" href="{{ route('students.index') }}">
                            <i class="bi bi-person-lines-fill me-1"></i> Siswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 rounded-pill" href="{{ route('teachers.index') }}">
                            <i class="bi bi-person-badge me-1"></i> Guru
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link px-3 py-2 rounded-pill dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-gear me-1"></i> Lainnya
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('subjects.index') }}"><i class="bi bi-book me-2"></i> Mata Pelajaran</a></li>
                            <li><a class="dropdown-item" href="{{ route('scores.index') }}"><i class="bi bi-clipboard-data me-2"></i> Nilai</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success border-start border-5 border-success alert-dismissible fade show position-fixed" 
             style="top: 100px; right: 20px; z-index: 9999; min-width: 350px;" role="alert">
            <div class="d-flex">
                <i class="bi bi-check-circle-fill fs-3 me-3 text-success flex-shrink-0"></i>
                <div>
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-start border-5 border-danger alert-dismissible fade show position-fixed" 
             style="top: 100px; right: 20px; z-index: 9999; min-width: 350px;" role="alert">
            <div class="d-flex">
                <i class="bi bi-exclamation-triangle-fill fs-3 me-3 text-danger flex-shrink-0"></i>
                <div>
                    <strong>Error!</strong> Periksa input berikut:
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Main Content -->
    <main class="pt-4 pb-5">
        <div class="container-fluid px-4">
            @yield('content')
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto hide alerts
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>