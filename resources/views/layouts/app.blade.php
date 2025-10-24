<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            transition: background 0.5s ease, color 0.5s ease;
            overflow-x: hidden;
        }

        /* Sidebar - Glassmorphism */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 240px;
            padding-top: 70px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 2px 0 12px rgba(0, 0, 0, 0.2);
            transition: left 0.4s ease, opacity 0.4s ease;
            z-index: 1000;
        }

        .sidebar.hidden {
            left: -240px;
            opacity: 0;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #333;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            position: relative;
            border-radius: 8px;
            margin: 4px 10px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background: rgba(13, 110, 253, 0.15);
            transform: translateX(5px);
            color: #0d6efd;
        }

        .sidebar a.active {
            background: rgba(13, 110, 253, 0.3);
            color: #0d6efd;
            font-weight: 700;
        }

        /* Ripple Effect */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(13, 110, 253, 0.4);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            pointer-events: none;
        }

        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* Navbar Glass Style */
        .navbar {
            background: rgba(255, 255, 255, 0.25) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            transition: background 0.3s ease;
        }

        .navbar-brand,
        .navbar-nav .nav-link {
            color: #222 !important;
            font-weight: 600;
        }

        .navbar button {
            background: none;
            border: none;
            color: #0d6efd;
            font-size: 1.6rem;
            transition: transform 0.3s ease;
        }

        .navbar button:hover {
            transform: rotate(90deg);
        }

        /* Content */
        .content {
            margin-left: 240px;
            padding: 25px;
            transition: margin-left 0.4s ease, opacity 0.5s ease;
            opacity: 0;
        }

        .content.expanded {
            margin-left: 0;
        }

        .fade-in {
            animation: fadeIn 0.6s ease forwards;
        }

        .fade-out {
            animation: fadeOut 0.5s ease forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(10px); }
        }

        /* Dark Mode Glass */
        body.dark-mode {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #eee;
        }

        body.dark-mode .sidebar {
            background: rgba(20, 20, 20, 0.6);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        body.dark-mode .sidebar a {
            color: #ccc;
        }

        body.dark-mode .sidebar a:hover {
            background: rgba(13, 202, 240, 0.2);
            color: #0dcaf0;
        }

        body.dark-mode .navbar {
            background: rgba(15, 15, 15, 0.6) !important;
        }

        body.dark-mode .navbar button {
            color: #0dcaf0;
        }

        @media (max-width: 768px) {
            .sidebar {
                left: -240px;
            }

            .sidebar.show {
                left: 0;
            }

            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <!-- Navbar -->
        <nav class="navbar navbar-light fixed-top shadow-sm px-3">
            <div class="container-fluid">
                <button id="sidebarToggle"><i class="bi bi-list"></i></button>
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="bi bi-layers"></i> {{ config('app.name', 'Laravel') }}
                </a>
                <div class="d-flex align-items-center gap-3">
                    <button id="darkModeToggle"><i class="bi bi-moon-fill"></i></button>
                </div>
            </div>
        </nav>

        <!-- Sidebar -->
        <div class="sidebar d-flex flex-column justify-content-between" id="sidebar">
        <div>
        <a href="{{ url('/profile') }}"><i class="bi bi-person"></i> Profil</a>
        <a href="{{ url('/daftarcrud') }}"><i class="bi bi-list-task"></i> Daftar CRUD</a>
        <a href="{{ url('/dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ url('/data') }}"><i class="bi bi-database"></i> Data</a>
        <a href="#"><i class="bi bi-gear"></i> Pengaturan</a>
        </div>

        <!-- Bagian bawah sidebar: Nama pengguna -->
        <div class="text-center p-3 border-top" style="font-size: 14px; color: #555;">
        <i class="bi bi-person-circle"></i>
        {{ Auth::user()->name ?? 'Guest' }}
        </div>
        </div>


        <!-- Content -->
        <div class="content fade-in" id="content">
            <main class="pt-4 mt-4">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('content');
        const toggle = document.getElementById('sidebarToggle');
        const darkToggle = document.getElementById('darkModeToggle');
        const currentPath = window.location.pathname;

        // INIT
        (function initLayout() {
            const sidebarState = localStorage.getItem('sidebar');
            if (sidebarState === 'hidden') {
                sidebar.classList.add('hidden');
                content.classList.add('expanded');
            }

            const theme = localStorage.getItem('theme');
            if (theme === 'dark') document.body.classList.add('dark-mode');
        })();

        // ACTIVE LINK
        document.querySelectorAll('.sidebar a').forEach(link => {
            if (link.getAttribute('href') === currentPath) link.classList.add('active');
        });

        // SIDEBAR TOGGLE
        toggle.addEventListener('click', () => {
            if (window.innerWidth < 768) {
                sidebar.classList.toggle('show');
            } else {
                sidebar.classList.toggle('hidden');
                content.classList.toggle('expanded');
                localStorage.setItem('sidebar', sidebar.classList.contains('hidden') ? 'hidden' : 'shown');
            }
        });

        // DARK MODE TOGGLE
        darkToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            const icon = darkToggle.querySelector('i');
            icon.classList.toggle('bi-moon-fill');
            icon.classList.toggle('bi-brightness-high-fill');
            localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
        });

        // FADE ANIMATIONS
        window.addEventListener('load', () => {
            content.classList.add('fade-in');
        });

        document.querySelectorAll('.sidebar a, a.nav-link').forEach(link => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                if (href && href.startsWith('http') === false && !href.startsWith('#')) {
                    e.preventDefault();
                    content.classList.remove('fade-in');
                    content.classList.add('fade-out');
                    setTimeout(() => window.location.href = href, 400);
                }
            });
        });

        // RIPPLE EFFECT
        document.querySelectorAll('.sidebar a').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                ripple.classList.add('ripple');
                this.appendChild(ripple);

                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                ripple.style.left = `${x}px`;
                ripple.style.top = `${y}px`;

                setTimeout(() => ripple.remove(), 600);
            });
        });
    </script>
</body>
</html>
