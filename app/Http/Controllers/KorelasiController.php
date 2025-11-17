<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use App\Korelasi;

class KorelasiController extends Controller
{
    public function store(Request $request)
    {
        $this->authorize('create', Korelasi::class);
        $data = $request->all();
        Korelasi::create($data);

        Alert::success('sukses', "Surat sukses ditambahkan");
        return redirect()->back();
    }
    public function destroy($id)
    {
        $this->authorize('delete', Korelasi::class);
        $item = Korelasi::findOrFail($id);
        $item->delete();

        Alert::success('sukses', "Surat sukses dihapus");
        return redirect()->back();

    }
}
