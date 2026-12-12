<?php
namespace Database\Seeders;

use App\Models\Pasien;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['username' => 'admin', 'password' => 'admin123']);

        // [nama pasien, diagnosa, dokter, tanggal kunjungan]
        $data = [
            ['Andi Saputra',   'Demam Berdarah', 'dr. Rina Wijaya',  '2026-11-02'],
            ['Siti Nurhaliza', 'Hipertensi',     'dr. Budi Santoso', '2026-11-05'],
            ['Budi Hartono',   'Diabetes Tipe 2','dr. Maya Lestari', '2026-11-09'],
            ['Dewi Anggraini', 'Asma',           'dr. Hendra Gunawan','2026-11-12'],
            ['Rizky Pratama',  'Tifus',          'dr. Rina Wijaya',  '2026-11-16'],
            ['Nur Aisyah',     'Anemia',         'dr. Maya Lestari', '2026-11-20'],
            ['Fajar Ramadhan', 'Gastritis',      'dr. Budi Santoso', '2026-11-24'],
            ['Lina Marlina',   'Migrain',        'dr. Hendra Gunawan','2026-11-28'],
            ['Agus Setiawan',  'Influenza',      'dr. Rina Wijaya',  '2026-12-03'],
            ['Putri Ramadani', 'Alergi Kulit',   'dr. Maya Lestari', '2026-12-08'],
        ];

        foreach ($data as $i => [$nama, $diagnosa, $dokter, $tanggal]) {
            $path = 'pasien/pasien-' . ($i + 1) . '.jpg';
            Storage::disk('public')->put($path, $this->buatGambar($nama));

            Pasien::create([
                'gambar'            => $path,
                'nama_pasien'       => $nama,
                'diagnosa'          => $diagnosa,
                'dokter'            => $dokter,
                'tanggal_kunjungan' => $tanggal,
            ]);
        }
    }

    private function buatGambar(string $teks): string
    {
        $img   = imagecreatetruecolor(400, 300);
        $latar = imagecolorallocate($img, rand(40, 120), rand(80, 150), rand(150, 220));
        $putih = imagecolorallocate($img, 255, 255, 255);

        imagefill($img, 0, 0, $latar);
        imagefilledellipse($img, 200, 110, 90, 90, $putih);        // kepala
        imagefilledarc($img, 200, 250, 180, 160, 180, 360, $putih, IMG_ARC_PIE); // badan
        imagestring($img, 5, (int) ((400 - strlen($teks) * 9) / 2), 270, $teks, $putih);

        ob_start();
        imagejpeg($img);
        return ob_get_clean();
    }
}