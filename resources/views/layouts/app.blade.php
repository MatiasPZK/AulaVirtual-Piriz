<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title','Aula Inteligente')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #5D7B6F;
            --accent-color: #A4C3A2;
            --bg-gradient-start: #EAE7D6;
            --bg-gradient-end: #D7F9FA;
            --sidebar-width: 260px;
        }

        body { 
            background: linear-gradient(135deg, var(--bg-gradient-start) 0%, var(--bg-gradient-end) 100%);
            min-height: 100vh;
            color: #495057;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding-top: 1.5rem;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease-in-out;
            z-index: 1050;
            border-right: 1px solid rgba(0,0,0,0.05);
        }

        .sidebar-brand {
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .nav-link {
            color: #6c757d;
            font-weight: 500;
            padding: 0.8rem 1.5rem;
            margin: 0.2rem 1rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .nav-link i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }

        .nav-link:hover {
            background-color: #f1f3f5;
            color: var(--primary-color);
            transform: translateX(3px);
        }

        .nav-link.active {
            background-color: var(--primary-color);
            color: white !important;
            box-shadow: 0 4px 12px rgba(93, 123, 111, 0.3);
        }

        .nav-link.active i {
            color: white !important;
        }

        .content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            transition: margin-left 0.3s ease-in-out;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .card { 
            border: none; 
            border-radius: 1rem; 
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); 
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.12);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .content {
                margin-left: 0;
            }
            .mobile-overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1040;
            }
            .mobile-overlay.show {
                display: block;
            }
        }
    </style>
</head>
<body>

    <div class="mobile-overlay" id="mobileOverlay"></div>

    @auth
        <nav class="sidebar d-flex flex-column" id="sidebar">
            <a href="{{ route('home') }}" class="sidebar-brand mt-3">
                <i class="fas fa-brain me-2"></i> Aula Inteligente
            </a>

            <ul class="nav flex-column w-100 mt-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('aulas.*') ? 'active' : '' }}" href="{{ route('aulas.index') }}">
                        <i class="fas fa-chalkboard"></i> Aulas
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('docentes.*') ? 'active' : '' }}" href="{{ route('docentes.index') }}">
                        <i class="fas fa-user-tie"></i> Docentes
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('materias.*') ? 'active' : '' }}" href="{{ route('materias.index') }}">
                        <i class="fas fa-book"></i> Materias
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('horarios.*') ? 'active' : '' }}" href="{{ route('horarios.index') }}">
                        <i class="fas fa-clock"></i> Horarios
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reservas.*') ? 'active' : '' }}" href="{{ route('reservas.index') }}">
                        <i class="fas fa-calendar-alt"></i> Reservas
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('focos.*') ? 'active' : '' }}" href="{{ route('focos.index') }}">
                        <i class="fas fa-lightbulb"></i> Focos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('aires.*') ? 'active' : '' }}" href="{{ route('aires.index') }}">
                        <i class="fas fa-fan"></i> Aires
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('muebles.*') ? 'active' : '' }}" href="{{ route('muebles.index') }}">
                        <i class="fas fa-couch"></i> Muebles
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cortinas.*') ? 'active' : '' }}" href="{{ route('cortinas.index') }}">
                        <i class="fas fa-window-maximize"></i> Cortinas
                    </a>
                </li>
            </ul>

            <div class="mt-auto mb-4 px-3">
                <div class="p-3 rounded-3 bg-light text-center">
                    <small class="text-muted d-block mb-2">Usuario conectado</small>
                    <div class="fw-bold text-dark">{{ auth()->user()->name }}</div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100 rounded-pill">
                            <i class="fas fa-sign-out-alt me-1"></i> Salir
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    <main class="content">
        @auth
            <nav class="navbar navbar-light bg-transparent d-lg-none mb-3">
                <div class="container-fluid">
                    <button class="btn btn-primary" type="button" id="sidebarToggle" style="background-color: #5D7B6F; border:none;">
                        <i class="fas fa-bars"></i> Menú
                    </button>
                    <span class="fw-bold text-dark">Aula Inteligente</span>
                </div>
            </nav>
        @endauth

        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert" style="border-left: 5px solid #198754;">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert" style="border-left: 5px solid #dc3545;">
                    <div>
                        <i class="fas fa-exclamation-triangle me-2"></i> <strong>Atención:</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <footer class="mt-auto text-center py-3 text-muted small">
            &copy; 2025 Aula Inteligente — Todos los derechos reservados
        </footer>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobileOverlay');
        const toggleBtn = document.getElementById('sidebarToggle');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        }
    </script>
</body>
</html>
