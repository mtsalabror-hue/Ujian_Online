<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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

        return view('admin.upload-guru.index', compact('guru'));
    }
}
