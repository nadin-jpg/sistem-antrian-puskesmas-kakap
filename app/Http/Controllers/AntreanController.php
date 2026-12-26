<?php
namespace App\Http\Controllers;
use App\Models\{Antrean, Poli};
use Illuminate\Http\Request;

class AntreanController extends Controller
{
    public function index()
    {
        return view('antrean.index', ['polis' => Poli::where('aktif', true)->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'poli_id' => 'required|exists:polis,id,aktif,1',
            'nama_pasien' => 'required|string|max:100',
        ]);
        $antrean = Antrean::ambil((int) $data['poli_id'], $data['nama_pasien']);
        return redirect()->route('tiket', $antrean);
    }

    public function tiket(Antrean $antrean)
    {
        $di_depan = Antrean::where('poli_id', $antrean->poli_id)->where('tanggal', $antrean->tanggal)
            ->where('status', 'menunggu')->where('nomor', '<', $antrean->nomor)->count();
        return view('antrean.tiket', compact('antrean', 'di_depan'));
    }

    public function layar()
    {
        $polis = Poli::where('aktif', true)->with(['antreans' => fn ($q) => $q->where('tanggal', Antrean::hariIni())])->get();
        return view('antrean.layar', compact('polis'));
    }
}
