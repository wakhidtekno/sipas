<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Surat;
use App\User;

class PageController extends Controller
{
    public function dashboard()
    {
        $total_surat_masuk = Surat::where('tipe','surat masuk')->count();
        $total_surat_keluar = Surat::where('tipe','surat keluar')->count();
        $total_sampah = Surat::onlyTrashed()->count();
        $total_admin = User::where('role','admin')->count();
        $total_user = User::where('role','user')->count();
        return view('pages.dashboard')->with([
            'total_surat_masuk' => $total_surat_masuk,
            'total_surat_keluar' => $total_surat_keluar,
            'total_sampah' => $total_sampah,
            'total_admin' => $total_admin,
            'total_user' => $total_user,
        ]);
    }
}
