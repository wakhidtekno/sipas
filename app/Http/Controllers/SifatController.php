<?php

namespace App\Http\Controllers;
use App\Http\Requests\SifatRequest;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;
use App\Sifat;

use Illuminate\Http\Request;

class SifatController extends Controller
{
    public function index(Request $request, Sifat $sifat)
    {
        $this->authorize('viewAny', Sifat::class);
        if ($request->ajax()) {
            if (auth()->user()->role == 'superadmin') {
                return DataTables::of(Sifat::withTrashed()->get())
                ->addIndexColumn()
                ->addColumn('action',function(Sifat $sifat){
                    return view('pages.sifat.column.action')->with(['sifat' => $sifat]);
                })
                ->toJson();
            }

            if (auth()->user()->role == 'admin') {
                return DataTables::of(Sifat::get())
                ->addIndexColumn()
                ->addColumn('action',function(Sifat $sifat){
                    return view('pages.sifat.column.action')->with(['sifat' => $sifat]);
                })
                ->toJson();
            }
        }
        return view('pages.sifat.index');
    }
    public function create()
    {
        $this->authorize('create', Status::class);
        return view('pages.sifat.create');
    }
    public function store(SifatRequest $request)
    {
        $this->authorize('create', Sifat::class);
        $data = $request->all();

        Sifat::create($data);

        Alert::success('sukses', "Data sukses ditambahkan");
        return redirect()->back();

    }
    public function show($id)
    {
        $this->authorize('view', Sifat::class);
        $item = Sifat::withTrashed()->findOrFail($id);
        return view('pages.sifat.show')->with(['item' => $item]);
    }
    public function edit($id)
    {
        $this->authorize('update', Sifat::class);
        $item = Sifat::findOrFail($id);
        return view('pages.sifat.edit')->with(['item' => $item]);

    }
    public function update(SifatRequest $request, $id)
    {
        $this->authorize('update', Sifat::class);
        $data = $request->all();
        $item = Sifat::findOrFail($id);

        $item->update($data);

        Alert::success('sukses', 'Data berhasil diupdate');
        return redirect()->back();
    }
    public function destroy($id)
    {
        $this->authorize('delete', Sifat::class);
        $item = Sifat::findOrFail($id);

        $item->delete();

        Alert::success('Sukses', "Data berhasil dihapus");
        return redirect()->back();


    }
    public function restore($id)
    {
        $this->authorize('restore', Sifat::class);
        $item = Sifat::onlyTrashed()->findOrFail($id);

        $item->restore();


        Alert::success('sukses', "Data berhasil dikembalikan");
        return redirect()->back();

    }
}
