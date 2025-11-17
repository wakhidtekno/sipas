<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\SuratRequest;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;
use App\Jenis;
use App\Sifat;
use App\Status;
use App\Surat;
use App\Korelasi;

class SuratController extends Controller
{
    public function indexMasuk(Request $request, Surat $surat)
    {
        if ($request->ajax()) {
            if (Auth::user()->role !== 'user') {
                return DataTables::of(Surat::with('jenis', 'status','sifat')->where('tipe','surat masuk')->get())
                ->addIndexColumn()
                ->addColumn('action',function(Surat $surat){
                    return view('pages.surat.column.action')->with(['surat' => $surat]);
                })
                ->toJson();
            }

            if (Auth::user()->role == 'user') {
                return DataTables::of(Surat::with('jenis', 'status','sifat')->where('tipe','surat masuk')->where('visibility','public')->get())
                ->addIndexColumn()
                ->addColumn('action',function(Surat $surat){
                    return view('pages.surat.column.action')->with(['surat' => $surat]);
                })
                ->toJson();
            }
        }
        return view('pages.surat.indexsuratmasuk');
    }
    public function indexKeluar(Request $request, Surat $surat)
    {

        if ($request->ajax()) {
            if (Auth::user()->role !== 'user') {
                return DataTables::of(Surat::with('jenis', 'status','sifat')->where('tipe','surat keluar')->get())
                ->addIndexColumn()
                ->addColumn('action',function(Surat $surat){
                    return view('pages.surat.column.action')->with(['surat' => $surat]);
                })
                ->toJson();
            }

            if (Auth::user()->role == 'user') {
                return DataTables::of(Surat::with('jenis', 'status','sifat')->where('tipe','surat keluar')->where('visibility','public')->get())
                ->addIndexColumn()
                ->addColumn('action',function(Surat $surat){
                    return view('pages.surat.column.action')->with(['surat' => $surat]);
                })
                ->toJson();
            }
        }
        return view('pages.surat.indexsuratkeluar');
    }
    public function create()
    {
        $this->authorize('create', Surat::class);
        $jenis_surat = Jenis::all();
        $sifat_surat = Sifat::all();
        $status_surat = Status::all();
        return view('pages.surat.create')->with([
            'jenis_surat' => $jenis_surat,
            'sifat_surat' => $sifat_surat,
            'status_surat' => $status_surat
        ]);
    }

    public function store(SuratRequest $request)
    {
        $this->authorize('create', Surat::class);
        $data = $request->all();
        $data['user_id'] = Auth::user()->id;
        $data['file'] = $request->file('file')->store('assets/surats', 'public');
        if ($request->tembusan !== "y") {
            $data['tembusan'] = "n";
        }


        Surat::create($data);

        Alert::success('sukses', "Surat baru sukses ditambahkan");
        return redirect()->back();

    }
    public function show($id)
    {
        $item = Surat::with('jenis', 'status','sifat')->withTrashed()->findOrFail($id);
        if (Auth::user()->role == 'user' && $item->visibility == 'private' ) {
            abort(403);
        }
        $surats = Surat::all();
        $korelasi = Korelasi::where('surat_id', $id)->get();
        return view('pages.surat.show')->with(['item' => $item, 'surats' => $surats, 'korelasi' => $korelasi]);
    }
    public function showPDF($id)
    {
        $item = Surat::withTrashed()->findOrFail($id);
        if (Auth::user()->role == 'user' && $item->visibility == 'private' ) {
            abort(403);
        }


        return response()->file($item->file);
    }

    public function download($id)
    {
        $item = Surat::withTrashed()->where('id',$id)->first();
        if (Auth::user()->role == 'user' && $item->visibility == 'private' ) {
            abort(403);
        }
        return response()->download($item->file);

    }
    public function edit($id)
    {
        $this->authorize('update', Surat::class);
        $jenis_surat = Jenis::all();
        $sifat_surat = Sifat::all();
        $status_surat = Status::all();

        $item = Surat::findOrFail($id);
        return view('pages.surat.edit')->with([
            'item' => $item,
            'jenis_surat' => $jenis_surat,
            'sifat_surat' => $sifat_surat,
            'status_surat' => $status_surat
        ]);

    }
    public function update(SuratRequest $request, $id)
    {
        $this->authorize('update', Surat::class);
        $data = $request->all();
        $item = Surat::findOrFail($id);

        if ($request->file) {
            $file = $item->file;
            $nama_file = substr($file, 22);
            $path = 'public/assets/surats/'.$nama_file;
            Storage::delete($path);
            $data['file'] = $request->file('file')->store('assets/surats', 'public');
        }
        $item->update($data);

        Alert::success('sukses', "Surat sukses diupdate");
        return redirect()->back();

    }
    public function destroy($id)
    {
        $this->authorize('delete', Surat::class);
        $item = Surat::findOrFail($id);
        $item->delete();

        Alert::success('sukses', "Surat sukses dihapus");
        return redirect()->back();

    }
    public function trash(Request $request, Surat $surat)
    {
        $this->authorize('trash', Surat::class);
        $items = Surat::onlyTrashed()->latest()->get();
        if ($request->ajax()) {
            return DataTables::of(Surat::with('jenis', 'status','sifat')->onlyTrashed()->get())
            ->addIndexColumn()
            ->addColumn('action',function(Surat $surat){
                return view('pages.surat.column.action')->with(['surat' => $surat]);
            })
            ->toJson();
        }
        return view('pages.surat.trash')->with(['items' => $items]);
    }

    public function restore($id)
    {
        $this->authorize('restore', Surat::class);
        $item = Surat::onlyTrashed()->findOrFail($id);
        $item->restore();

        Alert::success('sukses', "Surat sukses direstore");
        return redirect()->back();

    }

    public function emptyTrash()
    {
        $this->authorize('emptyTrash', Surat::class);
        $items = Surat::onlyTrashed()->get()->toArray();

        foreach ($items as $item) {
            $berkas = $item['file'];
            $nama_berkas = substr($berkas, 22);
            Storage::delete("public/assets/surats/".$nama_berkas);
            Surat::onlyTrashed()->where('id',$item['id'])->forceDelete();
        }

        Alert::success('sukses', "Sampah surat berhasil dikosongkan");
        return redirect()->back();

    }

}
