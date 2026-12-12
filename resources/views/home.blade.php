<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klinik Sehat - Rekam Medis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; }
        section { scroll-margin-top: 70px; }
        .hero { background: linear-gradient(135deg, #0ea5e9, #6366f1); padding: 90px 0 130px; }
        .stats { margin-top: -60px; }
        .card { border: 0; border-radius: 16px; }
        .pasien-card { overflow: hidden; transition: .25s; }
        .pasien-card:hover { transform: translateY(-6px); box-shadow: 0 1rem 2rem rgba(0,0,0,.15) !important; }
        .pasien-card img { height: 210px; object-fit: cover; }
    </style>
</head>
<body class="bg-body-tertiary">

<nav class="navbar navbar-expand-lg bg-body shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">
            <i class="bi bi-heart-pulse-fill"></i> Klinik Sehat
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li><a class="nav-link" href="#beranda">Beranda</a></li>
                <li><a class="nav-link" href="#data">Data Pasien</a></li>
                <li><a class="nav-link" href="#tentang">Tentang</a></li>
                <li><button id="tema" class="btn btn-sm btn-outline-secondary"><i class="bi bi-moon-stars"></i></button></li>
                <li>
                    @auth
                        <a href="{{ route('pasien.index') }}" class="btn btn-primary btn-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>

<section id="beranda" class="hero text-white text-center">
    <div class="container">
        <h1 class="display-5 fw-bold">Sistem Informasi Rekam Medis</h1>
        <p class="lead">Pendataan kunjungan pasien yang rapi, cepat, dan mudah dicari.</p>
        <form action="{{ route('home') }}#data" class="input-group input-group-lg mx-auto mt-4" style="max-width:600px">
            <input name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari nama, diagnosa, atau dokter...">
            <button class="btn btn-dark"><i class="bi bi-search"></i> Cari</button>
        </form>
    </div>
</section>

<div class="container stats">
    <div class="row g-3 text-center">
        @foreach([
            ['bi-people-fill',     $total,    'Total Pasien',        'primary'],
            ['bi-person-badge',    $dokter,   'Dokter',              'success'],
            ['bi-clipboard2-pulse',$diagnosa, 'Jenis Diagnosa',      'danger'],
            ['bi-calendar-check',  $bulanIni, 'Kunjungan Bulan Ini', 'warning'],
        ] as [$ikon, $angka, $label, $warna])
        <div class="col-6 col-lg-3">
            <div class="card shadow h-100 p-3">
                <i class="bi {{ $ikon }} fs-1 text-{{ $warna }}"></i>
                <h2 class="fw-bold mb-0">{{ $angka }}</h2>
                <span class="text-secondary">{{ $label }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>

<section id="data" class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Data Pasien</h2>
        <p class="text-secondary">Diurutkan dari kunjungan terbaru</p>
        @if(request('cari'))
            <p>Hasil pencarian "<strong>{{ request('cari') }}</strong>": {{ $pasiens->total() }} data
               <a href="{{ route('home') }}#data" class="ms-2">Reset</a></p>
        @endif
    </div>

    <div class="row g-4">
        @forelse($pasiens as $p)
        <div class="col-sm-6 col-lg-4">
            <div class="card pasien-card h-100 shadow-sm">
                <img src="{{ asset('storage/'.$p->gambar) }}" class="card-img-top" alt="Foto {{ $p->nama_pasien }}">
                <div class="card-body">
                    <span class="badge bg-primary">{{ $p->kode }}</span>
                    <span class="badge bg-danger-subtle text-danger-emphasis">{{ $p->diagnosa }}</span>
                    <h5 class="mt-3 fw-bold">{{ $p->nama_pasien }}</h5>
                    <p class="mb-1 text-secondary"><i class="bi bi-person-badge"></i> {{ $p->dokter }}</p>
                    <p class="mb-0 text-secondary"><i class="bi bi-calendar3"></i> {{ $p->tanggal_kunjungan->format('d-m-Y') }}</p>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                    <button class="btn btn-outline-primary w-100" data-bs-toggle="modal"
                            data-bs-target="#detail{{ $p->id_pasien }}">
                        <i class="bi bi-eye"></i> Detail
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <i class="bi bi-inbox fs-1 text-secondary"></i>
            <p>Data tidak ditemukan.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $pasiens->fragment('data')->links() }}</div>
</section>

@foreach($pasiens as $p)
<div class="modal fade" id="detail{{ $p->id_pasien }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail {{ $p->kode }}</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img src="{{ asset('storage/'.$p->gambar) }}" class="img-fluid rounded mb-3 w-100" alt="Foto pasien">
                <table class="table mb-0">
                    <tr><th>Nama Pasien</th><td>{{ $p->nama_pasien }}</td></tr>
                    <tr><th>Diagnosa</th><td>{{ $p->diagnosa }}</td></tr>
                    <tr><th>Dokter</th><td>{{ $p->dokter }}</td></tr>
                    <tr><th>Tanggal Kunjungan</th><td>{{ $p->tanggal_kunjungan->format('d-m-Y') }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endforeach

<section id="tentang" class="bg-body py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Tentang Kami</h2>
        <div class="row g-4">
            <div class="col-md-4"><i class="bi bi-clock-history fs-1 text-primary"></i><h5>Jam Layanan</h5><p>Senin - Sabtu, 08.00 - 20.00</p></div>
            <div class="col-md-4"><i class="bi bi-shield-check fs-1 text-primary"></i><h5>Akses Terbatas</h5><p>Pengelolaan data hanya untuk admin yang login.</p></div>
            <div class="col-md-4"><i class="bi bi-geo-alt fs-1 text-primary"></i><h5>Lokasi</h5><p>Tangerang Selatan</p></div>
        </div>
    </div>
</section>

<footer class="bg-dark text-white-50 text-center py-3">
    &copy; {{ date('Y') }} Klinik Sehat &middot;
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const html = document.documentElement;
    const tombol = document.getElementById('tema');

    function pakaiTema(tema) {
        html.setAttribute('data-bs-theme', tema);
        tombol.innerHTML = tema === 'dark' ? '<i class="bi bi-sun"></i>' : '<i class="bi bi-moon-stars"></i>';
        localStorage.setItem('tema', tema);
    }

    pakaiTema(localStorage.getItem('tema') || 'light');
    tombol.addEventListener('click', () =>
        pakaiTema(html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark'));
</script>
</body>
</html>