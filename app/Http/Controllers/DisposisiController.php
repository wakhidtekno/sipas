<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\DisposisiRequest;
use RealRashid\SweetAlert\Facades\Alert;
use App\Disposisi;
use App\Surat;

class DisposisiController extends Controller
{
    public function index($id)
    {
        $surat = Surat::withTrashed()->findOrFail($id);
        $items = Disposisi::where('surat_id', $id)->orderBy('tanggal', 'DESC')->get();
        return view('pages.disposisi.index')->with(['surat' => $surat, 'items' => $items]);

    }
    public function store(DisposisiRequest $request)
    {
        $this->authorize('create', Disposisi::class);
        $data = $request->all();

        Disposisi::create($data);

        Alert::success('sukses', "Disposisi Surat sukses ditambahkan");
        return redirect()->back();

    }
    public function edit($id)
    {
        $this->authorize('update', Disposisi::class);
        $item = Disposisi::findOrFail($id);
        return view('pages.disposisi.edit')->with(['item' => $item]);

    }
    public function update(DisposisiRequest $request, $id)
    {
        $this->authorize('update', Disposisi::class);
        $data = $request->all();
        $item = Disposisi::findOrFail($id);

        $item->update($data);

        Alert::success('sukses', 'Data berhasil diupdate');
        return redirect()->route('disposisi.index', $item->id);
    }

    public function destroy($id)
    {
        $this->authorize('delete', Disposisi::class);
        $item = Disposisi::findOrFail($id);
        $item->delete();

        Alert::success('sukses', "Data sukses dihapus");
        return redirect()->back();

    }


}
