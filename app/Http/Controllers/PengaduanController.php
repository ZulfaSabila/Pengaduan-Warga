<?php                           //Nama : Zulfa Sabila_202312017

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PengaduanExport;

class PengaduanController extends Controller
{
    /** =========================
     *  INDEX (LIST + SEARCH + FILTER)
     *  ========================= */
    public function index(Request $request)
    {
        // pilihan jumlah data per halaman
        $allowed = [5, 10, 25, 50];
        $perPage = (int) $request->get('per_page', 5);
        if (!in_array($perPage, $allowed)) {
            $perPage = 5;
        }

        // query dasar
        $query = Pengaduan::with('user');

        // 🔍 SEARCH (judul & isi laporan)
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('isi_laporan', 'like', '%' . $request->search . '%');
            });
        }

        // 🎯 FILTER STATUS
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 🔐 ROLE
        if (auth()->user()->role != 'admin') {
            // user hanya lihat laporan miliknya
            $query->where('user_id', auth()->id());
        }

        // pagination
        $data = $query
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('pengaduan.index', compact('data'));
    }

    /** =========================
     *  CREATE
     *  ========================= */
    public function create()
    {
        return view('pengaduan.create');
    }

    /** =========================
     *  STORE
     *  ========================= */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi_laporan' => 'required',
            'foto' => 'image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $fotoName = null;
        if ($request->hasFile('foto')) {
            $fotoName = time() . '_' . $request->foto->getClientOriginalName();
            $request->foto->move(public_path('uploads'), $fotoName);
        }

        Pengaduan::create([
            'user_id' => auth()->id(),
            'judul' => $request->judul,
            'isi_laporan' => $request->isi_laporan,
            'foto' => $fotoName,
            'status' => 'baru', // default
        ]);

        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim!');
    }

    /** =========================
     *  EDIT
     *  ========================= */
    public function edit(Pengaduan $pengaduan)
    {
        // user hanya boleh edit miliknya & status masih baru
        if (auth()->user()->role == 'user') {
            if ($pengaduan->user_id != auth()->id()) abort(403);
            if ($pengaduan->status != 'baru') abort(403);
        }

        return view('pengaduan.edit', compact('pengaduan'));
    }

    /** =========================
     *  UPDATE
     *  ========================= */
    public function update(Request $request, Pengaduan $pengaduan)
    {
        // USER
        if (auth()->user()->role == 'user') {

            if ($pengaduan->status != 'baru') abort(403);

            $request->validate([
                'judul' => 'required',
                'isi_laporan' => 'required',
            ]);

            $pengaduan->update([
                'judul' => $request->judul,
                'isi_laporan' => $request->isi_laporan,
            ]);

            return redirect()->route('pengaduan.index')
                ->with('success', 'Laporan berhasil diperbarui!');
        }

        // ADMIN
        if (auth()->user()->role == 'admin') {

            $request->validate([
                'status' => 'required',
                'balasan_admin' => 'nullable',
            ]);

            $pengaduan->update([
                'status' => $request->status,
                'balasan_admin' => $request->balasan_admin,
            ]);

            return redirect()->route('pengaduan.index')
                ->with('success', 'Status dan balasan berhasil diperbarui!');
        }
    }

    /** =========================
     *  DESTROY
     *  ========================= */
    public function destroy(Pengaduan $pengaduan)
    {
        if (auth()->user()->role != 'admin' && $pengaduan->user_id != auth()->id()) {
            abort(403);
        }

        $pengaduan->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    /** =========================
     *  EXPORT PDF
     *  ========================= */
    public function exportPDF()
    {
        $pengaduan = Pengaduan::with('user')->get();
        $pdf = Pdf::loadView('pengaduan.pdf', compact('pengaduan'));

        return $pdf->download('pengaduan.pdf');
    }

    /** =========================
     *  EXPORT EXCEL
     *  ========================= */
    public function exportExcel()
    {
        return Excel::download(new PengaduanExport, 'pengaduan.xlsx');
    }
}
