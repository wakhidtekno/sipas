<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StatusRequest;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;
use App\Status;

class StatusController extends Controller
{
    public function index(Request $request, Status $status)
    {
        $this->authorize('viewAny', Status::class);
        if ($request->ajax()) {
            if (auth()->user()->role == 'superadmin') {
                return DataTables::of(Status::withTrashed()->get())
                ->addIndexColumn()
                ->addColumn('action',function(Status $status){
                    return view('pages.status.column.action')->with(['status' => $status]);
                })
                ->toJson();
            }

            if (auth()->user()->role == 'admin') {
                return DataTables::of(Status::get())
                ->addIndexColumn()
                ->addColumn('action',function(Status $status){
                    return view('pages.status.column.action')->with(['status' => $status]);
                })
                ->toJson();
            }
        }
        return view('pages.status.index');
    }
    public function create()
    {
        $this->authorize('create', Status::class);
        return view('pages.status.create');
    }
    public function store(StatusRequest $request)
    {
        $this->authorize('create', Status::class);
        $data = $request->all();

        Status::create($data);

        Alert::success('sukses', "Data sukses ditambahkan");
        return redirect()->back();

    }
    public function show($id)
    {
        $this->authorize('view', Status::class);
        $item = Status::withTrashed()->findOrFail($id);
        return view('pages.status.show')->with(['item' => $item]);
    }
    public function edit($id)
    {
        $this->authorize('update', Status::class);
        $item = Status::findOrFail($id);
        return view('pages.status.edit')->with(['item' => $item]);

    }
    public function update(StatusRequest $request, $id)
    {
        $this->authorize('update', Status::class);
        $data = $request->all();
        $item = Status::findOrFail($id);

        $item->update($data);

        Alert::success('sukses', 'Data berhasil diupdate');
        return redirect()->back();
    }
    public function destroy($id)
    {
        $this->authorize('delete', Status::class);
        $item = Status::findOrFail($id);

        $item->delete();

        Alert::success('Sukses', "Data berhasil dihapus");
        return redirect()->back();


    }
    public function restore($id)
    {
        $this->authorize('restore', Status::class);
        $item = Status::onlyTrashed()->findOrFail($id);

        $item->restore();


        Alert::success('sukses', "Data berhasil dikembalikan");
        return redirect()->back();

    }
}
