<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\JenisRequest;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;
use App\Jenis;

class JenisController extends Controller
{
    public function index(Request $request, Jenis $jenis)
    {
        $this->authorize('viewAny', Jenis::class);
        if ($request->ajax()) {
            if (auth()->user()->role == 'superadmin') {
                return DataTables::of(Jenis::withTrashed()->get())
                ->addIndexColumn()
                ->addColumn('action',function(Jenis $jenis){
                    return view('pages.jenis.column.action')->with(['jenis' => $jenis]);
                })
                ->toJson();
            }

            if (auth()->user()->role == 'admin') {
                return DataTables::of(Jenis::get())
                ->addIndexColumn()
                ->addColumn('action',function(Jenis $jenis){
                    return view('pages.jenis.column.action')->with(['jenis' => $jenis]);
                })
                ->toJson();
            }
        }
        return view('pages.jenis.index');
    }

    public function create()
    {
        $this->authorize('create', Jenis::class);
        return view('pages.jenis.create');
    }

    public function store(JenisRequest $request)
    {
        $this->authorize('create', Jenis::class);
        $data = $request->all();

        Jenis::create($data);

        Alert::success('sukses', "Data sukses ditambahkan");
        return redirect()->back();

    }
    public function show($id)
    {
        $this->authorize('view', Jenis::class);
        $item = Jenis::withTrashed()->findOrFail($id);
        return view('pages.jenis.show')->with(['item' => $item]);
    }
    public function edit($id)
    {
        $this->authorize('update', Jenis::class);
        $item = Jenis::findOrFail($id);
        return view('pages.jenis.edit')->with(['item' => $item]);

    }
    public function update(JenisRequest $request, $id)
    {
        $this->authorize('update', Jenis::class);
        $data = $request->all();
        $item = Jenis::findOrFail($id);

        $item->update($data);

        Alert::success('sukses', 'Data berhasil diupdate');
        return redirect()->back();
    }
    public function destroy($id)
    {
        $this->authorize('delete', Jenis::class);
        $item = Jenis::findOrFail($id);

        $item->delete();

        Alert::success('Sukses', "Data berhasil dihapus");
        return redirect()->back();


    }
    public function restore($id)
    {
        $this->authorize('restore', Jenis::class);
        $item = Jenis::onlyTrashed()->findOrFail($id);

        $item->restore();


        Alert::success('sukses', "Data berhasil dikembalikan");
        return redirect()->back();

    }

}
