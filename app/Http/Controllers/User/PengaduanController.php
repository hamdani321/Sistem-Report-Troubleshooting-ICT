<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PengaduanModel;
use App\Services\UserServices\PengaduanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    private PengaduanService $pengaduanService;
    public function __construct(PengaduanService $pengaduanService)
    {
        $this->pengaduanService = $pengaduanService;
    }

    public function index()
    {
        $dataPengaduan = PengaduanModel::where(['user_id' => Auth::id()])->get(); //$this->pengaduanService->all();
        // return response()->json($dataPengaduan);
        return view("user-views.pengaduan", compact("dataPengaduan"));
    }

    public function kirim_ulasan(Request $request)
    {
        $dataValid  =  $request->validate([
            'pengaduan_id' => ['required'],
            'ulasan' => ['required']
        ]);

        $pengaduan = PengaduanModel::find($dataValid['pengaduan_id']);
        if ($pengaduan) {
            $pengaduan->ulasan = $dataValid['ulasan'];
            $pengaduan->save();

            return redirect("user/detail-pengaduan/" . $pengaduan->id)->with('message', 'Berhasil kirim ulasan');
        }
        return back()->with('failed', "Gagal kirim ulasan!");
    }

    public function detail_pengaduan($pengaduanId)
    {
        $pengaduan = PengaduanModel::with(['teknisi'])->where(['id' => $pengaduanId])->first();
        return view('user-views.detail-pengaduan', compact("pengaduan"));
    }

    public function form_pengaduan()
    {
        return view('user-views.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            "subjek" => ["required"],
            "prioritas" => ['required', "in:Low,Medium,High"],
            'kategori' => ['required', 'not_in:Pilih'],
            'keterangan' => ['required'],
            "foto" => ['file', 'max:1024', 'mimes:jpg,jpeg,png']
        ], [
            "subjek.required" => "Mohon isi perihal!",
            "prioritas.required" => "Mohon isi prioritas!",
            "prioritas.in" => "Mohon pilih prioritas",
            "keterangan.required" => "Mohon isi keterangan!",
            "kategori.required" => "Mohon pilih kategori!",
            'kategori.not_in' => "Mohon pilih kategori!",
            // "foto.required" => "Mohon isi foto!",
            "foto.mimes"  => "Foto harus berupa gambar!",
            "foto.max" => "Batas maksimal ukuran file 1 MB!"
        ]);

        $pengaduanNomorUrutTerakhir = PengaduanModel::where(['kategori' => $request->post('kategori')])->max('nomor_urut');

        $requestBody = $request->except("_token");
        $requestBody['user_id'] = Auth::id();
        $requestBody['nomor_urut'] = $pengaduanNomorUrutTerakhir != null ? $pengaduanNomorUrutTerakhir + 1 : 1;
        // $requestBody['teknisi_id'] = $request->post('kategori') == "Software" ? 1 : 2;

        $tanggal = date("dm") . substr(date("Y"), -2); //date("dmY");
        $kategori = $request->post('kategori') == "Software" ? "SOFT" : "JAR";
        $prioritas = str_split($request->post('prioritas'))[0];

        $kodePengaduan = "ICT-" . date("dm") . substr(date("Y"), -2) . "-" . $request->post('kategori') == "Software" ? "SOFT" : "JAR" . "-" . str_split($request->post('prioritas'))[0] . "-";

        $requestBody['kode_pengaduan'] = <<<TEXT
        ICT-$tanggal-$kategori-$prioritas- 
        TEXT;

        if ($request->hasFile("foto")) {
            $resultStoreFile = $request->file('foto')->store('upload');
            $requestBody['foto'] = $resultStoreFile;
        }

        $resultCreate =  $this->pengaduanService->create($requestBody);
        if ($resultCreate) {
            return redirect('/user/pengaduan')->with("message", 'Berhasil tambah pengaduan!');
        }
        return back()->with("message", "Gagal tambah pengaduan!");
    }
    public function show($id) {}
    public function edit($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id)
    {
        $pengaduan = PengaduanModel::find($id);
        if ($pengaduan->status != "Request") {
            return response()->json(['status' => 403, "Pengaduan sedang diproses!"], 403);
        }
        if ($pengaduan->delete()) {
            return response()->json(["status" => 200, "message" => "Berhasil hapus data pengaduan!"], 200);
        } else {
            return response()->json(["status" => 403, "message" => "Gagal hapus data pengaduan!"], 403);
        }
    }
}
