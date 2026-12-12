<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Klinik Sehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { background: #fdfdfd; }
        .sidebar.offcanvas-lg { background-color: #1e293b !important; }
        @media (min-width: 992px) {
            .sidebar { width: 250px; min-height: 100vh; position: sticky; top: 0; align-self: flex-start; }
        }
        .sidebar .nav-link { color: #cbd5e1; border-radius: 10px; margin-bottom: 4px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #4f46e5; color: #fff; }
        .card { border: 0; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
    </style>
</head>
<body>
<div class="d-lg-flex">
    <aside class="offcanvas-lg offcanvas-start sidebar" tabindex="-1" id="menu">
        <div class="d-flex flex-column p-3 h-100 w-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="text-white fw-bold mb-0"><i class="bi bi-heart-pulse-fill"></i> Klinik Sehat</h5>
                <button class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#menu"></button>
            </div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('pasien.index', 'pasien.show', 'pasien.edit') ? 'active' : '' }}"
                   href="{{ route('pasien.index') }}"><i class="bi bi-people me-2"></i>Data Pasien</a>
                <a class="nav-link {{ request()->routeIs('pasien.create') ? 'active' : '' }}"
                   href="{{ route('pasien.create') }}"><i class="bi bi-person-plus me-2"></i>Tambah Pasien</a>
                <a class="nav-link" href="{{ route('pasien.pdf') }}"><i class="bi bi-file-earmark-pdf me-2"></i>Laporan PDF</a>
                <a class="nav-link" href="{{ route('home') }}"><i class="bi bi-globe me-2"></i>Halaman Depan</a>
            </nav>
        </div>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-vh-100" style="min-width:0">
        <header class="bg-white shadow-sm px-3 py-2 d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#menu">
                <i class="bi bi-list"></i>
            </button>
            <span class="fw-semibold">Dashboard</span>
            <span class="ms-auto"><i class="bi bi-person-circle"></i> {{ auth()->user()->username }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="text-center text-secondary small py-3">
            &copy; {{ date('Y') }} Klinik Sehat &middot;
        </footer>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>