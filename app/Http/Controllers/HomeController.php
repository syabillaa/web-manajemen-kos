<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Kos;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $kos = Kos::first();

        $query = Kamar::query();

        if ($request->filled('q')) {
            $kata = '%'.mb_strtolower($request->q).'%';
            $query->where(function ($w) use ($kata) {
                $w->whereRaw('LOWER(nomor) LIKE ?', [$kata])
                    ->orWhereRaw("LOWER(COALESCE(tipe, '')) LIKE ?", [$kata])
                    ->orWhereRaw("LOWER(COALESCE(fasilitas, '')) LIKE ?", [$kata]);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('harga_min') && is_numeric($request->harga_min)) {
            $query->where('harga', '>=', (int) $request->harga_min);
        }

        if ($request->filled('harga_maks') && is_numeric($request->harga_maks)) {
            $query->where('harga', '<=', (int) $request->harga_maks);
        }

        if ($request->filled('fasilitas')) {
            $fasilitas = '%'.mb_strtolower(trim($request->fasilitas)).'%';
            $query->whereRaw("LOWER(COALESCE(fasilitas, '')) LIKE ?", [$fasilitas]);
        }

        $kamars = $query->orderBy('nomor')->get();

        return view('landing', compact('kos', 'kamars'));
    }
}
