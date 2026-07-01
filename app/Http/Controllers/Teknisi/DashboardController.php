<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\PengaduanModel;
use App\Services\AdminServices\PengaduanService;
use Illuminate\Http\Request;

use function Symfony\Component\Clock\now;

class DashboardController extends Controller
{
    private $pengaduanService;
    public function __construct(PengaduanService $pengaduanService)
    {
        $this->pengaduanService = $pengaduanService;
    }
    public function dashboard()
    {
        $dataPengaduan = PengaduanModel::with(['user'])->orderBy('created_at', "desc")->get(); //collect($this->pengaduanService->all(session('job')));

        $jumlahPengaduan = $dataPengaduan->count();
        $jumlahPengaduanDone = $dataPengaduan->where("status", "Done")->count();
        $jumlahPengaduanBelumSelesai = $dataPengaduan->where("status", "!=", "Done")->count();

        $countJaringan = $dataPengaduan->where('kategori', "Jaringan")->count();
        $countSoftware = $dataPengaduan->where('kategori', 'Software')->count();
        $countJaringanBelumSelesai = $dataPengaduan->where('kategori', "Jaringan")->whereNotIn('status', ['Done'])->count();
        $countSoftwareBelumSelesai = $dataPengaduan->where('kategori', "Software")->whereNotIn('status', ['Done'])->count();
        $countJaringanSudahSelesai = $dataPengaduan->where('kategori', "Jaringan")->whereIn('status', ['Done'])->count();
        $countSoftwareSudahSelesai = $dataPengaduan->where('kategori', "Software")->whereIn('status', ['Done'])->count();



        $jumlahPengaduanHigh = $dataPengaduan->where("prioritas", "High")->count();
        $jumlahPengaduanMedium = $dataPengaduan->where("prioritas", "Medium")->count();
        $jumlahPengaduanLow = $dataPengaduan->where("prioritas", "Low")->count();

        $jumlahPengaduanJaringanHigh = $dataPengaduan->where("prioritas", "High")->where('kategori', 'Jaringan')->count();
        $jumlahPengaduanSoftwareHigh = $dataPengaduan->where("prioritas", "High")->where('kategori', 'Software')->count();

        $jumlahPengaduanJaringanMedium = $dataPengaduan->where("prioritas", "Medium")->where('kategori', 'Jaringan')->count();
        $jumlahPengaduanSoftwareMedium = $dataPengaduan->where("prioritas", "Medium")->where('kategori', 'Software')->count();

        $jumlahPengaduanJaringanLow = $dataPengaduan->where("prioritas", "Low")->where('kategori', 'Jaringan')->count();
        $jumlahPengaduanSoftwareLow = $dataPengaduan->where("prioritas", "Low")->where('kategori', 'Software')->count();


        return view('teknisi-views.dashboard', compact(
            'jumlahPengaduan',
            'jumlahPengaduanDone',
            'jumlahPengaduanBelumSelesai',

            'countJaringan',
            'countSoftware',
            'countJaringanBelumSelesai',
            'countSoftwareBelumSelesai',
            'countJaringanSudahSelesai',
            'countSoftwareSudahSelesai',

            'jumlahPengaduanHigh',
            'jumlahPengaduanMedium',
            'jumlahPengaduanLow',

            'jumlahPengaduanJaringanHigh',
            'jumlahPengaduanSoftwareHigh',

            'jumlahPengaduanJaringanMedium',
            'jumlahPengaduanSoftwareMedium',

            'jumlahPengaduanJaringanLow',
            'jumlahPengaduanSoftwareLow'
        ));
        // return view('teknisi-views.dashboard', compact("jumlahPengaduan", "jumlahPengaduanHigh", "jumlahPengaduanMedium", "jumlahPengaduanLow", "jumlahPengaduanDone", "jumlahPengaduanBelumSelesai"));
    }

