<?php

namespace App\Http\Controllers;

use App\Models\JadwalKeretaApi;
use Illuminate\Http\Request;

class PublicJadwalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $jadwals = JadwalKeretaApi::when($search, function ($query, $search) {
                $query->where('nama_kereta', 'like', "%{$search}%")
                      ->orWhere('stasiun_asal', 'like', "%{$search}%")
                      ->orWhere('stasiun_tujuan', 'like', "%{$search}%");
            })
            ->orderBy('jam_keberangkatan', 'asc')
            ->get();

        return view('public.index', compact('jadwals', 'search'));
    }
}