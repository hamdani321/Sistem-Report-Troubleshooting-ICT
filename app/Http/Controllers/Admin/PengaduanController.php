<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaduanModel;
use App\Models\TeknisiModel;
use App\Models\UserModel;
use App\Services\AdminServices\PengaduanService;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Spatie\LaravelPdf\Facades\Pdf;

class PengaduanController extends Controller
{
    private PengaduanService $pengaduanService;

    public function __construct(PengaduanService $pengaduanService)
    {
        $this->pengaduanService = $pengaduanService;
    }

    public function index()
    {
        $dataPengaduan = PengaduanModel::with(['user', 'teknisi'])->get();
        $dataTeknisi = UserModel::where(['role_id' => 3])->get(['id', 'username', 'email']); //TeknisiModel::all();

        // return response()->json($dataTeknisi);

        return view("admin-views.pengaduan", compact("dataPengaduan", "dataTeknisi"));
    }

    // ================= PDF =================
    public function download_pdf(Request $request)
    {
        $dataPengaduan = PengaduanModel::with(['teknisi', 'user'])
            ->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ])
            ->get();

        $awal = $request->start_date;
        $akhir = $request->end_date;

        return Pdf::view('admin-views.pdf.laporan', compact('dataPengaduan', 'awal', 'akhir'))
            ->format('A4')
            ->withBrowsershot(function ($browsershot) {
                $browsershot->noSandbox()->disableGpu();
            })
            ->download('pengaduan.pdf');
    }

    // ================= UPDATE STATUS =================
    public function update(Request $request, $id)
    {
        $result = $this->pengaduanService->update([$request->kolom => $request->status], $id);

        if ($result) {
            return response()->json(['status' => 200, 'message' => "Berhasil ubah data pengaduan"]);
        }

        return response()->json(['status' => 403, 'message' => "Gagal ubah data pengaduan"]);
    }

    // ================= SET TEKNISI =================
    public function set_teknisi($id, $teknisiId)
    {
        // $result = PengaduanModel::where('id', $id)
        //     ->update(['teknisi_id' => $request->teknisi_id]);
        $pengaduan = PengaduanModel::find($id);
        if ($pengaduan) {
            $pengaduan->teknisi_id = $teknisiId;
            $pengaduan->save();
            return redirect('/admin/pengaduan')->with("message", "Berhasil mengganti teknisi!");
        }
        return back()->with('failed', "Gagal mengganti teknisi!");
    }

    // ================= EXPORT AJAX =================
    public function get_data_export($startDate, $endDate)
    {
        $dataPengaduan = PengaduanModel::with(['teknisi', 'user'])
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])
            ->get();

        return response()->json(['data' => $dataPengaduan]);
    }

    // ================= EXCEL =================
    public function download_rekap_bulanan(Request $request)
    {
        $request->validate([
            'start_date' => 'required',
            'end_date' => 'required'
        ]);

        $dataPengaduan = PengaduanModel::with(['teknisi', 'user'])
            ->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ])
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->mergeCells('B1:K1');
        $sheet->setCellValue('B1', 'LAPORAN PENGADUAN TROUBLESHOOTING ICT');

        $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(18);
        $sheet->getStyle('B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue("B2", "Awal");
        $sheet->setCellValue("C2", $request->start_date);
        $sheet->setCellValue("B3", "Akhir");
        $sheet->setCellValue("C3", $request->end_date);

        $headers = ["No", "Kode Pengaduan", "Nama Pelapor", "Tanggal Pengaduan", "Kategori", "Prioritas", "Keterangan", "Status", "Tanggal Selesai", "Teknisi"];
        $col = 'B';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '6', $header);
            $col++;
        }

        // ================= WARNA BIRU JUDUL TABEL =================
        $sheet->getStyle('B6:K6')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'], // teks putih
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => '305496', // biru tua formal
                ],
            ],
        ]);

        $sheet->getRowDimension(6)->setRowHeight(25);


        $row = 7;
        $no = 1;

        foreach ($dataPengaduan as $d) {
            $sheet->setCellValue("B" . $row, $no++);
            $sheet->setCellValue("C" . $row, $d->kode_pengaduan . str_pad($d->nomor_urut, 3, "0", STR_PAD_LEFT));
            $sheet->setCellValue("D" . $row, $d->user->username);
            $sheet->setCellValue("E" . $row, $d->created_at);
            $sheet->setCellValue("F" . $row, $d->kategori);
            $sheet->setCellValue("G" . $row, $d->prioritas);
            $sheet->setCellValue("H" . $row, $d->keterangan);
            $sheet->setCellValue("I" . $row, $d->status);
            $sheet->setCellValue("J" . $row, $d->tanggal_selesai);
            $sheet->setCellValue("K" . $row, $d->teknisi?->username ?? '-');
            $row++;
        }

        $sheet->getStyle("B6:K" . ($row - 1))->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ]
        ]);

        foreach (range('B', 'K') as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }

        $fileName = 'Rekap_Bulanan_' . date('Ymd_His') . '.xlsx';

        return new StreamedResponse(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }

    // ================= DETAIL =================
    public function detail_pengaduan($id)
    {
        $pengaduan = PengaduanModel::with(['teknisi'])->findOrFail($id);
        return view('admin-views.detail-pengaduan', compact("pengaduan"));
    }
}
