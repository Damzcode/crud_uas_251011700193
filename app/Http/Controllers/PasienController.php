<?php
namespace App\Http\Controllers;

use App\Models\Pasien;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PasienController extends Controller
{
    public function index()
    {
        return view('pasien.index', ['pasiens' => Pasien::latest()->get()]);
    }

    public function create()
    {
        return view('pasien.create', ['pasien' => new Pasien]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);
        $data['gambar'] = $request->file('gambar')->store('pasien', 'public');
        Pasien::create($data);
        return redirect()->route('pasien.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show(Pasien $pasien)
    {
        return view('pasien.show', compact('pasien'));
    }

    public function edit(Pasien $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $data = $this->validasi($request, false);
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($pasien->gambar);
            $data['gambar'] = $request->file('gambar')->store('pasien', 'public');
        }
        $pasien->update($data);
        return redirect()->route('pasien.index')->with('success', 'Data berhasil diubah.');
    }

    public function destroy(Pasien $pasien)
    {
        Storage::disk('public')->delete($pasien->gambar);
        $pasien->delete();
        return redirect()->route('pasien.index')->with('success', 'Data berhasil dihapus.');
    }

    public function pdf()
    {
        $pasiens = Pasien::orderBy('tanggal_kunjungan')->get();
        return Pdf::loadView('pasien.pdf', compact('pasiens'))
            ->setPaper('a4', 'landscape')->download('laporan-rekam-medis.pdf');
    }

    private function validasi(Request $request, bool $baru): array
    {
        return $request->validate([
            'gambar' => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nama_pasien' => 'required|string|min:3|max:100',
            'diagnosa' => 'required|string|max:255',
            'dokter' => 'required|string|max:100',
            'tanggal_kunjungan' => 'required|date|before_or_equal:today',
        ], [
            'required' => ':attribute wajib diisi.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus JPG atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'min' => ':attribute minimal :min karakter.',
            'max' => ':attribute maksimal :max karakter.',
            'before_or_equal' => ':attribute tidak boleh melebihi hari ini.',
        ]);
    }
}