    public function get_total_rekap_prioritas(Request $request)
    {
        $dataPengaduan = PengaduanModel::whereDate('created_at', $request->input('tanggal'))->orderBy('created_at', "desc")->get(); //collect($this->pengaduanService->all(session('job')));

        $jumlahPengaduanHigh = $dataPengaduan->where('prioritas', 'High')->count();
        $jumlahPengaduanMedium = $dataPengaduan->where('prioritas', 'Medium')->count();
        $jumlahPengaduanLow = $dataPengaduan->where('prioritas', "Low")->count();

        $jumlahPengaduanJaringanHigh = $dataPengaduan->where("prioritas", "High")->where('kategori', 'Jaringan')->count();
        $jumlahPengaduanSoftwareHigh = $dataPengaduan->where("prioritas", "High")->where('kategori', 'Software')->count();

        $jumlahPengaduanJaringanMedium = $dataPengaduan->where("prioritas", "Medium")->where('kategori', 'Jaringan')->count();
        $jumlahPengaduanSoftwareMedium = $dataPengaduan->where("prioritas", "Medium")->where('kategori', 'Software')->count();

        $jumlahPengaduanJaringanLow = $dataPengaduan->where("prioritas", "Low")->where('kategori', 'Jaringan')->count();
        $jumlahPengaduanSoftwareLow = $dataPengaduan->where("prioritas", "Low")->where('kategori', 'Software')->count();

        return response()->json(['data' => [
            "jumlahPengaduanHigh" => $jumlahPengaduanHigh,
            "jumlahPengaduanMedium" => $jumlahPengaduanMedium,
            "jumlahPengaduanLow" => $jumlahPengaduanLow,
            "jumlahPengaduanJaringanHigh" => $jumlahPengaduanJaringanHigh,
            "jumlahPengaduanSoftwareHigh" => $jumlahPengaduanSoftwareHigh,
            "jumlahPengaduanJaringanMedium" => $jumlahPengaduanJaringanMedium,
            "jumlahPengaduanSoftwareMedium" => $jumlahPengaduanSoftwareMedium,
            "jumlahPengaduanJaringanLow" => $jumlahPengaduanJaringanLow,
            "jumlahPengaduanSoftwareLow" => $jumlahPengaduanSoftwareLow,
        ]]);
    }

    public function get_total_pengaduan(Request $request)
    {

        $pengaduan = PengaduanModel::whereDate('created_at', $request->input('tanggal'))->get();


        $jumlahPengaduan = $pengaduan->count();
        $jumlahPengaduanDone = $pengaduan->where("status", "Done")->count();
        $jumlahPengaduanBelumSelesai = $pengaduan->where("status", "!=", "Done")->count();

        $countSoftware = $pengaduan->where('kategori', 'Software')->count();
        $countJaringan = $pengaduan->where('kategori', 'Jaringan')->count();

        $countJaringanBelumSelesai = $pengaduan->where('kategori', "Jaringan")->whereNotIn('status', ['Done'])->count();
        $countSoftwareBelumSelesai = $pengaduan->where('kategori', "Software")->whereNotIn('status', ['Done'])->count();
        $countJaringanSudahSelesai = $pengaduan->where('kategori', "Jaringan")->whereIn('status', ['Done'])->count();
        $countSoftwareSudahSelesai = $pengaduan->where('kategori', "Software")->whereIn('status', ['Done'])->count();

        return response()->json([
            'data' => [
                'countSoftware' => $countSoftware,
                "countJaringan" => $countJaringan,
                'countJumlahPengaduan' => $jumlahPengaduan,
                "countJumlahPengaduanDone" => $jumlahPengaduanDone,
                "countJumlahPengaduanBelumDone" => $jumlahPengaduanBelumSelesai,
                "countJaringanBelumSelesai" => $countJaringanBelumSelesai,
                'countSoftwareBelumSelesai' => $countSoftwareBelumSelesai,
                'countJaringanSudahSelesai' => $countJaringanSudahSelesai,
                'countSoftwareSudahSelesai' => $countSoftwareSudahSelesai
            ]
        ]);
    }
}
