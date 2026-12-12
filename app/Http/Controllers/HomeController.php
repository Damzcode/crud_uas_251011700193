<?php
namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('cari');

        $pasiens = Pasien::when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('nama_pasien', 'like', "%$cari%")
                ->orWhere('diagnosa', 'like', "%$cari%")
                ->orWhere('dokter', 'like', "%$cari%")))
            ->latest('tanggal_kunjungan')->paginate(6)->withQueryString();

        return view('home', [
    'pasiens'  => $pasiens,
    'total'    => Pasien::count(),
    'dokter'   => Pasien::distinct()->count('dokter'),
    'diagnosa' => Pasien::distinct()->count('diagnosa'),
    'bulanIni' => Pasien::whereYear('tanggal_kunjungan', now()->year)
                        ->whereMonth('tanggal_kunjungan', now()->month)->count(),
]);
    }
}