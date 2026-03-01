<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Macuin') - Internal Client</title>
    <!-- Keep the browser tab title relevant but concise -->

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --brand-main: #1C3C87;
            /* Dark Blue */
            --brand-light: #EBF1FC;
            /* Light blue for active states */
            --bg-color: #F8F9FA;
            /* Light grey background */
            --text-main: #1F2937;
            --text-muted: #6B7280;
            --danger-text: #DC2626;
            --danger-bg: #FEE2E2;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        /* --- Navbar Styles --- */
        .macuin-navbar {
            background-color: #FFFFFF !important;
            border-bottom: 1px solid #E5E7EB;
            padding: 0.75rem 2rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .macuin-navbar .navbar-brand {
            color: var(--brand-main);
            font-weight: 700;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .macuin-navbar .navbar-brand i {
            background-color: var(--brand-main);
            color: white;
            padding: 0.35rem 0.45rem;
            border-radius: 0.35rem;
            font-size: 1.1rem;
        }

        .macuin-nav-links {
            display: flex;
            gap: 0.5rem;
            margin-left: 2rem;
        }

        .macuin-nav-link {
            color: var(--text-muted);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
        }

        .macuin-nav-link:hover {
            color: var(--brand-main);
            background-color: #F3F4F6;
        }

        .macuin-nav-link.active {
            color: var(--brand-main);
            background-color: var(--brand-light);
            font-weight: 600;
        }

        /* User Profile & Logout area */
        .macuin-user-area {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-main);
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            background-color: #F3F4F6;
            border-radius: 0.5rem;
            text-decoration: none;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--danger-text);
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            background-color: var(--danger-bg);
            border-radius: 0.5rem;
            text-decoration: none;
            transition: opacity 0.2s;
        }

        .logout-btn:hover {
            opacity: 0.8;
            color: var(--danger-text);
        }

        /* --- Global Component Styles --- */
        .main-container {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-title {
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 0.25rem;
            font-size: 1.75rem;
            letter-spacing: -0.025em;
        }

        .card {
            border: 1px solid #E5E7EB;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border-radius: 0.75rem;
        }

        .btn-primary {
            background-color: var(--brand-main);
            border-color: var(--brand-main);
            font-weight: 500;
            border-radius: 0.5rem;
            padding: 0.5rem 1.25rem;
        }

        .btn-primary:hover {
            background-color: #152d66;
            border-color: #152d66;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg macuin-navbar sticky-top">
        <div class="container-fluid px-0">
            <div class="d-flex align-items-center">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <i class="bi bi-box-seam"></i>
                    Macuin
                </a>

                <div class="collapse navbar-collapse d-none d-lg-block">
                    <div class="macuin-nav-links">
                        <a href="{{ route('dashboard') }}"
                            class="macuin-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="bi bi-grid-1x2"></i> Panel de Ventas
                        </a>
                        <a href="{{ route('inventario.index') }}"
                            class="macuin-nav-link {{ request()->routeIs('inventario.*') ? 'active' : '' }}">
                            <i class="bi bi-box"></i> Inventario
                        </a>
                        <a href="{{ route('usuarios.index') }}"
                            class="macuin-nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                            <i class="bi bi-person"></i> Usuarios
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mobile toggler -->
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#mobileMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Right side Desktop -->
            <div class="macuin-user-area d-none d-lg-flex">
                <span class="user-badge">
                    <i class="bi bi-person text-muted"></i> Administrador
                </span>
                <a href="#" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i> Salir
                </a>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Collapse -->
    <div class="collapse d-lg-none macuin-navbar border-top" id="mobileMenu">
        <div class="d-flex flex-column gap-2 py-3">
            <a href="{{ route('dashboard') }}"
                class="macuin-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Panel de Ventas
            </a>
            <a href="{{ route('inventario.index') }}"
                class="macuin-nav-link {{ request()->routeIs('inventario.*') ? 'active' : '' }}">
                <i class="bi bi-box"></i> Inventario
            </a>
            <a href="{{ route('usuarios.index') }}"
                class="macuin-nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                <i class="bi bi-person"></i> Usuarios
            </a>
            <hr>
            <span class="user-badge mb-2 w-100 justify-content-center">
                <i class="bi bi-person"></i> Administrador
            </span>
            <a href="#" class="logout-btn w-100 justify-content-center">
                <i class="bi bi-box-arrow-right"></i> Salir
            </a>
        </div>
    </div>

    <main class="main-container">
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>