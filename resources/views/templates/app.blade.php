<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TIX ID</title>
    <link rel="shortcut icon"
        href="https://play-lh.googleusercontent.com/FcRZx_UEXN2uc7uKM5EKGn7Jmb65c8VVELlmligxdfUcjKKIpzFX0SHXFePllD2g4ik"
        type="image/x-icon">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    {{-- CDN Jquery : di prioritaskan jadi disimpan di head --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    {{-- CDN CSS Datatables--}}
    <link href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <img src="https://play-lh.googleusercontent.com/FcRZx_UEXN2uc7uKM5EKGn7Jmb65c8VVELlmligxdfUcjKKIpzFX0SHXFePllD2g4ik"
                class="me-2" alt="TIXID Logo" width="30" height="30">
            <a class="navbar-brand"> TIXID</a>
            <button data-mdb-collapse-init class="navbar-toggler" type="button" data-mdb-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse d-flex justify-content-between" id="navbarNavAltMarkup">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @if (Auth::check() && Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('admin.dashboard')}}"><i class="fa-solid fa-film"></i> Dashboard</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a data-mdb-dropdown-init class="nav-link dropdown-toggle" href="#"
                                id="navbarDropdownMenuLink" role="button" aria-expanded="false">
                                Data Master
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.cinemas.index') }}">Bioskop</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.movies.index') }}">Film</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.staff.index') }}">Petugas</a>
                                </li>
                            </ul>
                        </li>
                    @elseif(Auth::check() && Auth::user()->role == 'staff')
                        <li class="nav-item">
                            <a class="nav-link"href="{{route('petugas.promos.index')}}">Promo</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"href="{{route('petugas.schedules.index')}}">Jadwal Tayang</a>
                        </li>

                    @else
                        <div class="navbar-nav gap-2">
                            <a class="nav-link active" aria-current="page" href="{{ Route('home') }}">
                                <i class="fa-solid fa-house"></i> Beranda</a>
                            <a class="nav-link" href="{{ route('cinemas.list') }}"><i class="fa-solid fa-film"></i> Bioskop</a>
                            <a class="nav-link" href="{{ route('tickets.index') }}"><i class="fa-solid fa-ticket"></i> Tiket</a>
                        </div>
                    @endif
                </ul>
                <form class="d-flex input-group w-auto">
                    <input type="search" class="form-control rounded" placeholder="Search" aria-label="Search"
                        aria-describedby="search-addon" />
                    <span class="input-group-text border-0" id="search-addon">
                        <i class="fas fa-search"></i>
                    </span>
                    <div class="d-flex gap-2">
                        @if (Auth::check())
                            <a href="" type="button" class="btn btn-outline-primary"><i
                                    class="fa-solid fa-user"></i> Profile</a>
                            <a href="{{ route('logout') }}" type="button" class="btn btn-danger"><i
                                    class="fa-solid fa-right-from-bracket"></i> Logout</a>
                        @else
                            <a href="{{ route('login') }}" type="button" class="btn btn-outline-primary"><i
                                    class="fa-solid fa-user"></i> Masuk</a>
                            <a href="{{ route('signup') }}" type="button" class="btn btn-primary"><i
                                    class="fa-solid fa-user-plus"></i> Daftar</a>
                        @endif
                    </div>
                </form>


            </div>
        </div>
    </nav>
    {{-- Navbar --}}


    <main class="flex-fill pb-5">
    @yield('content')
    </main>
    <footer class="bg-body-tertiary text-center text-lg-start mt-5">
        {{-- Copyright --}}
        <div class="text-center p-3" style="background-color:rgb(0, 0, 0, 0.05);">
            &copf; 2025 Copyright:
            <a class="text-body" href="#">TIXID</a>
        </div>
    </footer>

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
            integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous">
        </script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.2.0/mdb.umd.min.js"></script>

        {{-- CDN JS DATATABLES --}}
        <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

        {{-- CDN CHART js --}}
       <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- dinamis isi javascript --}}
    @stack('script')
</body>

</html>
