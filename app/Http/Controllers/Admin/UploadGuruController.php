<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankSoal;
use App\Models\Guru;
use Illuminate\Http\Request;

class UploadGuruController extends Controller
{
    /**
     * Pantau status upload bank soal dan ujian dari semua guru.
     */
    public function index(Request $request)
    {
        $guru = Guru::with(['mataPelajaran', 'user'])
            ->withCount('bankSoal')
            ->when($request->keyword, function ($query, $keyword) {
                $query->where('nama_guru', 'like', "%{$keyword}%")
                    ->orWhere('nik', 'like', "%{$keyword}%");
            })
            ->orderBy('nama_guru')
            ->paginate(15)
            ->withQueryString();

        // Jumlah soal per guru per mapel, untuk status per mapel:
        // mapel dihitung "sudah upload" bila guru itu punya >= 1 soal
        // untuk mapel tersebut. [id_guru => [id_mapel => total_soal]]
        $soalPerMapel = BankSoal::whereIn('id_guru', $guru->pluck('id_guru')->all())
            ->selectRaw('id_guru, id_mapel, COUNT(*) as total')
            ->groupBy('id_guru', 'id_mapel')
            ->get()
            ->groupBy('id_guru')
            ->map(fn ($rows) => $rows->pluck('total', 'id_mapel')->all())
            ->all();

        return view('admin.upload-guru.index', compact('guru', 'soalPerMapel'));
    }
}
