<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Winz Food Surabaya</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            overflow-x: hidden;
        }

        #sidebar {
            height: 100vh;
        }

        @media (max-width: 768px) {
            #sidebar {
                position: fixed;
                z-index: 1000;
                height: 100%;
                width: 75%;
                background-color: white;
                left: -75%;
                transition: all 0.3s ease;
            }

            #sidebar.active {
                left: 0;
            }

            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }

            .overlay.active {
                display: block;
            }
        }
    </style>
</head>

<body>
    <div id="app">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/dashboard') }}">
                    Winz Food Surabaya
                </a>
                <button class="navbar-toggler" type="button" id="menuToggle">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        @guest
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <div class="overlay" id="overlay"></div>

        <div class="container-fluid">
            <div class="row">
                @auth
                    @if (Auth::user()->role === 'admin')
                        <!-- Sidebar -->
                        <nav id="sidebar" class="col-md-3 col-lg-2 bg-light sidebar shadow-sm">
                            <div class="position-sticky pt-3">
                                <ul class="nav flex-column">
                                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('produk.index') }}">Kelola
                                            Produk</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('pesanan.index') }}">Kelola
                                            Pesanan</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('preorder.index') }}">Kelola
                                            Pre-Order</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('event.index') }}">Kelola
                                            Event</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('kantin.index') }}">Kelola
                                            Kantin</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('customer.index') }}">Kelola
                                            Customer</a></li>
                                    <li class="nav-item"><a class="nav-link"
                                            href="{{ route('penjualan.index') }}">Penjualan</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('profil_toko.index') }}">Profil
                                            Toko</a></li>
                                </ul>
                            </div>
                        </nav>
                    @endif
                @endauth

                <!-- Main Content -->
                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });

        overlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
    </script>
</body>

</html>
